<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartementModel extends Model
{
    protected $table = 'm_departements';
    protected $primaryKey = 'id_departement';
    public $timestamps = false;

    protected $fillable = [
        'departement'
    ];

    public function rooms()
    {
        return $this->hasMany(RoomModel::class, 'fk_id_departement', 'id_departement');
    }
}