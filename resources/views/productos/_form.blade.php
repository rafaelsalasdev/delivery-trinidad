<div class="mb-3">
    <label class="form-label">Nombre del producto</label>
    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $producto->nombre ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Descripcion</label>
    <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label">Precio (Bs.)</label>
    <input type="number" step="0.01" min="0" name="precio" class="form-control" value="{{ old('precio', $producto->precio ?? '') }}" required>
</div>
<div class="form-check mb-3">
    <input type="checkbox" name="disponible" value="1" class="form-check-input" id="disponible" {{ old('disponible', $producto->disponible ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="disponible">Disponible</label>
</div>
