<!-- resources/views/barrios/index.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Barrios</title>
</head>
<body>
    <h1>Listado de Barrios</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>ID Localidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barrios as $barrio)
                <tr>
                    <td>{{ $barrio->id }}</td>
                    <td>{{ $barrio->nombre }}</td>
                    <td>{{ $barrio->id_localidad }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
