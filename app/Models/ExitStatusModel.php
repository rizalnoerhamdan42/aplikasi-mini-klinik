<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExitStatusModel extends Model
{
    protected $table = 'm_exit_statuses';
    protected $primaryKey = 'id_exit_status';
    public $timestamps = false;

    protected $fillable = [
        'exit_status'
    ];

    public function visits()
    {
        return $this->hasMany(VisitModel::class, 'fk_id_exit_status', 'id_exit_status');
    }
}