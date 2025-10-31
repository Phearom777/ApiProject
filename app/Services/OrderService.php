<?php

namespace App\Services;

use App\Enums\DiscountType;
use App\Enums\PaymentStatus;
use App\Helpers\ApiResponse;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function getAll()
    {
        return Order::with(['items', 'customer'])
            ->orderByDesc('id')
            ->get();
    }

    public function getById($id)
    {
        return Order::find($id);
    }
    public function getOrderSummary($id)
    {
        $order = Order::with('items')
            ->where('customer_id', $id)
            ->where('status', 'processing')
            ->first();

        return $order;
    }

    //  get only completed orders
    public function getOrderCompleted($id)
    {
        $orders = Order::with(['items.products', 'invoice'])
            ->where('customer_id', $id)
            ->orderByDesc('id')
            ->first();
        return $orders;
    }


    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $items = $data['items'];
            $discount = $data['discount'] ?? 0;
            $discount_type = $data['discount_type'] ?? DiscountType::FIXED->value;
            $tax = $data['tax'] ?? 0;
            $paid_amount = $data['paid_amount'] ?? 0;

            //  Calculate net_total for each item
            foreach ($items as &$item) {
                $product = Product::find($item['product_id']);
                if ($product->qty < $item['quantity']) {
                    return ApiResponse::error("Product stock is not enough ");
                }
                $item['price'] = $product->price;
                $item['net_total'] = $item['price'] * $item['quantity'];
                // Decrease product stock
                $product->qty -= $item['quantity'];
                $product->save();
            }

            // Subtotal
            $sub_total = array_sum(array_column($items, 'net_total'));

            // Discount amount
            if ($discount_type === DiscountType::FIXED->value) {
                $discount_amount = $discount;
            } else {
                $discount_amount = ($sub_total * $discount) / 100;
            }

            // tax amount
            $tax_amount = ($sub_total - $discount_amount) * ($tax / 100);

            // total amount
            $total_amount = ($sub_total - $discount_amount) + $tax_amount;

            // Due amount
            $due_amount = $total_amount - $paid_amount;

            // payment status

            if ($paid_amount == 0) {
                $payment_status_id = PaymentStatus::PENDING->value;
            } elseif ($paid_amount < $total_amount) {
                $payment_status_id = PaymentStatus::PARTIAL->value;
            } else {
                $payment_status_id = PaymentStatus::PAID->value;
            }

            // create order
            $order = Order::create([
                'customer_id' => $data['customer_id'],
                'discount' => $discount,
                'discount_type' => $discount_type,
                'tax' => $tax,
                'tax_amount' => $tax_amount,
                'total_amount' => $total_amount,
                'paid_amount' => $paid_amount,
                'due_amount' => $due_amount,
                'payment_status_id' => $payment_status_id,
                'status' => $data['status'] ?? 'pending',
                'payment_method' => $data['payment_method'] ?? null,
            ]);

            // create orderItems
            foreach ($items as $item) {
                $product = Product::find($item['product_id']);

                $item['price'] = $product->price;
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'net_total' => $item['net_total'],
                ]);
            }

            if (!Invoice::where('order_id', $order->id)->exists()) {
                Invoice::create([
                    'code' => 'INV-' . now()->format('YmdHis'),
                    'customer_id' => $order->customer_id,
                    'order_id' => $order->id,
                    'total_amount' => $order->total_amount,
                    'paid_amount' => 0,
                    'payment_status_id' => PaymentStatus::PENDING->value,
                    'issue_uid' => auth('sanctum')->id(),
                ]);
            }
            return $order->load('items');
        });
    }
    public function update($id, array $data)
    {
        $order = Order::find($id);
        if (!$order) {
            return false;
        }
        return  $order->update($data);;
    }
}
