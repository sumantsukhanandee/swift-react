<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\VacancyRequest;
use App\Http\Resources\VacancyResource;
use App\Services\ShiftsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    protected ShiftsService $shiftsService;

    public function __construct(ShiftsService $shiftsService)
    {
        $this->shiftsService = $shiftsService;
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $minPrice = $request->query('min_price') !== null ? (float) $request->query('min_price') : null;
            $maxPrice = $request->query('max_price') !== null ? (float) $request->query('max_price') : null;

            $vacancies = $this->shiftsService->getAll($minPrice, $maxPrice);

            return $this->successResponse(
                VacancyResource::collection($vacancies),
                'Vacancies retrieved successfully'
            );
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    public function show($id): JsonResponse
    {
        try {
            $vacancy = $this->shiftsService->getById($id);
            return $this->successResponse(
                new VacancyResource($vacancy),
                'Vacancy retrieved successfully'
            );
        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'error' => 'Vacancy not found'], 404);
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    public function store(VacancyRequest $request): JsonResponse
    {
        try {
            $vacancy = $this->shiftsService->store($request->validated());
            return $this->successResponse(
                new VacancyResource($vacancy),
                'Vacancy created successfully'
            );
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    public function update(VacancyRequest $request, $id): JsonResponse
    {
        try {
            $vacancy = $this->shiftsService->update($id, $request->validated());
            return $this->successResponse(
                new VacancyResource($vacancy),
                'Vacancy updated successfully'
            );
        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'error' => 'Vacancy not found'], 404);
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    public function destroy($id): JsonResponse
    {
         try {
            $this->shiftsService->destroy($id);
            return response()->json([
                'success' => true,
                'message' => 'Deleted successfully'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'error' => 'Vacancy not found'], 404);
        } catch (Exception $e) {
            return $this->errorResponse($e);
        }
    }

    private function successResponse($data, string $message = '', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data
        ], $status);
    }

    private function errorResponse(Exception $e, int $status = 500): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error'   => 'Something went wrong.',
            'message' => $e->getMessage(), // Remove this in production if you want
        ], $status);
    }
}
