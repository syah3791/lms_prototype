<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'content', 'type', 'order'])]
class Material extends Model
{
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
