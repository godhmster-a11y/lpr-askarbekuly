<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Doctor;
use App\Support\ApiFormat;

class StatsController extends Controller
{
    public function __invoke()
    {
        $departments = Department::withCount('doctors')
            ->withSum('doctors', 'experience_years')
            ->orderBy('name')
            ->get();

        return ApiFormat::success([
            'total'                => Doctor::count(),
            'experience_years_sum' => (int) Doctor::sum('experience_years'),
            'departments'          => $departments->map(fn ($department) => [
                'id'                   => $department->id,
                'name'                 => $department->name,
                'doctors_count'        => $department->doctors_count,
                'experience_years_sum' => (int) $department->doctors_sum_experience_years,
            ]),
        ]);
    }
}
