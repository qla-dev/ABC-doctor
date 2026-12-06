<?php

// Standard USD rates from https://developers.openai.com/api/docs/pricing.
// Token entries are [input, cached input, output] per million tokens.
return [
    'realtime' => [
        'gpt-realtime-2.1' => ['text' => [4, .40, 24], 'audio' => [32, .40, 64], 'image' => [5, .50, 0]],
        'gpt-realtime-2.1-mini' => ['text' => [.60, .06, 2.40], 'audio' => [10, .30, 20], 'image' => [.80, .08, 0]],
    ],
    'transcription' => [
        'gpt-4o-transcribe' => ['text' => [2.50, 0, 10], 'audio' => [6, 0, 0]],
        'gpt-4o-mini-transcribe' => ['text' => [1.25, 0, 5], 'audio' => [3, 0, 0]],
    ],
    'per_minute' => [
        'whisper-1' => .006,
        'gpt-live-transcribe' => .017,
        'gpt-realtime-whisper' => .017,
    ],
];
