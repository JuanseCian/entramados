<!DOCTYPE html>
<html>
<head>
    <title>Detalles del CUD</title>
</head>
<body>
    <h1>Detalles del CUD</h1>
    <p>ID: {{ $cud->id }}</p>
    <p>Número CUD: {{ $cud->numero_cud }}</p>
    <p>Provincia: {{ $cud->provincia }}</p>
    <p>Observaciones: {{ $cud->observaciones }}</p>
    <p>Vigencia: {{ $cud->vigencia }}</p>
    <p>Vencimiento: {{ $cud->vencimiento }}</p>
    <a href="{{ route('formulario.index') }}">Volver a la lista</a>
</body>
</html>