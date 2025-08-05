<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv= "X-UA-Compatible" content="ie=edge">
    <title>Resultado de la Factura</title>
    <link rel="stylesheet" href="{{ asset ('lib/bootstrap/css/bootstrap.min.css') }}">
</head>
<body>
    <div class="container mt-5">
        <h1>***Factura***</h1>
        <div class="card mt-4">
            <div class="card-body">
                <p><strong>Cliente:</strong> {{ $cliente }}</p>
                <p><strong>Producto:</strong> {{ $producto }}</p>
                <p><strong>Cantidad:</strong> {{ $cantidad }}</p>
                <p><strong>Precio unitario:</strong> ${{ $precio }}</p>
                <p><strong>Subtotal:</strong> ${{ $subtotal }}</p>
                <p><strong>IVA ({{ $iva }}%):</strong> ${{ $monto_iva }}</p>
                <p><strong>Total a pagar:</strong> ${{ $total }}</p>
            </div>
        </div>
        <!-- Crea un enlace para regresar al formulario de factura, apuntando a la ruta nombrada 'factura.index' -->
        <a href="{{ route('factura.index') }}" class="btn btn-secondary mt-3">Volver al Formulario</a>
    </div>
    <footer class="bg-light text-center text-muted py-3 mt-5 border-top">
        <div class="container">
            <small>© 2025 Factura desde un formulario en Laravel MVC — Aplicaciones de Tecnologias Web- NRC 23357</small><br>
            <small>Desarrollado por Caterine Muzo</small>
        </div>
    </footer>
</body>
</html>