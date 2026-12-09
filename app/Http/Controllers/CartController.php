<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService) {}

    public function index()
    {
        $items = $this->cartService->all();
        $subtotal = $this->cartService->subtotal();
        $total = $this->cartService->total();

        return view('customer.cart', compact('items', 'subtotal', 'total'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', Rule::exists('products', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'variant' => 'nullable|string|in:hot,ice,all',
            'sweetness' => 'nullable|string|in:no_sugar,less_sugar,normal',
            'ice_level' => 'nullable|string|in:normal_ice,less_ice',
            'add_ons' => 'nullable|array',
            'add_ons.*' => ['integer', Rule::exists('products', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'qty' => 'required|integer|min:1|max:20',
            'note' => 'nullable|string|max:100',
        ]);

        $product = Product::with('category')->where('is_active', true)->findOrFail($validated['product_id']);
        if (!$product->category || !$product->category->is_active) {
            $msg = "Menu {$product->name} sedang tidak tersedia karena kategorinya dinonaktifkan.";

            return $request->expectsJson()
                ? response()->json(['message' => $msg], 422)
                : redirect()->back()->withErrors(['product_id' => $msg]);
        }
        $isSimpleMenu = $product->category?->slug === 'camilan'
            || (! $product->has_hot && ! $product->has_ice && $product->type !== 'racikan');

        if ($isSimpleMenu) {
            $variant = 'all';
            $options = [];
        } else {
            $variant = $validated['variant'] ?? ($product->has_ice ? 'ice' : ($product->has_hot ? 'hot' : 'all'));
            $options = array_filter([
                'sweetness' => $product->type === 'racikan' ? ($validated['sweetness'] ?? 'normal') : null,
                'ice_level' => ($product->type === 'racikan' && $variant === 'ice')
                    ? ($validated['ice_level'] ?? 'normal_ice')
                    : null,
            ], fn ($val) => $val !== null);
        }

        $addonIds = $validated['add_ons'] ?? [];
        $qty = (int) $validated['qty'];
        $note = $validated['note'] ?? null;

        $this->cartService->add($product, $variant, $options, $addonIds, $qty, $note);

        $message = "{$qty}x {$product->name} ditambahkan ke pesanan";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'cart_count' => $this->cartService->count(),
                'cart_total' => $this->cartService->total(),
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string',
            'qty' => 'required|integer|min:0|max:50',
        ]);

        $this->cartService->update($validated['key'], (int) $validated['qty']);

        return redirect()->route('cart.index');
    }

    public function remove(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string',
        ]);

        $this->cartService->remove($validated['key']);

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }
}
