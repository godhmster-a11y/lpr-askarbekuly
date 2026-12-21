<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\DoctorApiRequest;
use App\Http\Resources\DoctorResource;
use App\Models\Doctor;
use App\Support\ApiFormat;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'sort'     => ['sometimes', 'in:full_name,-full_name,experience_years,-experience_years,cabinet,-cabinet'],
            'per_page' => ['sometimes', 'integer', 'between:1,50'],
        ], [
            'sort.in'          => 'Сортировка возможна только по full_name, experience_years, cabinet (с «-» — по убыванию).',
            'per_page.integer' => 'per_page должно быть целым числом.',
            'per_page.between' => 'per_page — от :min до :max.',
        ]);

        $query = Doctor::with('department');
        if ($request->filled('q')) {
            $query->where('full_name', 'like', '%' . $request->query('q') . '%');
        }

        $sort = $request->query('sort');
        $sort ? $query->orderBy(ltrim($sort, '-'), str_starts_with($sort, '-') ? 'desc' : 'asc')
              : $query->orderBy('full_name');

        $doctors = $query->paginate($request->integer('per_page', 6));

        return ApiFormat::success(DoctorResource::collection($doctors), 200, [
            'page' => [
                'number'      => $doctors->currentPage(),
                'size'        => $doctors->perPage(),
                'total_items' => $doctors->total(),
                'total_pages' => $doctors->lastPage(),
            ],
        ]);
    }

    public function store(DoctorApiRequest $request)
    {
        $doctor = Doctor::create($request->validated())->load('department');

        return ApiFormat::success(new DoctorResource($doctor), 201)
            ->header('Location', route('api.doctors.show', $doctor));
    }

    public function show(Doctor $doctor)
    {
        return ApiFormat::success(new DoctorResource($doctor->load('department')));
    }

    public function update(DoctorApiRequest $request, Doctor $doctor)
    {
        $doctor->update($request->validated());

        return ApiFormat::success(new DoctorResource($doctor->load('department')));
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return response()->noContent();
    }
}
