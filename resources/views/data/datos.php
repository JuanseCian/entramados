<!-- resources/views/data/index.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legajos</title>
</head>
<body>
    <h1>Legajos</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>DNI</th>
                <th>Fecha Ingreso</th>
                <th>Motivo Ingreso</th>
                <th>Referente Familiar</th>
                <th>Encargado</th>
                <th>Localidad</th>
                <th>Fecha Nacimiento</th>
                <th>Dirección</th>
                <th>Barrio</th>
                <th>CUD</th>
                <th>Problematica</th>
                <th>Sub Problemática</th>
                <th>Número</th>
            </tr>
        </thead>
        <tbody>
            @foreach($legajos as $legajo)
            <tr>
                <td>{{ $legajo->nombre }}</td>
                <td>{{ $legajo->apellido }}</td>
                <td>{{ $legajo->dni }}</td>
                <td>{{ $legajo->fecha_ingreso }}</td>
                <td>{{ $legajo->motivo_ingreso }}</td>
                <td>{{ $legajo->referenteFamiliar->nombre ?? 'N/A' }}</td>
                <td>{{ $legajo->encargado->nombre ?? 'N/A' }}</td>
                <td>{{ $legajo->localidad->nombre ?? 'N/A' }}</td>
                <td>{{ $legajo->fecha_nacimiento }}</td>
                <td>{{ $legajo->direccion }}</td>
                <td>{{ $legajo->barrio->nombre ?? 'N/A' }}</td>
                <td>{{ $legajo->cud->numero_cud ?? 'N/A' }}</td>
                <td>{{ $legajo->problema->nombre ?? 'N/A' }}</td>
                <td>{{ $legajo->subProblema->nombre ?? 'N/A' }}</td>
                <td>{{ $legajo->numero }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
