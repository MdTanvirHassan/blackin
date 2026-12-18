<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    protected $table = 'landing_pages';

    protected $fillable = [
        'title',
        'slug',
        'status',
        'eyebrow',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'offer_badge',
        'cta_text',
        'product_id',
        'gallery_images',
        'highlights_json',
        'reviews_json',
        'custom_html',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'status' => 'boolean',
        'highlights_json' => 'array',
        'reviews_json' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
