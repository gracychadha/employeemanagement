<?php

namespace App\Http\Controllers;
use App\Models\Company;

use Illuminate\Http\Request;

class CompanyController extends Controller
{

    //
    public function index(){
       return view('EmployeeManagement.view.company'); 
    }
    public function store(request $request)
    {
        $request->validate([
           
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',

        ]);
        Company::create([
            'name' => $request->name,
            'city' => $request->city,

        ]);
        return back()->with('success', 'Comapny Data Added Successfully');

    }
}
