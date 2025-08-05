<?php

namespace App\Services;

use App\DTO\AvailableCarsDto;
use App\Exceptions\ComfortCategoryNotAllowedException;
use App\Exceptions\NoComfortCategoriesAllowedException;
use App\Exceptions\WorkerNotFoundException;
use App\Exceptions\WorkerPositionNotFoundException;
use App\Http\Requests\AvailableCarsRequest;
use App\Repositories\CarRepositoryInterface;
use App\Repositories\WorkerRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CarService
{
    public function __construct(
        protected CarRepositoryInterface $carRepository,
        protected WorkerRepositoryInterface $workerRepository
    ) {}

    public function getAvailableCarsFromRequest(AvailableCarsRequest $request, int $workerId): Collection
    {
        $dto = new AvailableCarsDto($workerId, $request->validated());

        $worker = $this->workerRepository->findWithPosition($dto->workerId);

        if (!$worker) {
            throw new WorkerNotFoundException(__('exceptions.worker_not_found'));
        }

        if (!$worker->position) {
            throw new WorkerPositionNotFoundException(__('exceptions.worker_position_not_found'));
        }

        if ($dto->endTime->lte($dto->startTime)) {
            throw new \InvalidArgumentException('End time must be after start time');
        }

        return $this->getAvailableCars(
            $worker,
            $dto->startTime,
            $dto->endTime,
            $dto->model,
            $dto->comfortCategoryId
        );
    }

    public function getAvailableCars(
        $worker,
        Carbon $startTime,
        Carbon $endTime,
        ?string $model = null,
        ?int $comfortCategoryId = null
    ): Collection {
        $allowedCategoryIds = $this->workerRepository->getAllowedComfortCategoryIds($worker->id);

        if (empty($allowedCategoryIds)) {
            throw new NoComfortCategoriesAllowedException(__('exceptions.no_comfort_categories_allowed'));
        }

        if ($comfortCategoryId !== null && !in_array($comfortCategoryId, $allowedCategoryIds)) {
            throw new ComfortCategoryNotAllowedException(__('exceptions.comfort_category_not_allowed'));
        }

        $filteredCategoryIds = $comfortCategoryId ? [$comfortCategoryId] : $allowedCategoryIds;

        return $this->carRepository->findAvailableCars(
            $filteredCategoryIds,
            $startTime,
            $endTime,
            $model
        );
    }
}
