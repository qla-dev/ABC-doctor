<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HandbookField;
use App\Models\HandbookTopic;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class HandbookController extends Controller
{
    public function index(): JsonResponse
    {
        $fields = HandbookField::where('published', true)->orderBy('position')->orderBy('name')->get();
        $fieldsById = $fields->keyBy('id');
        $topics = HandbookTopic::where('published', true)->whereIn('handbook_field_id', $fieldsById->keys())
            ->orderBy('position')->orderBy('title')
            ->get();

        return ApiResponse::ok([
            'fields' => $fields->map(fn ($field) => ['id' => $field->slug, 'name' => $field->name, 'icon' => $field->icon]),
            'latestTopicIds' => $topics->sortBy([['created_at', 'desc'], ['id', 'desc']])->take(5)->pluck('slug')->values(),
            'topics' => $topics->map(function ($topic) use ($fieldsById) {
                $field = $fieldsById->get($topic->handbook_field_id);

                return [
                    'id' => $topic->slug,
                    'fieldId' => $field->slug,
                    'category' => $field->name,
                    'title' => $topic->title,
                    'subtitle' => $topic->subtitle ?? '',
                    'readTimeMinutes' => (int) $topic->read_time_minutes,
                    'highYieldRating' => (int) $topic->high_yield_rating,
                ] + $topic->content;
            }),
        ]);
    }
}
