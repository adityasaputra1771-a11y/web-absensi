<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SchoolHoliday extends Model
{
    protected $fillable = ['name', 'category', 'start_date', 'end_date', 'description', 'is_active', 'source_year', 'source_url'];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'is_active' => 'boolean'];

    public function scopeActiveOn(Builder $query, string $date): Builder
    {
        return $query->where('is_active', true)->whereDate('start_date', '<=', $date)->whereDate('end_date', '>=', $date);
    }
}
