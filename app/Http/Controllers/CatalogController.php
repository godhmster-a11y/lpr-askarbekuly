<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function doctors(): array
    {
        return [
            ['id' => 1, 'code' => 'TER-00101', 'full_name' => 'Иванова Мария Сергеевна',
             'department' => 'Терапевтическое', 'specialty' => 'Терапевт',
             'experience_years' => 12, 'cabinet' => '204', 'accepts_online' => true],
            ['id' => 2, 'code' => 'HIR-00215', 'full_name' => 'Петров Алексей Николаевич',
             'department' => 'Хирургическое', 'specialty' => 'Хирург',
             'experience_years' => 20, 'cabinet' => '310', 'accepts_online' => false],
            ['id' => 3, 'code' => 'TER-00102', 'full_name' => 'Смагулов Ержан Бекович',
             'department' => 'Терапевтическое', 'specialty' => 'Врач общей практики',
             'experience_years' => 7, 'cabinet' => '206', 'accepts_online' => true],
            ['id' => 4, 'code' => 'PED-00340', 'full_name' => 'Ким Ольга Викторовна',
             'department' => 'Педиатрическое', 'specialty' => 'Педиатр',
             'experience_years' => 15, 'cabinet' => '112', 'accepts_online' => true],
            ['id' => 5, 'code' => 'HIR-00216', 'full_name' => 'Ахметова Айгерим Маратовна',
             'department' => 'Хирургическое', 'specialty' => 'Травматолог',
             'experience_years' => 4, 'cabinet' => '312А', 'accepts_online' => false],
        ];
    }

    public function index(Request $request)
    {
        $doctors = collect($this->doctors());

        $search = $request->query('q');
        if ($search) {
            $doctors = $doctors->filter(fn ($d) => mb_stripos($d['full_name'], $search) !== false);
        }

        $sort = $request->query('sort', 'full_name');
        if (in_array($sort, ['full_name', 'experience_years', 'cabinet'])) {
            $doctors = $doctors->sortBy($sort);
        }

        return view('catalog.index', [
            'title'   => 'Врачи поликлиники',
            'doctors' => $doctors,
            'search'  => $search,
            'sort'    => $sort,
        ]);
    }

    public function show(int $id)
    {
        $doctor = collect($this->doctors())->firstWhere('id', $id);
        abort_if(! $doctor, 404);

        return view('catalog.show', ['title' => $doctor['full_name'], 'doctor' => $doctor]);
    }

    public function byCode(string $code)
    {
        $doctor = collect($this->doctors())->firstWhere('code', $code);
        abort_if(! $doctor, 404);

        return view('catalog.show', ['title' => $doctor['full_name'], 'doctor' => $doctor]);
    }

    public function byDepartment(?string $department = null)
    {
        $doctors = collect($this->doctors());

        if (! $department) {
            return view('catalog.departments', [
                'title'       => 'Все отделения',
                'departments' => $doctors->pluck('department')->unique()->sort()->values(),
                'counts'      => $doctors->countBy('department'),
            ]);
        }

        return view('catalog.index', [
            'title'   => "Отделение: {$department}",
            'doctors' => $doctors->where('department', $department),
            'search'  => null,
            'sort'    => 'full_name',
        ]);
    }

    public function stats()
    {
        $doctors = collect($this->doctors());

        return view('catalog.stats', [
            'title' => 'Статистика',
            'count' => $doctors->count(),
            'avg'   => $doctors->avg('experience_years'),
            'min'   => $doctors->min('experience_years'),
            'max'   => $doctors->max('experience_years'),
        ]);
    }
}
