<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'encoding', 'images'])]
class FaceData extends Model
{
    use HasFactory;

    protected $table = 'face_data';

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'encoding' => 'array',
            'images' => 'array',
        ];
    }

    /**
     * Get the user this face data belongs to.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
