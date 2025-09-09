<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomModel extends Model
{
    protected $table = 'm_rooms';
    protected $primaryKey = 'id_room';
    public $timestamps = false;

    protected $fillable = [
        'fk_id_departement', 'room'
    ];

    public function departement()
    {
        return $this->belongsTo(DepartementModel::class, 'fk_id_departement', 'id_departement');
    }

    public function visits()
    {
        return $this->hasMany(VisitModel::class, 'fk_id_room', 'id_room');
    }
}