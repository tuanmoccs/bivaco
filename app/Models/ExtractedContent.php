<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExtractedContent extends Model
{
    use HasFactory;
    protected $fillable = ['url', 'title', 'content', 'images', 'source_domain'];
    protected $casts = ['images' => 'json'];
}
