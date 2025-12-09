<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdScriptTasks extends Model
{
    use HasFactory;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'reference_script',
        'outcome_description',
        'new_script',
        'analysis',
        'status',
        'error_message',
    ];

    protected $casts = [
        'analysis' => 'array',
    ];
}
