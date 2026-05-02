<?php include 'views/layout/header.php'; ?>

<div class="card">
    <div class="top-links">
        <a href="index.php">🏠 Panel de Control</a>
        <a href="index.php?action=usuarios">← Volver</a>
    </div>

    <h1>✏️ Editar Usuario</h1>

    <form action="index.php?action=usuario_update" method="post" class="form">
        <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($usuario['id_usuario'] ?? '') ?>">

        <div class="form-group">
            <label for="codigo">Código</label>
            <input type="text" id="codigo" name="codigo" value="<?= htmlspecialchars($usuario['codigo'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($usuario['username'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="clave">Nueva Clave (dejar vacío para no cambiar)</label>
            <input type="password" id="clave" name="clave">
        </div>

        <div class="form-group">
            <label for="id_rol">Rol</label>
            <select id="id_rol" name="id_rol">
                <option value="1" <?= ($usuario['id_rol'] ?? '')==1?'selected':'' ?>>Administrador</option>
                <option value="2" <?= ($usuario['id_rol'] ?? '')==2?'selected':'' ?>>Vendedor</option>
                <option value="3" <?= ($usuario['id_rol'] ?? '')==3?'selected':'' ?>>Operador</option>
            </select>
        </div>

        <div class="form-group">
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
                <option value="1" <?= ($usuario['estado'] ?? '') === '1' || ($usuario['estado'] ?? '') === 1 ? 'selected' : ''; ?>>🟢 Activo</option>
                <option value="0" <?= ($usuario['estado'] ?? '') === '0' || ($usuario['estado'] ?? '') === 0 ? 'selected' : ''; ?>>🔴 Inactivo</option>
            </select>
        </div>

        <button type="submit" class="btn">💾 Actualizar Usuario</button>
    </form>
</div>

<?php include 'views/layout/footer.php'; ?>