<div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $comercio->nombre ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Categoria</label>
    <input type="text" name="categoria" class="form-control" placeholder="Comida rapida, Farmacia, Abarrotes..." value="{{ old('categoria', $comercio->categoria ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Direccion</label>
    <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $comercio->direccion ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Telefono</label>
    <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $comercio->telefono ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Horario</label>
    <input type="text" name="horario" class="form-control" placeholder="Lun-Sab 09:00-21:00" value="{{ old('horario', $comercio->horario ?? '') }}">
</div>
