<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllergyCheck extends Model
{
    use HasFactory;

    protected $fillable = [
        'food_allergies',
        'language',
        'ingredient_text',
        'label_image',
        'analysis_result',
    ];
}