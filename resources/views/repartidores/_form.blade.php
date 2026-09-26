<div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $repartidor->nombre ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Telefono</label>
    <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $repartidor->telefono ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Vehiculo</label>
    <input type="text" name="vehiculo" class="form-control" placeholder="Moto, bicicleta..." value="{{ old('vehiculo', $repartidor->vehiculo ?? '') }}">
</div>
@isset($repartidor)
<div class="form-check mb-3">
    <input type="checkbox" name="disponible" value="1" class="form-check-input" id="disponible" {{ old('disponible', $repartidor->disponible) ? 'checked' : '' }}>
    <label class="form-check-label" for="disponible">Disponible</label>
</div>
@endisset
