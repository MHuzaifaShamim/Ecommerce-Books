<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Cart;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class addbookController extends Controller
{
    //
    public function addToCart(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please log in to add items to your cart.');
        }

        $user = auth()->user();
        $book = Book::findOrFail($id);

        // Check if the item is already in the cart
        $cartItem = Cart::where('user_id', $user->id)->where('book_id', $id)->first();

        if ($cartItem) {
            // If it exists, increment the quantity
            $cartItem->quantity += 1;
            $cartItem->save();
        } else {
            // Otherwise, add it to the cart with product details
            Cart::create([
                // 'user_id' => $user->id,
                'user_id' => auth()->id(), // Ensure the user ID is passed here

                'book_id' => $id,
                'product_name' => $book->Title,
                'price' => $book->Price,
                'image' => $book->Image,
                'quantity' => 1,
            ]);
        }

        return redirect()->route('shop')->with('success', 'Book added to cart!');
    }

    public function viewCart()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please log in to view your cart.');
        }

        $cartItems = Cart::where('user_id', auth()->id())->get();
        return view('cart', compact('cartItems'));
    }

    public function updateCart(Request $request, $id)
    {
        $cartItem = Cart::findOrFail($id);
    
        // Update quantity
        $cartItem->update([
            'quantity' => $request->quantity,
        ]);
    
        return redirect()->route('cart.view')->with('success', 'Cart updated successfully!');
    }
    

public function deleteFromCart($id)
{
    $cartItem = Cart::findOrFail($id);
    $cartItem->delete();

    return redirect()->route('cart.view')->with('success', 'Item removed from cart!');
}

}
