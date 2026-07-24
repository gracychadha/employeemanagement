<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Company;

class DepartmentController extends Controller
{
    //

    public function index()
    {
        $companies = Company::all();

        $departments = Department::with('company')->latest()->get();

        return view('EmployeeManagement.view.department', compact('companies', 'departments'));
    }
    public function store(request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',

        ]);
        Department::create([
            'company_id' => $request->company_id,
            'name' => $request->name,
        ]);

        return back()->with('success', 'Department added successfully.');
    }

}
