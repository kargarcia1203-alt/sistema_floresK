<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login</title>

<link rel="stylesheet" href="CSS/login.css">

</head>
<body>

<div class="login-box">

    <h1>🔐 Login</h1>

    <?php if (!empty($error)): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="index.php?action=login_post" method="post" autocomplete="off">

        <label for="username">Usuario</label>
        <input type="text" id="username" name="username" required autocomplete="off">

        <label for="clave">Clave</label>
        <input type="password" id="clave" name="clave" required autocomplete="off">

        <button type="submit">Ingresar</button>

    </form>

</div>

</body>
</html>