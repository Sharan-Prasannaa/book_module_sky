<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'name',
        'description',
        'description_short',
        'author_name',
        'publisher_name',
        'pages_count',
        'publish_date',
        'thumbnail',
        'pdf',
        'category_id',
        'language_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}
