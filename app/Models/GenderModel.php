<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GenderModel extends Model
{
    protected $table = 'm_genders';
    protected $primaryKey = 'id_gender';
    public $timestamps = false;

    protected $fillable = [
        'gender',
        'gender_initial',
    ];

    // Relasi ke Patients
    public function patients()
    {
        return $this->hasMany(PatientModel::class, 'fk_id_gender', 'id_gender');
    }

    // Relasi ke Employees
    public function employees()
    {
        return $this->hasMany(EmployeeModel::class, 'fk_id_gender', 'id_gender');
    }
}