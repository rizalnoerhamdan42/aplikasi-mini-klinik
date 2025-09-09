<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeTypeModel extends Model
{
    protected $table = 'm_employee_types';
    protected $primaryKey = 'id_employee_type';
    public $timestamps = false;

    protected $fillable = [
        'employee_type'
    ];

    public function employees()
    {
        return $this->hasMany(EmployeeModel::class, 'fk_id_employee_type', 'id_employee_type');
    }
}