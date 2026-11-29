<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function () {
            $urls = collect([
                ['loc' => url('/'), 'priority' => '1.0'],
            ])
                ->merge(Category::active()->get()->map(fn (Category $category) => [
                    'loc' => route('categories.show', $category),
                    'priority' => '0.8',
                ]))
                ->merge(Product::active()->get()->map(fn (Product $product) => [
                    'loc' => route('products.show', $product->slug),
                    'priority' => '0.6',
                ]));

            return view('sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
