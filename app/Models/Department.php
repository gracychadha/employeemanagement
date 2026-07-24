<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    //
    protected $fillable = [
        'name',
        'company_id'
    ];
    public function employees(){
        return $this->hasMany(Employee::class);
    }
    public function company(){
        return $this->belongsTo(Company::class);
    }
}
