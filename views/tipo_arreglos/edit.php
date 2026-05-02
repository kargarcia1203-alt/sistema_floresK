<?php include 'views/layout/header.php'; ?>

<div class="card">
    <div class="top-links">
        <a href="index.php">🏠 Panel de Control</a>
        <a href="index.php?action=tipo_arreglos">← Volver</a>
    </div>

    <h1>🌸 Editar Tipo de Arreglo</h1>

    <form action="index.php?action=tipo_update" method="post" class="form">
        <input type="hidden" name="id_tipo" value="<?= htmlspecialchars($tipo['id_tipo']) ?>">

        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($tipo['nombre']) ?>" required>
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <input type="text" id="descripcion" name="descripcion" value="<?= htmlspecialchars($tipo['descripcion']) ?>">
        </div>

        <div class="form-group">
            <label for="precio">Precio Base</label>
            <input type="number" step="0.01" id="precio" name="precio" value="<?= number_format(floatval($tipo['precio_base'] ?? 0), 2) ?>" required>
        </div>

        <div class="form-group">
            <label for="estado">Estado</label>
            <select id="estado" name="estado" required>
                <option value="1" <?= (($tipo['estado'] ?? '') === '1' || $tipo['estado'] === 1) ? 'selected' : '' ?>>🟢 Activo</option>
                <option value="0" <?= (($tipo['estado'] ?? '') === '0' || $tipo['estado'] === 0) ? 'selected' : '' ?>>🔴 Inactivo</option>
            </select>
        </div>

        <button type="submit" class="btn">💾 Actualizar Tipo</button>
    </form>
</div>

<?php include 'views/layout/footer.php'; ?>