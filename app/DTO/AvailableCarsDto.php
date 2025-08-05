<?php

namespace App\DTO;

use Carbon\Carbon;

final class AvailableCarsDto
{
    public int $workerId;
    public Carbon $startTime;
    public Carbon $endTime;
    public ?string $model;
    public ?int $comfortCategoryId;

    public function __construct(int $workerId, array $data)
    {
        $this->workerId           = $workerId;
        $this->startTime          = Carbon::parse($data['start_time']);
        $this->endTime            = Carbon::parse($data['end_time']);
        $this->model              = $data['model'] ?? null;
        $this->comfortCategoryId  = $data['comfort_category_id'] ?? null;
    }
}
