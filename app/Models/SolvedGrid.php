<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolvedGrid extends Model
{
    public $timestamps = false;

    public const GRID_SIZE = 'grid_size';

    public const RAW_INPUT = 'raw_input';

    public const VISIBLE_ROWS = 'visible_rows';

    public const EXECUTION_TIME = 'execution_time_ms';

    protected $fillable = [
        self::GRID_SIZE,
        self::RAW_INPUT,
        self::VISIBLE_ROWS,
        self::EXECUTION_TIME,
    ];

    protected $casts = [
        self::EXECUTION_TIME => 'float',
        self::VISIBLE_ROWS => 'integer',
        self::GRID_SIZE => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->created_at = now();
        });
    }
}
