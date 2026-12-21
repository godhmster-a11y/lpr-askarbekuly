<?php

namespace App\Http\Controllers;

use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        return view('departments.index', [
            'title'       => 'Отделения',
            'departments' => Department::withCount('doctors')->orderBy('name')->get(),
        ]);
    }

    public function destroy(Department $department)
    {
        $count = $department->doctors()->count();
        $department->delete();

        return redirect()->route('departments.index')
            ->with('status', "Удалено отделение «{$department->name}» и врачей в нём: {$count}.");
    }
}
