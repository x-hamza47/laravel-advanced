<?php

namespace App\Models;


use Illuminate\Support\Number;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $primaryKey = 'employee_id';

    //! Mutators
    public function setEmailAttribute($value){
        $this->attributes['email'] = strtolower($value);
    }
    // public function setEmployeeNameAttribute($value){
    //     $this->attributes['employee_name'] = strtolower($value);
    // }
    // ! Accessor
    // public function getEmployeeNameAttribute($value){
    //     return ucwords($value);
    // }
    public function getSalaryAttribute($value){
        return Number::currency($value, in: 'GBP',precision:0);
    }

    // Hack: New Mutator And Accessor Method
    protected function EmployeeName(): Attribute{
        return Attribute::make(
            get:fn(string $value) => ucwords($value),
            set:fn(string $value) =>  strtolower($value),
        );
    }
    
    
}
