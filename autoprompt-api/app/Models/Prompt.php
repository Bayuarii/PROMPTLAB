<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prompt extends Model {
    use HasFactory;

    protected $table = 'prompts';

    protected $fillable = [
        'title',
        'content',
        'kategori',
        'tags',
        'is_favorite',
        'usage_count',
        'user_id',
    ];

    protected $casts =[
        'tags' => 'array',
        'is_favorite' => 'boolean',
        'usage_count' => 'integer'
    ];

    protected function user(){
        return $this->belongsTo(User::class);
    }
}