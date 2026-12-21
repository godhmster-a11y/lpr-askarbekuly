<?php

namespace App\Http\Controllers;

use App\Http\Requests\DoctorRequest;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('department');

        if ($search = $request->query('q')) {
            $query->where('full_name', 'like', "%{$search}%");
        }

        if ($departmentId = $request->query('department_id')) {
            $query->where('department_id', $departmentId);
        }

        if ($request->query('online') !== null && $request->query('online') !== '') {
            $query->where('accepts_online', $request->boolean('online'));
        }

        $query->orderBy('full_name');

        return view('doctors.index', [
            'title'       => 'Врачи',
            'doctors'     => $query->paginate(6)->withQueryString(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('doctors.form', ['title' => 'Новый врач', 'doctor' => new Doctor(),
                                     'departments' => Department::orderBy('name')->get(),
                                     'services' => Service::orderBy('name')->get()]);
    }

    public function store(DoctorRequest $request)
    {
        $doctor = Doctor::create($request->validated());
        $doctor->services()->sync($request->input('services', []));

        return redirect()->route('doctors.index')->with('status', "Добавлено: {$doctor->full_name} (id {$doctor->id})");
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.form', ['title' => 'Редактирование', 'doctor' => $doctor,
                                     'departments' => Department::orderBy('name')->get(),
                                     'services' => Service::orderBy('name')->get()]);
    }

    public function update(DoctorRequest $request, Doctor $doctor)
    {
        $doctor->update($request->validated());
        $doctor->services()->sync($request->input('services', []));

        return redirect()->route('doctors.index')->with('status', 'Изменения сохранены.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()->route('doctors.index')->with('status', "Удалено: {$doctor->full_name}");
    }
}
