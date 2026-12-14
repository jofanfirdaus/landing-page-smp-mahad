<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::active()->get()->groupBy('category');

        return view('profil.employees', [
            'teachers' => $employees->get('guru', collect()),
            'staff' => $employees->get('karyawan', collect()),
        ]);
    }
}