<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeModel extends Model
{
    protected $table = 'm_employees';
    protected $primaryKey = 'id_employee';
    public $timestamps = false;

    protected $fillable = [
        'name', 'fk_id_employee_type', 'fk_id_gender'
    ];

    public function gender()
    {
        return $this->belongsTo(GenderModel::class, 'fk_id_gender', 'id_gender');
    }

    public function employeeType()
    {
        return $this->belongsTo(EmployeeTypeModel::class, 'fk_id_employee_type', 'id_employee_type') ->where('fk_id_employee_type', operator: 1);;
    }
}