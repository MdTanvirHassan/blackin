<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CinematicShowcase extends Model
{
    protected $fillable = [
        'category_id',
        'selected',
        'status',
        'title',
        'heading',
        'subtitle',
        'description',
        'badge',
        'cta_text',
        'cta_url',
        'image',
        'sort_order',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function imageUpload()
    {
        return $this->belongsTo(Upload::class, 'image');
    }
}
