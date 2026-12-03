<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrationOption extends Model
{
    use HasFactory;

    public const TYPE_CENTER = 'center';
    public const TYPE_PROGRAM = 'program';

    protected $fillable = [
        'type',
        'name',
    ];
}
