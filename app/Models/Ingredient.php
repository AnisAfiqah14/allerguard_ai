<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ingredient extends Model
{
    protected $fillable = ['allergy_type_id', 'ingredient_name'];

    public function allergyType(): BelongsTo
    {
        return $this->belongsTo(AllergyType::class);
    }
}