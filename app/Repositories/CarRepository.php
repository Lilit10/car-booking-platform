<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\Car;
use Illuminate\Support\Collection;

class CarRepository implements CarRepositoryInterface
{
    public function findAvailableCars(array $allowedComfortCategoryIds, Carbon $startTime, Carbon $endTime, ?string $model = null): Collection
    {
        $query = Car::query()->whereIn('comfort_category_id', $allowedComfortCategoryIds);

        if ($model !== null) {
            $query->where('model', 'like', '%' . $model . '%');
        }

        $query->whereDoesntHave('bookings', function ($q) use ($startTime, $endTime) {
            $q->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhereRaw('? BETWEEN start_time AND end_time', [$startTime])
                    ->orWhereRaw('? BETWEEN start_time AND end_time', [$endTime]);
            });
        });

        return $query->with('driver', 'comfortCategory')->get();
    }
}

