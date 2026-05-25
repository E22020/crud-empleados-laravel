<label for="">Nombre</label>
<input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Pepito Perez" name="nombre" value="{{ old('nombre', $empleado->nombre ?? '') }}"> <br>
<label for="">Cargo</label>
<input type="text" class="form-control" id="exampleFormControlInput2" placeholder="Gerente" name="cargo" value="{{ old('cargo', $empleado->cargo ?? '') }}"> <br>
<label for="">Salario</label>
<input type="number" class="form-control" id="exampleFormControlInput3" placeholder="50000" name="salario" value="{{ old('salario', $empleado->salario ?? '') }}"> <br>
<label for="">Fecha de Contratación</label>
<input type="date" class="form-control" name="fecha_contratacion" value="{{ old('fecha_contratacion', $empleado->fecha_contratacion ?? '') }}"> <br>