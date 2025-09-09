<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitModel extends Model
{
    protected $table = 't_visits';
    protected $primaryKey = 'id_visit';
    public $timestamps = true;

    protected $fillable = [
        'fk_id_patient', 'visit_date', 'fk_id_room','fk_id_employee',
        'complaint', 'registration_number', 'exit_date', 'fk_id_exit_status'
    ];

    public function patient()
    {
        return $this->belongsTo(PatientModel::class, 'fk_id_patient', 'id_patient');
    }

    public function room()
    {
        return $this->belongsTo(RoomModel::class, 'fk_id_room', 'id_room');
    }

    public function exitStatus()
    {
        return $this->belongsTo(ExitStatusModel::class, 'fk_id_exit_status', 'id_exit_status');
    }
    

    public function doctor()
    { 
   
        return $this->belongsTo(EmployeeModel::class, 'fk_id_employee', 'id_employee')
            ->where('fk_id_employee_type', operator: 1);
    }
}