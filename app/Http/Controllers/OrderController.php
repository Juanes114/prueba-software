<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\Order_detail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        $products = Product::all();
        $orders = Order::all();
        $order_details = Order_detail::all();
        return view('orders.index', compact('users', 'products', 'orders', 'order_details'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $products = Product::all();
        return view('orders.create', compact('users', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'products' => 'required|array',
            'products.*.quantity' => 'required|integer|min:1',
        ]);

        // Crear la orden
        $order = Order::create([
            'user_id' => $request->user_id,
            'status' => 'pending', // o cualquier otro estado inicial
        ]);

        // Asociar los productos a la orden
        foreach ($request->products as $productId => $productData) {
            if (isset($productData['selected'])) {
                $order->products()->attach($productId, ['quantity' => $productData['quantity']]);
            }
        }

        return redirect()->route('orders.index')->with('success', 'Orden creada con éxito.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $order = Order::find($id);
        $order_details = Order_detail::where('order_id', $id)->get();
        $user = User::find($order->user_id);
        $products = Product::all();
        return view('orders.edit', compact('order', 'order_details', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::find($request->id);
        $order->user_id = $request->user_id;

        $selectedOrderDetails = $request->order_detail;
        
            foreach ($selectedOrderDetails as $orderDetail) {
                $orderDetailModel = Order_detail::find($orderDetail['id']);
                if ($orderDetailModel) {
                    $orderDetailModel->quantity = $orderDetail['quantity'];
                    $orderDetailModel->save();
                }
            }
        return redirect()->route('orders.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::find($id);
        $order_details = Order_detail::where('order_id', $id)->get();
        foreach ($order_details as $order_detail) {
            $order_detail->delete();
        }
        $order->delete();
        return redirect()->route('orders.index');
    }

    public function proceedCheckout(Request $request)
    {
        // Si el usuario no está autenticado, almacenar la URL del carrito (o la que prefieras)
        // y redirigirlo al login.
        if (!Auth::check()) {
            session()->put('url.intended', route('cart.index')); // Asegúrate de tener la ruta del carrito
            return redirect()->route('login');
        }
        
        // Obtener el carrito desde la sesión y verificar que no esté vacío
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'El carrito está vacío.');
        }
        
        // Crear la orden con status 'pendiente' y fecha actual
        $order = new Order();
        $order->user_id = Auth::user()->id;
        $order->date = \Carbon\Carbon::now();
        $order->status = 'pendiente';
        $order->save();
        
        // Generar los detalles de la orden por cada producto en el carrito
        foreach ($cart as $item) {
            $orderDetail = new Order_Detail();
            $orderDetail->order_id = $order->id;
            $orderDetail->product_id = $item['id'];
            $orderDetail->quantity = $item['quantity'];
            $orderDetail->subtotal = $item['price'] * $item['quantity'];
            $orderDetail->save();
        }
        
        // Limpiar el carrito
        session()->forget('cart');
        
        // Redirigir a la vista checkout, pasando el id de la orden recién creada
        return redirect()->route('chackout.index', ['orderId' => $order->id]);
    }
    
}
