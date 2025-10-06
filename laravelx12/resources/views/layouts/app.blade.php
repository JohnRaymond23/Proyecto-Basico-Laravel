<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>
   
    <a href="/">Welcome</a> | 
    <a href="/suma">Aplicación de la suma</a> | 
    <a href="/inicio">Bienvenida a Laravel 12</a> |
    <a href="/productos">Lista de Productos</a>

    <br><br>
    @yield('content')
    
    <!-- <br>
    <p>Hola desde el Template</p> -->
</body>
</html>