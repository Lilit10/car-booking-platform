<?php


namespace App\Repositories;

use Illuminate\Support\Collection;
use Carbon\Carbon;

interface CarRepositoryInterface
{
    public function findAvailableCars(array $allowedComfortCategoryIds, Carbon $startTime, Carbon $endTime, ?string $model = null): Collection;
}
