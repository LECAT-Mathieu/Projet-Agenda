<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\AgendaController;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agenda extends Model
{
    use SoftDeletes;

    protected $table = 'agenda';
    protected $primaryKey = 'id_agenda';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'titre',
        'description',
        'echeance',
        'priorite',
        'termine',
        'user_id',
    ];
}
