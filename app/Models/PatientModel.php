<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientModel extends Model
{
    protected $table = 'm_patients';
    protected $primaryKey = 'id_patient';
    public $timestamps = true;

    protected $fillable = [
        'name', 'nik', 'birth_date', 'phone', 'address',
        'medical_record_number', 'fk_id_gender'
    ];

    public function gender()
    {
        return $this->belongsTo(GenderModel::class, 'fk_id_gender', 'id_gender');
    }

    public function visits()
    {
        return $this->hasMany(VisitModel::class, 'fk_id_patient', 'id_patient');
    }
}