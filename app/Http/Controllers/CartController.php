<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addCart(Request $request)
    {
        dd($request->all());
        $request->validate([
            'product_id' => 'required',
            'color'      => 'required',
            'size'       => 'required',
            'quantity'   => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        $cartKey = $request->product_id . '_' . $request->color . '_' . $request->size;

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += (int) $request->quantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $request->product_id,
                'name'       => $request->name ?? '',
                'price'      => $request->price ?? 0,
                'quantity'   => (int) $request->quantity,
                'color'      => $request->color,
                'size'       => $request->size,
                'image'      => $request->image ?? 'NO IMAGE',
                'title'      =>$request->title ?? '',
            ];
        }

      
        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'count'   => count($cart),
        ]);
    }

    public function showCart(){

        $cartData = session()->get('cart',[]);

        return view('cart',compact('cartData'));
    }
}
