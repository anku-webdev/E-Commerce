<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductApiController extends Controller
{
    public function index(){
        $products = Product::all();

        return response()->json([
            'status'=> true,
            'data'=>$products
        ]);
    }
}
