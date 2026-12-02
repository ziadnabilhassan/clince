<?php

namespace App\Http\Controllers\API\Analysis;

use App\Http\Controllers\Controller;
use App\Services\AnalysisService;
use App\Http\Requests\Analysis\AnalysisRequest;
use Illuminate\Http\JsonResponse;

class AnalysisController extends Controller
{
    public function __construct(
        private readonly AnalysisService $analysisService
    ) {}

    /**
     * GET /api/analysis
     *
     * Query params:
     *   period     string  week | month | year   (default: month)
     *   branch_id  int     filter to a single branch
     *   start_date date    custom range start (overrides period)
     *   end_date   date    custom range end   (overrides period)
     */
    public function index(AnalysisRequest $request): JsonResponse
    {
        $data = $this->analysisService->getDashboardAnalysis(
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }
}