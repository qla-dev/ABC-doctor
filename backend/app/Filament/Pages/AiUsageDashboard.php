<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AiUsageDashboard extends Page
{
    protected static ?string $title = 'AI usage';

    protected static ?string $slug = 'ai-usage';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedChartBar;

    protected string $view = 'filament.pages.ai-usage-dashboard';

    public int $days = 30;

    protected function getViewData(): array
    {
        $days = in_array($this->days, [1, 7, 30, 90], true) ? $this->days : 30;
        $available = Schema::hasTable('ai_usage_events');
        $models = $available
            ? DB::table('ai_usage_events')
                ->where('created_at', '>=', now()->startOfDay()->subDays($days - 1))
                ->select('provider', 'model', 'kind')
                ->selectRaw('COUNT(*) AS events, COUNT(cost_usd) AS priced_events, SUM(cost_usd) AS usd')
                ->selectRaw('SUM(input_tokens) AS input_tokens, SUM(output_tokens) AS output_tokens, SUM(audio_seconds) AS audio_seconds')
                ->groupBy('provider', 'model', 'kind')
                ->orderByDesc('usd')
                ->orderBy('model')
                ->get()
            : collect();

        $text = $models->where('kind', 'text');
        $voice = $models->where('kind', '!=', 'text');
        $summary = collect(['Total tracked' => $models, 'Text models' => $text, 'Voice & transcription' => $voice])
            ->map(fn ($rows) => [
                'usd' => $rows->sum('priced_events') > 0 ? $rows->sum('usd') : null,
                'events' => $rows->sum('events'),
                'unpriced' => $rows->sum('events') - $rows->sum('priced_events'),
            ]);

        return compact('available', 'models', 'summary');
    }
}
