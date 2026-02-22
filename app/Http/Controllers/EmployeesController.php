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
            "name"=> "required|string|min:5|max:20",
            "age"=> "required|integer|min:21",
            "address" => "required|string|min:10|max:40",
            "phone" => "required"
        ]);

        Employees::create([
            'name'=> $request->name,
            'age'=> $request->age,
            'address' => $request->address,
            'phone'=> $request->phone
        ]);

        return redirect('/view-employees');
    }

    public function showEmployees()
    {
        $employeesList = Employees::all();
        return view('view-employees', compact('employeesList'));
    }

    public function showUpdate($id)
    {
        $employees = Employees::findOrFail($id);
        return view('update', compact('employees'));
    }

    public function updateEmployees(Request $req, $id)
    {
        $req->validate([
            "name"=> "required|string|min:5|max:20",
            "age"=> "required|integer|min:21",
            "address" => "required|string|min:10|max:40",
            "phone" => "required"
        ]);

        $employees = Employees::findOrFail($id);
        $employees->name = $req->name;
        $employees->age = $req->age;
        $employees->address = $req->address;
        $employees->phone = $req->phone;

        $employees->save();
        return redirect('/view-employees');
    }

    public function delete($id)
    {
        $employees = Employees::findOrFail($id);
        $employees->delete();
        
        return redirect('/view-employees');
    }
}