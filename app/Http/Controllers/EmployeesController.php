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
            "age"=> "required",
            "address" => "required|string",
            "phone" => "required"
        ]);

        Employees::create([
            'name'=> $request->name,
            'age'=> $request->age,
            'address' => $request->address,
            'phone'=> $request->phone
        ]);

        return redirect('/add-employees');
    }

    public function showEmployees()
    {
        $employeesList = Employees::all();
        return view('view-employees', compact('employeesList'));
    }
}
