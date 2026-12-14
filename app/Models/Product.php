<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Product extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'collection_id',
        'name',
        'slug',
        'description',
        'notes_top',
        'notes_heart',
        'notes_base',
        'scent_family',
        'wax_type',
        'wick_type',
        'container_type',
        'country',
        'manufacturer',
        'safety_text',
        'certificate_path',
        'is_active',
        'is_hit',
        'is_new',
        'sort',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_hit' => 'boolean',
            'is_new' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(400)
            ->format('webp')
            ->nonQueued();

        $this->addMediaConversion('medium')
            ->width(800)
            ->format('webp')
            ->nonQueued();

        $this->addMediaConversion('large')
            ->width(1600)
            ->format('webp')
            ->nonQueued();
    }

    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'product_category');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function activeVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_active', true);
    }

    public function primaryCategory(): ?Category
    {
        return $this->categories->first();
    }

    public function primaryImageUrl(string $conversion = 'medium'): ?string
    {
        $media = $this->getFirstMedia('gallery');
        if (! $media) {
            return null;
        }

        return $this->mediaUrl($media, $conversion);
    }

    public function secondaryImageUrl(string $conversion = 'medium'): ?string
    {
        $media = $this->getMedia('gallery')->skip(1)->first();
        if (! $media) {
            return null;
        }

        return $this->mediaUrl($media, $conversion);
    }

    /**
     * Returns a safe media URL for a gallery image. Falls back to the original
     * file when a conversion (thumb/medium/large) was never generated or is missing on disk.
     */
    public function mediaUrl(Media $media, string $conversion = 'large'): string
    {
        if ($media->hasGeneratedConversion($conversion) && file_exists($media->getPath($conversion))) {
            return $media->getUrl($conversion);
        }

        return $media->getUrl();
    }
}
