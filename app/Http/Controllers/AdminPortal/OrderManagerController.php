<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderManagerController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = \App\Models\Order::with(['user', 'guest_user']);

            if ($request->q) {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('order', 'LIKE', "%{$q}%")
                        ->orWhereHas('user', function ($u) use ($q) {
                            $u->where('name', 'LIKE', "%{$q}%")
                              ->orWhere('email', 'LIKE', "%{$q}%");
                        })
                        ->orWhereHas('guest_user', function ($g) use ($q) {
                            $g->where('name', 'LIKE', "%{$q}%")
                              ->orWhere('email', 'LIKE', "%{$q}%");
                        });
                });
            }

            $statusFilter = $request->status ?? 'all';
            if ($statusFilter === 'processing') {
                $query->where('status', 1);
            } elseif ($statusFilter === 'shipped') {
                $query->where('status', 2);
            } elseif ($statusFilter === 'delivered') {
                $query->where('status', 3);
            }

            $orders = $query->latest()->paginate(20);

            $stats = [
                'total' => \App\Models\Order::count(),
                'processing' => \App\Models\Order::where('status', 1)->count(),
                'shipped' => \App\Models\Order::where('status', 2)->count(),
                'delivered' => \App\Models\Order::where('status', 3)->count(),
            ];

            return view('admin.orders.index', compact('orders', 'stats', 'statusFilter'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to load orders: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $order = \App\Models\Order::with(['user', 'address', 'ordered_products.product', 'guest_user'])->findOrFail($id);
            return view('admin.orders.show', compact('order'));
        } catch (\Throwable $e) {
            return redirect()->route('portal.orders')->with('error', 'Failed to load order: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $order = \App\Models\Order::findOrFail($id);
            $order->status = $request->status;
            $order->save();
            return back()->with('success', 'Order status updated successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to update order status: ' . $e->getMessage());
        }
    }

    public function updatePaymentStatus(Request $request, $id)
    {
        try {
            $order = \App\Models\Order::findOrFail($id);
            $order->payment_done = $request->payment_done;
            $order->save();
            return back()->with('success', 'Payment status updated successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to update payment status: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $order = \App\Models\Order::findOrFail($id);
            
            // Delete all associated relationships first to avoid FK constraint violations
            $order->ordered_products()->delete();
            if ($order->pos_order) {
                $order->pos_order()->delete();
            }
            if ($order->cancellation) {
                $order->cancellation()->delete();
            }
            
            $order->delete();
            return redirect()->route('portal.orders')->with('success', 'Order deleted successfully.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to delete order: ' . $e->getMessage());
        }
    }
}
