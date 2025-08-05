<?php

// Define el espacio de nombres para el controlador, ubicado en App\Http\Controllers
namespace App\Http\Controllers;

// Importa la clase Request para manejar las solicitudes HTTP
use Illuminate\Http\Request;


// Declara la clase FacturaController que extiende de la clase base Controller de Laravel
class FacturaController extends Controller
{
    // Mostrar el formulario
    public function index()
    {
        return view('factura');
    }

    // Procesar el formulario y calcular la factura
    public function calcular(Request $request)
    {
        // Validar los datos de entrada
        $validated = $request->validate([
            'cliente' => 'required|string|max:255',// El campo cliente debe ser obligatorio, cadena de texto, máx. 255 caracteres
            'producto' => 'required|string|max:255',// El campo producto debe ser obligatorio, cadena de texto, máx. 255 caracteres
            'cantidad' => 'required|integer|min:1',// El campo cantidad debe ser obligatorio, entero, mínimo 1
            'precio' => 'required|numeric|min:0.01',// El campo precio debe ser obligatorio, numérico, mínimo 0.01
            'iva' => 'nullable|numeric|min:0', // El campo iva es opcional, numérico, mínimo 0
        ]);

        // Obtener los datos validados
        $cliente = $validated['cliente'];
        $producto = $validated['producto'];
        $cantidad = $validated['cantidad'];
        $precio = $validated['precio'];
        $iva = $validated['iva'] ?? 12; // Si no se ingresa IVA, usar 12%

        // Calcular subtotal, IVA y total
        $subtotal = $cantidad * $precio;// Calcula el subtotal (cantidad * precio unitario)
        $montoIva = $subtotal * ($iva / 100);// Calcula el monto del IVA (subtotal * porcentaje de IVA)
        $total = $subtotal + $montoIva;// Calcula el total (subtotal + monto del IVA)

        // Formatear los valores para la salida
        $data = [
            'cliente' => $cliente,
            'producto' => $producto,
            'cantidad' => $cantidad,
            'precio' => number_format($precio, 2),// Precio unitario formateado con 2 decimales
            'subtotal' => number_format($subtotal, 2),
            'iva' => number_format($iva, 2),
            'monto_iva' => number_format($montoIva, 2),
            'total' => number_format($total, 2),// Total formateado
        ];

        // Retornar la vista con los resultados
        return view ('factura_resultados',$data);
    }
}