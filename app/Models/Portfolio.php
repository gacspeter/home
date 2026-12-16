<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Portfolio extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'csv',
        'revision',
    ];

    protected function casts(): array
    {
        return [
            'revision' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
