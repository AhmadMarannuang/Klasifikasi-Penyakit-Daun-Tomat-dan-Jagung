<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetectionHistory extends Model
{
    protected $fillable = [
        'user_id',
        'image_path',
        'disease_name',
        'confidence',
        'status',
        'gemini_interpretation',
        'gemini_detailed_interpretation',
        'gemini_model_interpretation',
        'secondary_disease_name',
        'secondary_confidence',
    ];

    protected function casts(): array
    {
        return [
            'confidence' => 'float',
            'secondary_confidence' => 'float',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
