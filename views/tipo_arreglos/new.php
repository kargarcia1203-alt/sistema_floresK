<?php include 'views/layout/header.php'; ?>

<div class="card">
    <div class="top-links">
        <a href="index.php">🏠 Panel de Control</a>
        <a href="index.php?action=tipo_arreglos">← Volver</a>
    </div>

    <h1>🌸 Nuevo Tipo de Arreglo</h1>

    <form action="index.php?action=tipo_create" method="post" class="form">
        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <input type="text" id="descripcion" name="descripcion">
        </div>

        <div class="form-group">
            <label for="precio">Precio</label>
            <input type="number" step="0.01" id="precio" name="precio" required>
        </div>

        <button type="submit" class="btn">💾 Guardar Tipo</button>
    </form>
</div>

<?php include 'views/layout/footer.php'; ?>