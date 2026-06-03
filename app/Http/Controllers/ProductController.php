<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->save();
        return redirect()->route('products.index');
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
        $product = Product::find($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::find($id);
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->save();
        return redirect()->route('products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect()->route('products.index');
    }

    public function report(Request $request)
{
    // Obtener el rango de precios; si no se especifica, se usa un rango amplio
    $priceMin = $request->input('price_min', 0);
    $priceMax = $request->input('price_max', 99999999);

    // Filtrar los productos por el rango de precios
    $products = Product::whereBetween('price', [$priceMin, $priceMax])->get();

    // Obtener el tipo de reporte (pdf o csv)
    $reportType = $request->input('reportType');

    if ($reportType === 'pdf') {
        // Generar PDF utilizando Dompdf (asegúrate de tener instalado barryvdh/laravel-dompdf)
        $pdf = Pdf::loadView('products.report_pdf', compact('products', 'priceMin', 'priceMax'));
        return $pdf->download('productos_report.pdf');
    } elseif ($reportType === 'csv') {
        // Generar CSV en línea
        $filename = 'productos_report.csv';
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function() use ($products) {
            $handle = fopen('php://output', 'w');
            // Encabezado del CSV
            fputcsv($handle, ['ID', 'Nombre', 'Precio']);
            // Datos
            foreach ($products as $product) {
                fputcsv($handle, [
                    $product->id,
                    $product->name,
                    number_format($product->price, 2)
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    } else {
        return redirect()->back()->with('error', 'Tipo de reporte inválido.');
    }
}
}