<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTranslationRequest;
use App\Services\TranslationService;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function __construct(
        protected TranslationService $service
    ) {}

    public function store(StoreTranslationRequest $request)
    {
        $translation = $this->service->create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Translation created successfully',
            'data' => $translation
        ], 201);
    }

    public function search(Request $request)
    {
        return response()->json(
            $this->service->search($request->all())
        );
    }

    public function export(string $locale)
    {
        return response()->json(
            $this->service->export($locale)
        );
    }
}
