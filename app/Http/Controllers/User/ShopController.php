<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    /**
     * Display shop homepage with products
     */
    public function index(Request $request)
    {
        $query = Product::where('is_active', true);
        
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }
        
        $products = $query->paginate(12);
        $featuredProducts = Product::where('is_featured', true)->where('is_active', true)->take(4)->get();
        
        return view('user.shop.index', compact('products', 'featuredProducts'));
    }
    
    /**
     * Display single product details
     */
    public function show(Product $product)
    {
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();
            
        return view('user.shop.show', compact('product', 'relatedProducts'));
    }
    
    /**
     * Display shopping cart
     */
    public function cart()
    {
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();
        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
        
        return view('user.shop.cart', compact('cartItems', 'total'));
    }
    
    /**
     * Add product to cart
     */
    public function addToCart(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stock_quantity
        ]);
        
        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();
        
        if ($cart) {
            $newQuantity = $cart->quantity + $request->quantity;
            if ($newQuantity > $product->stock_quantity) {
                return back()->with('error', 'Not enough stock available!');
            }
            $cart->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => $request->quantity
            ]);
        }
        
        return redirect()->route('shop.cart')->with('success', 'Product added to cart!');
    }
    
    /**
     * Update cart item quantity
     */
    public function updateCart(Request $request, Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }
        
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cart->product->stock_quantity
        ]);
        
        $cart->update(['quantity' => $request->quantity]);
        
        return redirect()->route('shop.cart')->with('success', 'Cart updated!');
    }
    
    /**
     * Remove item from cart
     */
    public function removeFromCart(Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }
        
        $cart->delete();
        
        return redirect()->route('shop.cart')->with('success', 'Item removed from cart!');
    }
    
    /**
     * Show checkout page
     */
    public function checkout()
    {
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty!');
        }
        
        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });
        
        $user = auth()->user();
        
        return view('user.shop.checkout', compact('cartItems', 'total', 'user'));
    }
    
    /**
     * Place order
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:100',
            'shipping_postal_code' => 'required|string|max:20',
            'shipping_phone' => 'required|string|max:20',
            'notes' => 'nullable|string'
        ]);
        
        $cartItems = Cart::with('product')->where('user_id', auth()->id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty!');
        }
        
        DB::beginTransaction();
        
        try {
            $total = $cartItems->sum(function ($item) {
                return $item->quantity * $item->product->price;
            });
            
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'user_id' => auth()->id(),
                'total_amount' => $total,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_postal_code' => $request->shipping_postal_code,
                'shipping_phone' => $request->shipping_phone,
                'notes' => $request->notes,
                'status' => 'pending',
                'payment_status' => 'pending'
            ]);
            
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->product->price,
                    'total_price' => $item->quantity * $item->product->price
                ]);
                
                // Update stock
                $item->product->decrement('stock_quantity', $item->quantity);
            }
            
            // Clear cart
            Cart::where('user_id', auth()->id())->delete();
            
            DB::commit();
            
            return redirect()->route('profile.orders')->with('success', 'Order placed successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to place order. Please try again.');
        }
    }
    
    /**
     * Display user orders
     */
    public function orders()
    {
        $orders = Order::with('items.product')->where('user_id', auth()->id())->latest()->paginate(10);
        return view('user.profile.orders', compact('orders'));
    }
    
    /**
     * Display single order details
     */
    public function orderShow(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        
        $order->load('items.product');
        return view('user.profile.order-details', compact('order'));
    }
    
    /**
     * Cancel an order
     */
    public function cancelOrder(Order $order)
    {
        // Check if order belongs to the authenticated user
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Check if order can be cancelled (only pending orders)
        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be cancelled.');
        }
        
        DB::beginTransaction();
        
        try {
            // Update order status to cancelled
            $order->update([
                'status' => 'cancelled',
                'payment_status' => 'refunded'
            ]);
            
            // Restore product stock
            foreach ($order->items as $item) {
                $product = $item->product;
                if ($product) {
                    $product->increment('stock_quantity', $item->quantity);
                }
            }
            
            DB::commit();
            
            return redirect()->route('profile.orders')->with('success', 'Order cancelled successfully!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to cancel order. Please try again.');
        }
    }
    
    /**
     * Display user profile
     */
    public function profile()
    {
        $user = auth()->user();
        return view('user.profile.index', compact('user'));
    }
    
    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'name' => 'required|max:255',
            'phone' => 'nullable|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20'
        ]);
        
        $user->update($validated);
        
        return back()->with('success', 'Profile updated successfully!');
    }
}