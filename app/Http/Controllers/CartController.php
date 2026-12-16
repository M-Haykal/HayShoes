<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the user's shopping cart.
     */
    public function index(Request $request): View
    {
        $items = $request->session()->get('cart', []);

        return view('livewire.user.cart-page', [
            'items' => $items,
        ]);
    }

    /**
     * Add a shoe (including optional custom 3D colors) to the session cart.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'string', 'max:40'],
            'size' => ['required', 'integer', 'between:35,48'],
            'body' => ['nullable', 'string', 'max:20'],
            'tongue' => ['nullable', 'string', 'max:20'],
            'sole' => ['nullable', 'string', 'max:20'],
            'laces' => ['nullable', 'string', 'max:20'],
        ]);

        $cart = $request->session()->get('cart', []);
        $cart[] = $validated;
        $request->session()->put('cart', $cart);

        return redirect()
            ->route('user.cart.index')
            ->with('status', __('Added to cart.'));
    }

    /**
     * Remove an item from the session cart.
     */
    public function destroy(Request $request, int $index): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (isset($cart[$index])) {
            unset($cart[$index]);
            $request->session()->put('cart', array_values($cart));
        }

        return back()->with('status', __('Item removed from cart.'));
    }
}
