<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Article extends Model
{
    /**
     * Default Unsplash fallback image URL when no article image is set or file is missing.
     */
    public const DEFAULT_IMAGE_URL = 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category',
        'title',
        'excerpt',
        'content',
        'author',
        'image',
        'featured',
        'views',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'featured' => 'boolean',
        'views' => 'integer',
    ];

    /**
     * The accessors to append to the model's array and JSON form.
     *
     * @var list<string>
     */
    protected $appends = [
        'image_url',
    ];

    /**
     * Resolve the displayable image URL from a stored relative path, legacy storage URL, or external URL.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $rawImage = trim((string) ($this->image ?? ''));

            if ($rawImage === '') {
                return self::DEFAULT_IMAGE_URL;
            }

            $localStoragePath = self::extractLocalStoragePath($rawImage);
            if ($localStoragePath !== null) {
                if (Storage::disk('public')->exists($localStoragePath)) {
                    return asset('storage/'.$localStoragePath);
                }

                return self::DEFAULT_IMAGE_URL;
            }

            if (preg_match('#^https?://#i', $rawImage) === 1) {
                return $rawImage;
            }

            $normalizedRelative = ltrim(str_replace('\\', '/', $rawImage), '/');
            if (is_file(public_path($normalizedRelative))) {
                return asset($normalizedRelative);
            }

            return self::DEFAULT_IMAGE_URL;
        });
    }

    /**
     * Extract the relative path on the public storage disk (e.g. "articles/file.jpg") if the image is stored locally.
     */
    public static function extractLocalStoragePath(?string $image): ?string
    {
        if ($image === null) {
            return null;
        }

        $trimmed = trim(str_replace('\\', '/', $image));
        if ($trimmed === '') {
            return null;
        }

        $withoutLeadingSlash = ltrim($trimmed, '/');

        if (str_starts_with($withoutLeadingSlash, 'articles/')) {
            return $withoutLeadingSlash;
        }

        if (str_starts_with($withoutLeadingSlash, 'storage/articles/')) {
            return substr($withoutLeadingSlash, strlen('storage/'));
        }

        $urlPath = parse_url($trimmed, PHP_URL_PATH);
        if (! is_string($urlPath)) {
            return null;
        }

        $storagePrefix = '/storage/';
        $prefixPosition = strpos($urlPath, $storagePrefix);
        if ($prefixPosition === false) {
            return null;
        }

        $relativePath = ltrim(substr($urlPath, $prefixPosition + strlen($storagePrefix)), '/');

        return str_starts_with($relativePath, 'articles/') ? $relativePath : null;
    }
}
