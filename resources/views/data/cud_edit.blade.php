<!-- resources/views/data/cud_edit.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar CUD</title>
</head>
<body>
    <h1>Editar CUD</h1>

    @if (session('success'))
        <div style="color: green;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('cud.update', $cud->id) }}" method="POST">
        @csrf
        <div>
            <label for="numero_cud">Número CUD:</label>
            <input type="text" name="numero_cud" value="{{ $cud->numero_cud }}" required>
        </div>

        <div>
            <label for="provincia">Provincia:</label>
            <input type="text" name="provincia" value="{{ $cud->provincia }}" required>
        </div>

        <div>
            <label for="observaciones">Observaciones:</label>
            <textarea name="observaciones">{{ $cud->observaciones }}</textarea>
        </div>

        <div>
            <label for="vigencia">Vigencia:</label>
            <input type="date" name="vigencia" value="{{ $cud->vigencia }}" required>
        </div>

        <div>
            <label for="vencimiento">Vencimiento:</label>
            <input type="date" name="vencimiento" value="{{ $cud->vencimiento }}" required>
        </div>

        <div>
            <button type="submit">Actualizar</button>
        </div>
    </form>
</body>
</html>
