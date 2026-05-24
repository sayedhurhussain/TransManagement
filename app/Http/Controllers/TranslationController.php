<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Translation Management API",
    description: "API Endpoints for managing system translations",
    contact: new OA\Contact(email: "support@example.com")
)]
#[OA\Server(
    url: "/api",
    description: "API Main Gateway"
)]
#[OA\SecurityScheme(
    securityScheme: "sanctum",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT",
    description: "Enter your Sanctum token to access secured endpoints"
)]
class TranslationController extends Controller
{
    public function __construct(
        protected TranslationService $service
    ) {}

    #[OA\Post(
        path: "/translations",
        summary: "Create a new translation",
        tags: ["Translations"],
        security: [["sanctum" => []]]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["locale", "key", "content"],
            properties: [
                new OA\Property(property: "locale", type: "string", example: "en"),
                new OA\Property(property: "key", type: "string", example: "auth.failed"),
                new OA\Property(property: "content", type: "string", example: "These credentials do not match our records.")
            ]
        )
    )]
    #[OA\Response(response: 201, description: "Translation created successfully")]
    #[OA\Response(response: 401, description: "Unauthenticated")]
    #[OA\Response(response: 422, description: "Validation error")]
    public function store(StoreTranslationRequest $request)
    {
        return response()->json(
            $this->service->create($request->validated()),
            201
        );
    }

    #[OA\Put(
        path: "/translations/{id}",
        summary: "Update an existing translation",
        tags: ["Translations"],
        security: [["sanctum" => []]]
    )]
    #[OA\Parameter(
        name: "id",
        in: "path",
        description: "ID of the translation",
        required: true,
        schema: new OA\Schema(type: "integer")
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "content", type: "string", example: "Updated translation text") // FIXED HERE
            ]
        )
    )]
    #[OA\Response(response: 200, description: "Translation updated successfully")]
    #[OA\Response(response: 401, description: "Unauthenticated")]
    #[OA\Response(response: 404, description: "Translation not found")]
    public function update(UpdateTranslationRequest $request, int $id)
    {
        return response()->json(
            $this->service->update($id, $request->validated())
        );
    }

    #[OA\Get(
        path: "/translations/{id}",
        summary: "Get a translation by ID",
        tags: ["Translations"],
        security: [["sanctum" => []]]
    )]
    #[OA\Parameter(
        name: "id",
        in: "path",
        description: "ID of the translation",
        required: true,
        schema: new OA\Schema(type: "integer")
    )]
    #[OA\Response(response: 200, description: "Translation details retrieved")]
    #[OA\Response(response: 401, description: "Unauthenticated")]
    #[OA\Response(response: 404, description: "Translation not found")]
    public function show(int $id)
    {
        return response()->json(
            $this->service->find($id)
        );
    }

    #[OA\Get(
        path: "/translations/search",
        summary: "Search through translations",
        tags: ["Translations"],
        security: [["sanctum" => []]]
    )]
    #[OA\Parameter(
        name: "query",
        in: "query",
        description: "Search keyword for keys or content",
        required: false,
        schema: new OA\Schema(type: "string")
    )]
    #[OA\Response(response: 200, description: "Search results list")]
    #[OA\Response(response: 401, description: "Unauthenticated")]
    public function search(Request $request)
    {
        return response()->json(
            $this->service->search($request->all())
        );
    }

    #[OA\Get(
        path: "/translations/export/{locale}",
        summary: "Export translations for a specific locale",
        tags: ["Translations"],
        security: [["sanctum" => []]]
    )]
    #[OA\Parameter(
        name: "locale",
        in: "path",
        description: "Language code (e.g., en, es, fr)",
        required: true,
        schema: new OA\Schema(type: "string")
    )]
    #[OA\Response(response: 200, description: "Exported translation file content")]
    #[OA\Response(response: 401, description: "Unauthenticated")]
    #[OA\Response(response: 404, description: "Locale not found")]
    public function export(string $locale)
    {
        return response()->json(
            $this->service->export($locale)
        );
    }
}
