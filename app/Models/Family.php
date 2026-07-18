<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Family extends Model
{
    use HasFactory;

    protected $fillable = ['family_name', 'head_of_family_id'];

    public function head(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'head_of_family_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
