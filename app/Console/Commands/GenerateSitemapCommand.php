<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemapCommand extends Command
{
    protected $signature = 'seo:sitemap';

    protected $description = 'Generate public/sitemap.xml';

    public function handle(): int
    {
        $sitemap = Sitemap::create();

        $staticRoutes = [
            '/', '/catalog', '/wholesale', '/hotels', '/private-label',
            '/about', '/delivery', '/payment', '/returns', '/faq', '/blog', '/contacts',
            '/legal/offer', '/legal/wholesale-terms', '/legal/privacy', '/legal/consent', '/legal/cookies',
        ];

        foreach ($staticRoutes as $path) {
            $sitemap->add(Url::create(url($path))->setPriority($path === '/' ? 1.0 : 0.8));
        }

        Category::where('is_active', true)->each(function (Category $cat) use ($sitemap) {
            $sitemap->add(Url::create(url("/catalog/{$cat->slug}"))->setLastModificationDate($cat->updated_at)->setPriority(0.8));
        });

        Collection::where('is_active', true)->each(function (Collection $col) use ($sitemap) {
            $sitemap->add(Url::create(url("/collections/{$col->slug}"))->setLastModificationDate($col->updated_at)->setPriority(0.7));
        });

        Product::where('is_active', true)->with('categories')->each(function (Product $product) use ($sitemap) {
            $catSlug = $product->categories->first()?->slug ?? 'all';
            $sitemap->add(Url::create(url("/catalog/{$catSlug}/{$product->slug}"))->setLastModificationDate($product->updated_at)->setPriority(0.9));
        });

        Post::where('is_published', true)->each(function (Post $post) use ($sitemap) {
            $sitemap->add(Url::create(url("/blog/{$post->slug}"))->setLastModificationDate($post->updated_at)->setPriority(0.6));
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));
        $this->info('sitemap.xml generated.');

        return self::SUCCESS;
    }
}
