<?php include 'views/layout/header.php'; ?>

<div class="card form-card">
    <div class="top-links">
        <a href="index.php">🏠 Panel</a>
        <a href="index.php?action=direccion">← Volver</a>
    </div>

    <h1>📍 Editar Dirección</h1>

    <form action="index.php?action=direccion_update" method="post" class="form">

            <input type="hidden" name="id_direccion"
                   value="<?= htmlspecialchars($direccion['id_direccion']) ?>">

            <label>Dirección</label>
            <input type="text" name="direccion"
                   value="<?= htmlspecialchars($direccion['direccion']) ?>" required>

            <label>Referencia</label>
            <input type="text" name="referencia"
                   value="<?= htmlspecialchars($direccion['referencia']) ?>">

            <label>Estado</label>
            <select name="estado">
                <option value="1" <?= ($direccion['estado'] == 1) ? 'selected' : '' ?>>Activo</option>
                <option value="0" <?= ($direccion['estado'] == 0) ? 'selected' : '' ?>>Inactivo</option>
            </select>

            <button type="submit" class="btn">💾 Actualizar Dirección</button>

        </form>

    </div>

<?php include 'views/layout/footer.php'; ?>