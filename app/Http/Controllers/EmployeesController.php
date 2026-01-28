<?php

namespace App\Http\Controllers;

use App\Models\Employees;
use Illuminate\Http\Request;

class EmployeesController extends Controller
{
    public function showCreate()
    {
        return view("add-employees");
    }

    public function createEmployees(Request $request)
    {
        $request->validate([
            "name"=> "required|string|min:4",
            "email"=> "required|string",
            "position" => "required|string",
            "description" => 'required|string'
        ]);

        Employees::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'position' => $request->position,
            'description'=> $request->description
        ]);

        return redirect('/add-employees');
    }

    public function showEmployees()
    {
        $employeesList = Employees::all();
        return view('view-employees', compact('employeesList'));
    }
}
