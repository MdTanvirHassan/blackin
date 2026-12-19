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
        'hero_video_url',
        'offer_badge',
        'cta_text',
        'product_id',
        'product_ids_json',
        'group_product_ids_json',
        'gallery_images',
        'videos_json',
        'highlights_json',
        'reviews_json',
        'custom_html',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'status' => 'boolean',
        'product_ids_json' => 'array',
        'group_product_ids_json' => 'array',
        'videos_json' => 'array',
        'highlights_json' => 'array',
        'reviews_json' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function resolvedProductIds(): array
    {
        $ids = is_array($this->product_ids_json) ? $this->product_ids_json : [];
        if ($this->product_id && !in_array((int) $this->product_id, array_map('intval', $ids), true)) {
            array_unshift($ids, (int) $this->product_id);
        }
        return array_values(array_unique(array_filter(array_map('intval', $ids))));
    }

    public function resolvedGroupProductIds(): array
    {
        $ids = is_array($this->group_product_ids_json) ? $this->group_product_ids_json : [];
        return array_values(array_unique(array_filter(array_map('intval', $ids))));
    }

    public static function parseVideoUrl(?string $url, bool $autoplay = false): ?array
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        // YouTube (standard, share link, embed, or Shorts)
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})~i', $url, $m)) {
            $id = $m[1];
            $isVertical = stripos($url, '/shorts/') !== false;
            $params = [
                'rel' => 0,
                'modestbranding' => 1,
                'playsinline' => 1,
                'iv_load_policy' => 3,
                'enablejsapi' => 1,
            ];
            if ($autoplay) {
                $params['autoplay'] = 1;
                $params['mute'] = 1;
                $params['loop'] = 1;
                $params['playlist'] = $id;
                $params['controls'] = 0;
                $params['disablekb'] = 1;
                $params['fs'] = 0;
            } else {
                $params['controls'] = 1;
            }
            return [
                'type' => 'youtube',
                'embed_url' => 'https://www.youtube.com/embed/' . $id . '?' . http_build_query($params),
                'raw_url' => $url,
                'is_vertical' => $isVertical,
            ];
        }

        // Vimeo
        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~i', $url, $m)) {
            $id = $m[1];
            $params = $autoplay
                ? ['autoplay' => 1, 'muted' => 1, 'loop' => 1, 'background' => 0]
                : ['title' => 0, 'byline' => 0, 'portrait' => 0];
            return [
                'type' => 'vimeo',
                'embed_url' => 'https://player.vimeo.com/video/' . $id . '?' . http_build_query($params),
                'raw_url' => $url,
                'is_vertical' => false,
            ];
        }

        // Direct video file (.mp4, .webm, .ogg, .mov) or any direct URL
        return [
            'type' => 'mp4',
            'embed_url' => $url,
            'raw_url' => $url,
            'is_vertical' => false,
        ];
    }
}
