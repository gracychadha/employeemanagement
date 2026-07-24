<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Employee;

class EmployeeController extends Controller
{
    //
    public function index()
    {
        $employees = Employee::with('department.company')->get();
        $departments = Department::with('company')->get();

        return view('EmployeeManagement.view.employee', compact('employees', 'departments'));
    }

    public function store(request $request)
    {
        $request->validate([
            'department_id' => 'required',
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'designation' => 'required|string|max:255',

        ]);
        Employee::create([
            'department_id' => $request->department_id,
            'name' => $request->name,
            'email' => $request->email,
            'designation' => $request->designation,

        ]);
        return back()->with('success', 'Employee Added Successfully');

    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'designation' => 'required|string|max:255',
        ]);

        $employee->update([
            'department_id' => $request->department_id,
            'name' => $request->name,
            'email' => $request->email,
            'designation' => $request->designation,
        ]);

        return back()->with('success', 'Employee updated successfully!');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return back()->with('success', 'Employee deleted successfully!');
    }
}
