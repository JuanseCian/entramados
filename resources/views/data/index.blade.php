<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

    <!-- resources/views/otra_vista.blade.php -->

<!-- ... (otros elementos de la vista) ... -->

<!-- Botón para redirigir a la edición del CUD -->
<a href="{{ route('cud.edit', $cud->id) }}">
    <button type="button">Editar CUD</button>
</a>

<!-- ... (otros elementos de la vista) ... -->

    
</body>
</html>
