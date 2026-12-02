<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalFile extends Model
{
 protected $fillable = [
    'medical_history_id',
    'file_name',
    'file_path',
    'file_type',
    'notes',
    'date',
];        public function medicalHistory()
    {
        return $this->belongsTo(MedicalHistory::class);
    }
}
