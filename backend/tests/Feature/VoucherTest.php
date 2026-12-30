<?php

namespace Tests\Feature;

use App\Filament\Resources\VoucherResource\Pages\ManageRecords;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class VoucherTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (DB::connection()->getDriverName() !== 'sqlite' || DB::connection()->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('Voucher tests require in-memory SQLite.');
        }
        $this->artisan('migrate', ['--no-interaction' => true])->assertSuccessful();
    }

    public function test_exact_credit_vouchers_are_single_use_and_retries_do_not_charge_twice(): void
    {
        $recipient = User::factory()->create();
        $other = User::factory()->create();
        $messages = Voucher::create(['kind' => 'messages', 'amount' => 17]);
        $minutes = Voucher::create(['kind' => 'minutes', 'amount' => 23]);
        $formatted = strtoupper(implode('-', str_split($messages->code, 4)));

        $this->postJson('/api/vouchers/redeem', ['code' => $formatted])->assertUnauthorized();
        $this->actingAs($recipient, 'sanctum')->postJson('/api/vouchers/redeem', ['code' => $formatted])
            ->assertOk()->assertJsonPath('data.amount', 17);
        $this->postJson('/api/vouchers/redeem', ['code' => $messages->code])->assertOk();
        $this->postJson('/api/vouchers/redeem', ['code' => $minutes->code])->assertOk();
        $this->assertSame(17, $recipient->fresh()->messages_balance);
        $this->assertSame(23, $recipient->fresh()->voice_minutes_balance);
        $this->actingAs($other, 'sanctum')->postJson('/api/vouchers/redeem', ['code' => $messages->code])->assertConflict();
    }

    public function test_plan_voucher_preserves_paid_plan_and_starts_a_calendar_month_after_it(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 1)->startOfDay());
        $paidEnd = now()->setDate(2027, 1, 31);
        $user = User::factory()->create(['subscription_tier' => 'pro', 'subscription_expires_at' => $paidEnd]);
        $voucher = Voucher::create(['kind' => 'plan', 'plan' => 'basic']);
        $this->actingAs($user, 'sanctum')->postJson('/api/vouchers/redeem', ['code' => $voucher->code])
            ->assertOk()->assertJsonPath('data.starts_at', $paidEnd->toIso8601String())
            ->assertJsonPath('data.ends_at', $paidEnd->copy()->addMonthNoOverflow()->toIso8601String());

        $this->getJson('/api/purchases')->assertJsonPath('data.subscription_tier', 'pro');
        $this->travelTo($paidEnd);
        $this->getJson('/api/purchases')->assertJsonPath('data.subscription_tier', 'basic');
        $this->assertEquals($paidEnd, $user->fresh()->subscription_expires_at);
    }

    public function test_expired_and_revoked_vouchers_cannot_be_redeemed(): void
    {
        $this->actingAs(User::factory()->create(), 'sanctum');
        $expired = Voucher::create(['kind' => 'messages', 'amount' => 2, 'expires_at' => now()->subDay()]);
        $revoked = Voucher::create(['kind' => 'minutes', 'amount' => 3]);
        $revoked->forceFill(['revoked_at' => now()])->save();
        foreach ([$expired, $revoked] as $voucher) {
            $this->postJson('/api/vouchers/redeem', ['code' => $voucher->code])->assertGone();
        }
        $this->postJson('/api/vouchers/redeem', ['code' => str_repeat('F', 24)])->assertNotFound();
    }

    public function test_only_an_admin_can_add_credits_to_a_selected_user(): void
    {
        $user = User::factory()->create(['messages_balance' => 3, 'voice_minutes_balance' => 2]);
        $this->actingAs($user);
        $this->assertFalse(\App\Filament\Resources\UserResource::canAccess());

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);
        Livewire::test(\App\Filament\Resources\UserResource\Pages\ManageRecords::class)
            ->callTableAction('addCredits', $user, ['kind' => 'messages', 'amount' => 10])
            ->assertHasNoActionErrors()
            ->callTableAction('addCredits', $user, ['kind' => 'minutes', 'amount' => 4])
            ->assertHasNoActionErrors()
            ->callTableAction('addCredits', $user, ['kind' => 'minutes', 'amount' => -1])
            ->assertHasActionErrors(['amount']);
        $this->assertSame(13, $user->fresh()->messages_balance);
        $this->assertSame(6, $user->fresh()->voice_minutes_balance);
        $this->assertSame(0, $admin->fresh()->messages_balance);
    }

    public function test_admin_can_issue_a_voucher_and_open_its_pdf(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(ManageRecords::class)->callAction('create', data: ['kind' => 'minutes', 'amount' => 37])
            ->assertHasNoActionErrors();

        $voucher = Voucher::firstOrFail();
        $this->assertSame(37, $voucher->amount);
        $this->assertNotSame($voucher->code, $voucher->getRawOriginal('code'));
        $response = $this->get(route('vouchers.pdf', $voucher))->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->get(route('vouchers.open', ['code' => $voucher->code]))
            ->assertOk()->assertSee('abcdoctor://voucher?code='.$voucher->code)
            ->assertSee('window.location.href')->assertSee('Open ABC Doctors');
        $this->assertNull($voucher->fresh()->redeemed_at);
        $this->get('/voucher')->assertNotFound();

        $this->actingAs(User::factory()->create())
            ->get(route('vouchers.pdf', $voucher))->assertForbidden();
    }
}
