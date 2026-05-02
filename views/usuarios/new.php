<?php include 'views/layout/header.php'; ?>

<div class="card">
    <div class="top-links">
        <a href="index.php">🏠 Panel de Control</a>
        <a href="index.php?action=usuarios">← Volver</a>
    </div>

    <h1>➕ Crear Usuario</h1>

    <form action="index.php?action=usuario_create" method="post" class="form">
        <div class="form-group">
            <label for="codigo">Código</label>
            <input type="text" id="codigo" name="codigo" required>
        </div>

        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required>
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>

        <div class="form-group">
            <label for="clave">Clave</label>
            <input type="password" id="clave" name="clave" required>
        </div>

        <div class="form-group">
            <label for="id_rol">Rol</label>
            <select id="id_rol" name="id_rol">
                <option value="1">Administrador</option>
                <option value="2">Vendedor</option>
                <option value="3">Operador</option>
            </select>
        </div>

        <button type="submit" class="btn">💾 Guardar Usuario</button>
    </form>
</div>

<?php include 'views/layout/footer.php'; ?>