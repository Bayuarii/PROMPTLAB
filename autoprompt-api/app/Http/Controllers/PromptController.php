<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePromptRequest;
use App\Http\Requests\UpdatePromptRequest;
use App\Services\PromptService;
use App\Http\Resources\PromptResource;
use Illuminate\Http\JsonResponse;

class PromptController extends Controller {

    protected PromptService $promptService;

    public function __construct(PromptService $promptService) {
        $this->promptService = $promptService;
    }

    public function index(Request $request) {
        $prompt = $this->promptService->getAll(
            $request->query('search'),
            $request->query('kategori')
        );

        return PromptResource::collection($prompt)->additional([
            'status' => 'success',
            'message' => 'Prompts fetched successfully',
        ]);
    }

    public function store(StorePromptRequest $request): JsonResponse {

        $prompt = $this->promptService->store(
            $request->validated()
        );
        return response()->json([
            'status' => 'success',
            'message' => 'Prompt created successfully',
            'data' => new PromptResource($prompt)
        ], 201);
    }

    public function show (int $id): JsonResponse {
        $prompt = $this->promptService->show($id);
        return response()->json([
            'status' => 'success',
            'message' => 'Prompt fetched successfully',
            'data' => new PromptResource ($prompt)
        ]);
    }

    public function update (UpdatePromptRequest $request, int $id): JsonResponse {
        $prompt = $this->promptService->update($id, $request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Prompt updated successfully',
            'data' => new PromptResource ($prompt)
        ]);
    }

    public function destroy (int $id): JsonResponse {
        $this->promptService->destroy($id);

        return response()->json([
            'message'=> 'Data berhasil dihapus!'
        ]);
    }

    public function toggleFavorite(int $id): JsonResponse {
        $prompt = $this->promptService->toggleFavorite($id);
        return response()->json([
            'status' => 'success',
            'is_favorite' => $prompt
        ]);
    }

    public function recordUsage(int $id): JsonResponse {
        $prompt = $this->promptService->recordUsage($id);
        return response()->json([
            'status' => 'success',
            'usage_count' => $prompt->usage_count
        ]);
    }
}  