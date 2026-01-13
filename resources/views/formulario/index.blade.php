<!DOCTYPE html>
<html>
<head>
    <title>Lista de CUDs</title>
</head>
<body>
    <h1>Lista de CUDs</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Número CUD</th>
                <th>Provincia</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cuds as $cud)
            <tr>
                <td>{{ $cud->id }}</td>
                <td>{{ $cud->numero_cud }}</td>
                <td>{{ $cud->provincia }}</td>
                <td><a href="{{ route('formulario.show', $cud->id) }}">Ver</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>