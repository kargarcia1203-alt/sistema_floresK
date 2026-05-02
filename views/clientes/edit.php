<?php include 'views/layout/header.php'; ?>

<div class="card form-card">
    <div class="top-links">
        <a href="index.php">🏠 Panel de Control</a>
        <a href="index.php?action=clientes">← Volver a lista</a>
    </div>

    <h1>✏️ Editar Cliente</h1>

    <form action="index.php?action=cliente_update" method="post" class="form">
        <input type="hidden" name="id_cliente" value="<?= htmlspecialchars($cliente['id_cliente'] ?? '') ?>">

        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input id="nombre" type="text" name="nombre" value="<?= htmlspecialchars($cliente['nombre'] ?? '') ?>" required autocomplete="off">
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input id="telefono" type="text" name="telefono" value="<?= htmlspecialchars($cliente['telefono'] ?? '') ?>" autocomplete="off">
        </div>

        <div class="form-group">
            <label for="correo">Correo</label>
            <input id="correo" type="email" name="correo" value="<?= htmlspecialchars($cliente['correo'] ?? '') ?>" autocomplete="off">
        </div>

        <div class="form-group">
            <label for="estado">Estado</label>
            <select id="estado" name="estado" required>
                <option value="1" <?= (($cliente['estado'] ?? '') === '1' || ($cliente['estado'] ?? '') === 1) ? 'selected' : '' ?>>Activo</option>
                <option value="0" <?= (($cliente['estado'] ?? '') === '0' || ($cliente['estado'] ?? '') === 0) ? 'selected' : '' ?>>Inactivo</option>
            </select>
        </div>

        <button type="submit" class="btn">💾 Actualizar Cliente</button>
    </form>
</div>

<?php include 'views/layout/footer.php'; ?>