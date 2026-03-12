<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParameterGlobal extends Model
{
    use HasFactory;

    protected $table = 'm_parameter_globals';

    protected $fillable = [
        'key',
        'value',
        'description',
        'crated_at',
        'cupdated_at',
        'updated_by'
    ];
}
