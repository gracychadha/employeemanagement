<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/company' ,[CompanyController::class,'index'])->name('company.index');
Route::post('/company/store' ,[CompanyController::class,'store'])->name('company.store');

Route::get('/department',[DepartmentController::class,'index'])->name('department.index');
Route::post('/department/store' ,[DepartmentController::class,'store'])->name('department.store');


Route::get('/employee' ,[EmployeeController::class,'index'])->name('employee.index');
Route::post('/employee/store' ,[EmployeeController::class,'store'])->name('employee.store');
Route::put('/employee/{employee}', [EmployeeController::class, 'update'])->name('employee.update');
Route::delete('/employee/{employee}', [EmployeeController::class, 'destroy'])->name('employee.delete');

