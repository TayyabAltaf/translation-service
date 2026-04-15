<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\TranslationExportService;

class ExportController extends Controller
{
    public function __construct(private readonly TranslationExportService $translationExportService) {}

    public function index()
    {
        return $this->translationExportService->streamLatest();
    }
}
