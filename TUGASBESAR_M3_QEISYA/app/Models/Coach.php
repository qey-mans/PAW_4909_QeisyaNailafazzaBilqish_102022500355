<?php
namespace App\Models;

use I;;uminate\Database\Eloquent\Model;

class Coach extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'nama',
        'no_lisensi',
        'cabor',
        'tarif_per_jam',
        'no_hp',
    ];
}