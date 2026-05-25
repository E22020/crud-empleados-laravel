<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body style="text-align: center; max-width: 600px; margin: 40px auto; border: 1px solid #ccc; padding: 20px;" >
    <h2>Editar Empleado</h2>
    <br>
    <form class="form-group" action="{{ route('empleados.update', $empleado) }}" method="POST">
        @csrf
        @method('PUT')
        @include('empleados._form')
        <br>
        <button type="button" class="btn btn-danger"><a style="color: white" href="{{ route('empleados.index') }}">Cancelar</a></button>
        
        <button type="submit" class="btn btn-success">Actualizar</button>
    </form>
</body>
</html>