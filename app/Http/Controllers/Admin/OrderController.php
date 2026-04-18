<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        $order->load('user', 'items.product');
        return view('admin.orders.show', compact('order'));
    }
    
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:pending,paid,failed,refunded'
        ]);
        
        $order->update($validated);
        
        return redirect()->route('admin.orders.show', $order)->with('success', 'Order status updated successfully!');
    }
    
    /**
     * Delete an order
     */
    public function destroy(Order $order)
    {
        // Check if order can be deleted (only cancelled or completed orders)
        if (!in_array($order->status, ['cancelled', 'delivered'])) {
            return redirect()->route('admin.orders.index')
                ->with('error', 'Only cancelled or delivered orders can be deleted.');
        }
        
        DB::beginTransaction();
        
        try {
            // Restore product stock if order is being deleted
            if ($order->status === 'cancelled') {
                foreach ($order->items as $item) {
                    $product = $item->product;
                    if ($product) {
                        $product->increment('stock_quantity', $item->quantity);
                    }
                }
            }
            
            // Delete order items first
            $order->items()->delete();
            
            // Delete the order
            $order->delete();
            
            DB::commit();
            
            return redirect()->route('admin.orders.index')
                ->with('success', 'Order #' . $order->order_number . ' has been deleted successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.orders.index')
                ->with('error', 'Failed to delete order. Please try again.');
        }
    }
}