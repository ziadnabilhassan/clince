<?php

namespace App\Models;

use App\Enums\DayOfWeek;
use Illuminate\Database\Eloquent\Model;

class BranchTime extends Model
{
    protected $fillable = [
        'branch_id', 'day', 'from_time', 'to_time', 'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'branch_id' => 'integer',
        'from_time' => 'datetime:H:i',
        'to_time' => 'datetime:H:i',
        'day' => DayOfWeek::class,
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
