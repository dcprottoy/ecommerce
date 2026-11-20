<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Display order management page.
     */
    public function index()
    {
        $dbOrders = Order::with('items')->latest()->get();
        $formattedOrders = $dbOrders->map(function ($o) {
            $firstItem = $o->items->first();
            $itemDesc = $firstItem ? "{$firstItem->product_name} ({$firstItem->color}, {$firstItem->size})" : ($o->package_name ?? 'ডেনিম জিন্স');
            $statusMap = [
                'pending'   => 'পেন্ডিং',
                'shipped'   => 'শিপমেন্টে',
                'delivered' => 'ডেলিভারড',
                'cancelled' => 'ক্যান্সেলড',
            ];
            return [
                'id'      => $o->order_number,
                'name'    => $o->customer_name,
                'phone'   => $o->customer_phone,
                'product' => $itemDesc,
                'qty'     => $o->items->sum('quantity') ?: 1,
                'price'   => (int)$o->total_amount,
                'date'    => $o->created_at ? $o->created_at->diffForHumans() : 'আজ',
                'status'  => $statusMap[$o->status] ?? $o->status,
            ];
        });

        return view('admin.orders', compact('formattedOrders'));
    }
}
