<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv= "X-UA-Compatible" content="ie=edge">
    <title>Factura-Laravel</title>
    <link rel="stylesheet" href="{{ asset ('lib/bootstrap/css/bootstrap.min.css') }}">
</head>
<body>
    <div class="container mt-5">
        <h1>***INGRESE DATOS***</h1>
        <!-- Define un formulario HTML que envía datos a la ruta nombrada 'factura.calcular' usando el método HTTP POST -->
        <!-- Incluye un token CSRF generado por Laravel para proteger el formulario contra ataques de Cross-Site Request Forgery   @csrf -->
        <form action="{{ route('factura.calcular') }}" method="POST" class="mt-4">
            @csrf
            <div class="mb-3">
                <label for="cliente" class="form-label">Nombre del Cliente</label>
                <input type="text" class="form-control" id="cliente" name="cliente" required>
            </div>
            <div class="mb-3">
                <label for="producto" class="form-label">Nombre del Producto</label>
                <input type="text" class="form-control" id="producto" name="producto" required>
            </div>
            <div class="mb-3">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input type="number" class="form-control" id="cantidad" name="cantidad" min="1" required>
            </div>
            <div class="mb-3">
                <label for="precio" class="form-label">Precio Unitario ($)</label>
                <input type="number" step="0.01" class="form-control" id="precio" name="precio" min="0.01" required>
            </div>
            <div class="mb-3">
                <label for="iva" class="form-label">Porcentaje de IVA (% - opcional, por defecto 12%)</label>
                <input type="number" step="0.01" class="form-control" id="iva" name="iva" min="0" placeholder="12">
            </div>
            <button type="submit" class="btn btn-primary">Calcular Factura</button>
        </form>
    </div>
        <footer class="bg-light text-center text-muted py-3 mt-5 border-top">
        <div class="container">
            <small>© 2025 Factura desde un formulario en Laravel MVC — Aplicaciones de Tecnologias Web- NRC 23357</small><br>
            <small>Desarrollado por Caterine Muzo</small>
        </div>
    </footer>
</body>
</html>