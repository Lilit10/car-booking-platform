<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AvailableCarsRequest;
use App\Http\Resources\CarResource;
use App\Services\CarService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class CarController extends Controller
{
    public function __construct(
        protected CarService $carService
    ) {}

    public function availableCars(AvailableCarsRequest $request, int $workerId): JsonResponse
    {
        try {
            $cars = $this->carService->getAvailableCarsFromRequest($request, $workerId);

            return response()->json([
                'data' => CarResource::collection($cars),
                'count' => $cars->count()
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'error' => 'invalid_argument',
                'message' => $e->getMessage()
            ], Response::HTTP_FORBIDDEN);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'not_found',
                'message' => $e->getMessage()
            ], Response::HTTP_NOT_FOUND);
        }
    }
}
