<x-filament-panels::page>
    @php
        $usd = static function ($amount): string {
            if ($amount === null) return '—';
            if ($amount > 0 && $amount < .0001) return '< $0.0001';

            return '$'.number_format((float) $amount, $amount >= 1 ? 2 : 4);
        };
        $quantity = static fn ($number) => $number === null ? '—' : number_format($number);
        $kinds = ['text' => 'Text', 'realtime' => 'Live voice', 'transcription' => 'Transcription'];
    @endphp

    <style>
        .ai-usage-filter { display: flex; align-items: center; gap: .75rem; flex-wrap: wrap; }
        .ai-usage-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 13rem), 1fr)); gap: 1rem; }
        .ai-usage-card { border: 1px solid var(--gray-300); border-radius: .8rem; padding: 1rem; }
        .dark .ai-usage-card { border-color: var(--gray-700); }
        .ai-usage-title { font-weight: 600; }
        .ai-usage-total { font-size: 1.8rem; font-weight: 650; margin: .25rem 0; }
        .ai-usage-meta { opacity: .72; font-size: .875rem; }
        .ai-usage-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
        .ai-usage-table th, .ai-usage-table td { padding: .75rem .6rem; text-align: start; border-bottom: 1px solid var(--gray-300); }
        .dark .ai-usage-table th, .dark .ai-usage-table td { border-color: var(--gray-700); }
        .ai-usage-table .numeric { text-align: end; white-space: nowrap; font-variant-numeric: tabular-nums; }
    </style>

    @if (! $available)
        <x-filament::section>
            The AI usage table is pending its database migration.
        </x-filament::section>
    @else
        <div class="ai-usage-filter">
            <label for="ai-usage-period">Period ({{ config('app.timezone') }})</label>
            <x-filament::input.wrapper>
                <x-filament::input.select id="ai-usage-period" wire:model.live="days">
                    <option value="1">Today</option>
                    <option value="7">Last 7 days</option>
                    <option value="30">Last 30 days</option>
                    <option value="90">Last 90 days</option>
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>

        <div class="ai-usage-cards">
            @foreach ($summary as $label => $total)
                <section class="ai-usage-card">
                    <h2 class="ai-usage-title">{{ $label }}</h2>
                    <p class="ai-usage-total">{{ $usd($total['usd']) }}</p>
                    <p class="ai-usage-meta">{{ number_format($total['events']) }} usage events@if ($total['unpriced']) · {{ number_format($total['unpriced']) }} without cost@endif</p>
                </section>
            @endforeach
        </div>

        <x-filament::section heading="Usage by model">
            @if ($models->isEmpty())
                <p>No AI usage recorded in this period.</p>
            @else
                <div style="overflow-x: auto;">
                    <table class="ai-usage-table">
                        <thead>
                            <tr>
                                <th scope="col">Model</th>
                                <th scope="col">Type</th>
                                <th scope="col" class="numeric">Events</th>
                                <th scope="col" class="numeric">Input tokens</th>
                                <th scope="col" class="numeric">Output tokens</th>
                                <th scope="col" class="numeric">Audio minutes</th>
                                <th scope="col" class="numeric">Cost (USD)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($models as $model)
                                <tr>
                                    <td><strong>{{ $model->model }}</strong><br><span class="ai-usage-meta">{{ $model->provider === 'openrouter' ? 'OpenRouter' : 'OpenAI' }}</span></td>
                                    <td>{{ $kinds[$model->kind] }}</td>
                                    <td class="numeric">{{ $quantity($model->events) }}</td>
                                    <td class="numeric">{{ $quantity($model->input_tokens) }}</td>
                                    <td class="numeric">{{ $quantity($model->output_tokens) }}</td>
                                    <td class="numeric">{{ $model->audio_seconds === null ? '—' : number_format($model->audio_seconds / 60, 2) }}</td>
                                    <td class="numeric">
                                        {{ $usd($model->usd) }}
                                        @if ($model->usd !== null)
                                            <br><span class="ai-usage-meta">{{ $model->provider === 'openrouter' ? 'Reported' : 'Estimated' }}</span>
                                        @endif
                                        @if ($model->events > $model->priced_events)
                                            <br><span class="ai-usage-meta">{{ $quantity($model->events - $model->priced_events) }} without cost</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-filament::section>
        <p class="ai-usage-meta">Text costs come from OpenRouter. Voice costs use OpenAI rates and reported usage, including events received from the app. Totals cover recorded activity only.</p>
    @endif
</x-filament-panels::page>
