<?php

namespace App\Repositories;

use App\Models\Worker;
use Illuminate\Support\Facades\DB;

class WorkerRepository implements WorkerRepositoryInterface
{
    public function findWithPosition(int $workerId): ?Worker
    {
        return Worker::with(['position.comfortCategories'])->find($workerId);
    }

    public function getAllowedComfortCategoryIds(int $workerId): array
    {
        return DB::table('comfort_category_position')
            ->join('positions', 'positions.id', '=', 'comfort_category_position.position_id')
            ->join('workers', 'workers.position_id', '=', 'positions.id')
            ->where('workers.id', $workerId)
            ->pluck('comfort_category_position.comfort_category_id')
            ->toArray();
    }
}
