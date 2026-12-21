<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('department');

        if ($search = $request->query('q')) {
            $query->where('full_name', 'like', "%{$search}%");
        }

        $query->orderBy('full_name');

        return view('doctors.index', [
            'title'   => 'Врачи',
            'doctors' => $query->paginate(6)->withQueryString(),
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function edit(Doctor $doctor)
    {
        //
    }

    public function update(Request $request, Doctor $doctor)
    {
        //
    }

    public function destroy(Doctor $doctor)
    {
        //
    }
}
