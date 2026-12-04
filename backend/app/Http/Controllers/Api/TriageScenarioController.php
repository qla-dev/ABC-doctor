<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TriageScenario;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class TriageScenarioController extends Controller
{
    public function index(): JsonResponse
    {
        $scenarios = TriageScenario::where('published', true)->orderBy('position')->orderBy('title')->get();

        return ApiResponse::ok($scenarios->map(fn (TriageScenario $scenario) => [
            'id' => $scenario->slug,
            'complaintName' => $scenario->title,
            'iconName' => $scenario->icon,
            'description' => $scenario->description,
            'typicalCases' => $scenario->typical_cases,
            'basicQuestions' => $scenario->basic_questions,
            'redFlags' => $scenario->red_flags,
        ]));
    }
}
