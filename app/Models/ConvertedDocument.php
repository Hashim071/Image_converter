<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConvertedDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'original_name',
        'original_path',
        'converted_name',
        'converted_path',
        'format',
        'size',
    ];
}
