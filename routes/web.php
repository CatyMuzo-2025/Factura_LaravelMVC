
<?php

// Importa la clase FacturaController para poder usarla en las rutas
use App\Http\Controllers\FacturaController;

// Importa la fachada Route de Laravel para definir rutas
use Illuminate\Support\Facades\Route;

// Define una ruta GET para la URL '/factura' que llama al método 'index' del FacturaController
// El nombre 'factura.index' permite referenciar esta ruta en otras partes de la aplicación
Route::get('/factura', [FacturaController::class, 'index'])->name('factura.index');

// Define una ruta POST para la URL '/factura' que llama al método 'calcular' del FacturaController
// Esta ruta procesa los datos enviados desde el formulario y el nombre 'factura.calcular' la identifica
Route::post('/factura', [FacturaController::class, 'calcular'])->name('factura.calcular');