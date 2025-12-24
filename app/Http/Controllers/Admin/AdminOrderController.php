<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'orderItems.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('creation_date', 'desc')->paginate(10);

        return view('admin.orders.index', [
            'orders' => $orders,
            'statusFilter' => $request->status,
            'statuses' => [
                'processing',
                'ready_for_shipment',
                'shipped',
                'delivered',
                'cancelled',
            ],
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                'processing',
                'ready_for_shipment',
                'shipped',
                'delivered',
                'cancelled',
            ])],
        ]);

        $order = Order::findOrFail($id);

        try {
            $order->update(['status' => $validated['status']]);
        } catch (QueryException $exception) {
            return redirect()
                ->route('admin.orders.index')
                ->with('error', 'Could not update order status.');
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order status updated successfully.');
    }
}
