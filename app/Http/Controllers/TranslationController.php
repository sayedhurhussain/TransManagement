<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use App\Services\TranslationService;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function __construct(
        protected TranslationService $service
    ) {}

    public function store(StoreTranslationRequest $request)
    {
        return response()->json(
            $this->service->create($request->validated()),
            201
        );
    }

    public function update(UpdateTranslationRequest $request, int $id)
    {
        return response()->json(
            $this->service->update($id, $request->validated())
        );
    }

    public function show(int $id)
    {
        return response()->json(
            $this->service->find($id)
        );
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
