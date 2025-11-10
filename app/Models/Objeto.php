<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Objeto extends Model
{
    use HasFactory;
    protected $fillable = [
        'linha',
        'data',
        'booleano',
        'decimal',
        'inteiro',
    ];
}
