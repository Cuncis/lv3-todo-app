<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Todo extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'description',
        'completed',
        'due_date',
        'priority',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'due_date' => 'date',
    ];

    public function scopeDone($query)
    {
        return $query->where('completed', true);
    }

    public function scopeActive($query)
    {
        return $query->where('completed', false);
    }
}
