<?php
use Illuminate\Support\Facades\Route;
Route::view('/', 'landing')->name('landing');
Route::view('/{locale}', 'landing')->where('locale', 'ba|en|de')->name('landing.localized');

Route::get('/voucher/{code?}', [\App\Http\Controllers\VoucherDocumentController::class, 'open'])
    ->where('code', '[a-fA-F0-9]{24}')->name('vouchers.open');
Route::get('/admin/vouchers/{voucher}/pdf', [\App\Http\Controllers\VoucherDocumentController::class, 'pdf'])
    ->middleware(\App\Http\Middleware\PracticeAdmin::class)->name('vouchers.pdf');

foreach (['privacy', 'terms', 'support', 'delete-account'] as $page) {
    Route::view('/'.$page, 'legal.page', ['page' => $page])->name('legal.'.$page);
    Route::view('/{locale}/'.$page, 'legal.page', ['page' => $page])
        ->where('locale', 'ba|en|de')
        ->name('legal.localized.'.$page);
}

Route::get('/mark/skills/{path?}', fn() => redirect('/admin/mark-skills'))->where('path','.*');
Route::get('/mark/{path?}', fn() => redirect('/admin'))->where('path','.*');

Route::middleware([\App\Http\Middleware\PracticeAdmin::class,\App\Http\Middleware\OwnConversation::class])->prefix('admin/practice-preview')->group(function() {
 Route::get('{case}',fn(\App\Models\ScenarioCase $case)=>view('practice-preview',['case'=>$case]))->name('practice.preview');
 Route::post('{case}/start',function(\Illuminate\Http\Request $r,\App\Models\ScenarioCase $case,\App\Services\Practice $practice) { return \App\Support\ApiResponse::ok($practice->start($r->user(),null,$case)); });
 Route::post('session/voice',[\App\Http\Controllers\Api\MarkRealtimeController::class,'store']);
 Route::post('session/usage',[\App\Http\Controllers\Api\MarkRealtimeController::class,'usage'])->middleware('throttle:180,1');
 Route::post('session/transcript',[\App\Http\Controllers\Api\MarkRealtimeController::class,'transcript']);
 Route::get('session/{conversation}',[\App\Http\Controllers\Api\PracticeController::class,'show']);
 Route::post('session/{conversation}/events',[\App\Http\Controllers\Api\PracticeController::class,'event']);
 Route::post('session/{conversation}/finish',[\App\Http\Controllers\Api\PracticeController::class,'finish']);
});
