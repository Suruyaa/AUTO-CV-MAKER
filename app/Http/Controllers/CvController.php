<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportCvRequest;
use App\Services\CvPdfService;
use App\Services\CvSampleDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CvController extends Controller
{
    public function __construct(
        private readonly CvSampleDataService $sampleDataService,
        private readonly CvPdfService $pdfService,
    ) {}

    public function index(): View
    {
        return view('cv.builder', [
            'meta' => $this->sampleDataService->meta(),
            'sampleData' => $this->sampleDataService->sample(),
        ]);
    }

    public function sample(): JsonResponse
    {
        return response()->json($this->sampleDataService->sample());
    }

    public function exportPdf(ExportCvRequest $request): Response
    {
        return $this->pdfService->download($request->validated());
    }
}
