<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    // Mostrar el carrito
    public function index()
    {
        $cartItems = session()->get('cart', []);
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cartItems));
        return view('layouts.Shop.cart', compact('cartItems', 'total'));
    }

    // Agregar un producto al carrito SIN cantidad inicial
    public function add(Request $request)
{
    // Validar que se reciban los datos necesarios
    $request->validate([
        'id'    => 'required',
        'name'  => 'required',
        'price' => 'required|numeric',
    ]);

    // Obtener el carrito de la sesión, o un arreglo vacío si no existe
    $cart = session()->get('cart', []);
    $id = $request->id;

    // Si el producto ya está en el carrito, se incrementa la cantidad
    if (isset($cart[$id])) {
        $cart[$id]['quantity']++;
    } else {
        // Si no existe, se agrega con cantidad inicial 1
        $cart[$id] = [
            'id'       => $id,
            'name'     => $request->name,
            'price'    => $request->price,
            'image'    => $request->image ?? null,
            'quantity' => 1,
        ];
    }

    // Guardar el carrito en la sesión
    session()->put('cart', $cart);

    // Redirigir de vuelta con mensaje de éxito
    return redirect()->back()->with('success', 'Producto agregado al carrito.');
}


    // Actualizar la cantidad de un producto en el carrito
    public function update(Request $request)
    {

        Log::info("Método update() ejecutado con datos:", $request->all()); // Guarda cada solicitud en logs

    $cart = session()->get('cart', []);

    if (isset($cart[$request->id])) {
        $cart[$request->id]['quantity'] = $request->quantity;
        $cart[$request->id]['subtotal'] = $cart[$request->id]['price'] * $cart[$request->id]['quantity'];
        session()->put('cart', $cart);
    }

    return response()->json([
        'success' => true, 
        'new_total' => array_sum(array_map(fn($item) => $item['subtotal'], $cart))
    ]);
    }

    // Eliminar un producto del carrito
    public function remove(Request $request)
{
    // Validamos que se envíe el id
    $validated = $request->validate([
        'id' => 'required'
    ]);

    // Obtenemos el carrito de la sesión o un arreglo vacío
    $cart = session()->get('cart', []);
    $id = $validated['id'];

    // Si el producto existe en el carrito, lo eliminamos
    if (isset($cart[$id])) {
        unset($cart[$id]);
        session()->put('cart', $cart);
        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado del carrito',
            'cart'    => $cart
        ]);
    } else {
        return response()->json([
            'success' => false,
            'message' => 'Producto no encontrado en el carrito'
        ], 404);
    }
}


    // Vaciar todo el carrito
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Carrito vaciado.');
    }
}

