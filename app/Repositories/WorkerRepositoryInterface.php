<?php

namespace App\Repositories;

use App\Models\Worker;

interface WorkerRepositoryInterface
{
    public function findWithPosition(int $workerId): ?Worker;
    public function getAllowedComfortCategoryIds(int $workerId): array;
}
