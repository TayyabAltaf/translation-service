<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use App\Models\Translation;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TranslationController extends Controller
{
    public function __construct(private readonly TranslationService $translationService) {}

    public function index(Request $request)
    {
        $filters = $request->only(['locale', 'key', 'content', 'tags', 'include_tags']);
        $perPage = (int) $request->integer('per_page', 20);
        $perPage = max(1, min($perPage, 100));

        $translations = $this->translationService->list($filters, $perPage);

        return response()->json($translations);
    }

    public function store(StoreTranslationRequest $request)
    {
        $translation = $this->translationService->create($request->validated());

        return response()->json($translation, Response::HTTP_CREATED);
    }

    public function show(Translation $translation)
    {
        return response()->json($translation->load('tags:id,name'));
    }

    public function update(UpdateTranslationRequest $request, Translation $translation)
    {
        $updatedTranslation = $this->translationService->update($translation, $request->validated());

        return response()->json($updatedTranslation);
    }
}
