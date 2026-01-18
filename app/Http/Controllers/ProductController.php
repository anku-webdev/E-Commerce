<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function home()
    {
        $products = json_decode(file_get_contents(public_path('data/products.json')), true);
        $topPicks = collect($products)->where('title', 'Top Picks')->values()->all();
        $trendingPicks = collect($products)->where('title', 'Trending Picks')->values()->all();
        $stylishCollections = collect($products)->where('title', 'Stylish Collection')->values()->all();
        $topSellings = collect($products)->where('title', 'Top Selling')->values()->all();

        return view('home', compact(['topPicks', 'trendingPicks', 'stylishCollections', 'topSellings']));
    }

    public function productDetail($id)
    {
        $products = json_decode(file_get_contents(public_path('data/products.json')), true);

        $product = collect($products)->first(function ($p) use ($id) {
            return (string) $p['id'] === (string) $id;
        });

        if (! $product) {
            abort(404, 'Product not found');
        }

        return view('components.product', compact('product'));
    }

    public function womensProduct()
    {
        // Filter womens shoes category
        $products = json_decode(file_get_contents(public_path('data/products.json')), true);

        $womensProducts = collect($products)->where('category', 'women')->values()->all();

        return view('womens', compact('womensProducts'));
    }

    public function mensProduct()
    {
        $products = json_decode(file_get_contents(public_path('data/products.json')), true);

        $mensProducts = collect($products)->where('category', 'men')->values()->all();

        return view('mens', compact('mensProducts'));
    }

    public function kidsProduct()
    {
        $products = json_decode(file_get_contents(public_path('data/products.json')), true);

        $kidsProducts = collect($products)->where('category', 'kid')->values()->all();

        return view('kid', compact('kidsProducts'));
    }

    // search product in nav-search
    public function search(Request $request)
    {
        $query = $request->input('query');      // text: white sneaker
        $category = $request->input('category'); // men / women

        $products = Product::query();

        // ✅ Category filter (only men/women)
        if (! empty($category)) {
            $products->where('category', $category);
        }

        // ✅ Search filter (white / sneaker)
        if (! empty($query)) {
            $products->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('title', 'LIKE', "%{$query}%")
                    ->orWhere('description', 'LIKE', "%{$query}%");
            });
        }

        $products = $products->get();

        return view('search-product', compact('products', 'query', 'category'));
    }
}
