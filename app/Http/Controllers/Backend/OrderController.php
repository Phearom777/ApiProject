<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Orders;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    //  public function index()
    // {
    //     $orders = Orders::with(['user'])
    //     ->orderBy('id', 'desc')
    //     ->get();
    //     return view("backend.Order.index",compact("orders"));
    // }

    // /**
    //  * Show the form for creating a new resource.
    //  */
    // public function create()
    // {
    //     return view('Backend.Order.create');
        
    // }

    // /**
    //  * Store a newly created resource in storage.
    //  */
    // public function store(Request $request)
    // {
        
    //     $data = $request->validate([
    //         'status' => 'required|string|max:255',
    //         'shipping_address' => 'required|string',
    //         'user_id' => 'required|exists:users,id',
            
    //     ]);
    //     $result=Orders::create($data);
    //     if($result){
    //         return redirect()->route('order.create')->with('success','Order successfully');
    //     }else{
    //         echo 'error';
    //     }

    // }

    // /**
    //  * Display the specified resource.
    //  */
    // public function show(Orders $orders)
    // {
    //     //
    // }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
    // public function edit($id)
    // {
    //     $order = Orders::where('id', $id)->first();
    //     return view('Backend.Order.edit', compact('order'));
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request)
    // {
    //      $data = $request->validate([
    //         'status' => 'required|string|max:255',
    //         'shipping_address' => 'required|string',
    //     ]);
    //     $id = $request->id;
    //    $result=Orders::where('id', $id)->update($data);
    //      if($result){
    //         return redirect()->route('order.index')->with('success','Order Update successfully');
    //     }else{
    //         echo 'error';
    //     }

    // }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(Request $request)
    // {
    //     $id = $request->order_id;
    //     $delete = Orders::where('id', $id)->delete();
    //     if($delete){
    //         return redirect()->route('order.index')->with('success','Order Delete Successfully');
    //     }else{
    //         echo 'error';
    //     }
    // }

     // Show all orders
    public function index()
    {
        $orders = Orders::with('user')->paginate(10);
        return view('backend.Order.index', compact('orders'));
    }

    // Show form to create new order
    public function create()
    {
        $products = Product::all();
        return view('backend.Order.create', compact( 'products'));
    }

    // Store new order + order items
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|string',
            'shipping_address' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.sale_price' => 'required|numeric|min:0', // changed from price to sale_price
        ]);
        $total = 0;
        foreach ($data['items'] as $item) {
            $total += $item['qty'] * $item['sale_price']; // use sale_price here
        }

        $order = Orders::create([
            'user_id' => $data['user_id'],
            'total' => $total,
            'status' => $data['status'],
            'shipping_address' => $data['shipping_address'],
        ]);

        foreach ($data['items'] as $item) {
            $order->items()->create([
                'product_id'  => $item['product_id'],
                'qty'         => $item['qty'],
                'sale_price'  => $item['sale_price'], // use sale_price here
            ]);
        }
        if($order){
            echo'success';
        }else{
            echo 'error';
        }

        // return redirect()->route('backend.Order.index')->with('success', 'Order created successfully');
    }


    // Show single order with items
    // public function show(Order $order)
    // {
    //     $order->load('user', 'items.product');
    //     return view('orders.show', compact('order'));
    // }

    // // Show form to edit order + items
    // public function edit(Order $order)
    // {
    //     $order->load('items');
    //     $users = User::all();
    //     $products = Product::all();
    //     return view('orders.edit', compact('order', 'users', 'products'));
    // }

    // // Update order + items
    // public function update(Request $request, Order $order)
    // {
    //     $request->validate([
    //         'user_id' => 'required|exists:users,id',
    //         'status' => 'required|string',
    //         'shipping_address' => 'required|string',
    //         'items' => 'required|array|min:1',
    //         'items.*.product_id' => 'required|exists:products,id',
    //         'items.*.quantity' => 'required|integer|min:1',
    //         'items.*.price' => 'required|numeric|min:0',
    //     ]);

    //     $total = 0;
    //     foreach ($request->items as $item) {
    //         $total += $item['quantity'] * $item['price'];
    //     }

    //     $order->update([
    //         'user_id' => $request->user_id,
    //         'total' => $total,
    //         'status' => $request->status,
    //         'shipping_address' => $request->shipping_address,
    //     ]);

    //     // Sync order items: delete old, add new
    //     $order->items()->delete();

    //     foreach ($request->items as $item) {
    //         $order->items()->create($item);
    //     }

    //     return redirect()->route('orders.index')->with('success', 'Order updated successfully');
    // }

    // // Delete order + its items
    // public function destroy(Order $order)
    // {
    //     $order->delete(); // cascade deletes order items because of foreign key
    //     return redirect()->route('orders.index')->with('success', 'Order deleted successfully');
    // }
}
