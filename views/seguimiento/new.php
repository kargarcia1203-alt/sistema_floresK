<?php include 'views/layout/header.php'; ?>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#f4f6f9;
}

.container{
    max-width:650px;
    margin:40px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h1{
    text-align:center;
    margin-bottom:15px;
    color:#333;
}

.top-links{
    display:flex;
    justify-content:space-between;
    margin-bottom:15px;
}

a{
    text-decoration:none;
    color:#2a5298;
    font-weight:bold;
}

a:hover{
    text-decoration:underline;
}

label{
    font-size:14px;
    color:#555;
    display:block;
    margin-top:12px;
}

input, select{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    transition:0.3s;
}

input:focus, select:focus{
    border-color:#2a5298;
    box-shadow:0 0 5px rgba(42,82,152,0.3);
}

button{
    width:100%;
    margin-top:20px;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#2a5298;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#1e3c72;
}

.map{
    margin-top:15px;
    border-radius:10px;
    overflow:hidden;
}
</style>

<div class="container">

    <div class="card">

        <div class="top-links">
            <a href="index.php">🏠 Panel</a>
            <a href="index.php?action=seguimiento">← Volver</a>
        </div>

        <h1>🚚 Nuevo Seguimiento</h1>

        <?php if (isset($_SESSION['error'])): ?>
            <div style="background:#fee; color:#c33; padding:10px; border-radius:5px; margin-bottom:15px; border:1px solid #fcc;">
                <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="index.php?action=seguimiento_create" method="post">

            <label>Pedido</label>
            <select name="id_pedido" required>
                <option value="">-- Selecciona un pedido --</option>
                <?php foreach($pedidos as $p): ?>
                    <option value="<?= htmlspecialchars($p['id_pedido']) ?>">
                        Pedido #<?= htmlspecialchars($p['id_pedido']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Ubicación</label>
            <input type="text" id="ubicacion" name="ubicacion">

            <button type="submit">💾 Guardar Seguimiento</button>

        </form>

    </div>

</div>

<?php include 'views/layout/footer.php'; ?>
