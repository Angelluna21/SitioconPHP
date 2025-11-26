<?php require "header.php"; ?>

<h1>Iniciar Sesión</h1>

<form action="login-procesa.php" method="post">
    <p>
        <label>Usuario (cue): <br>
        <input type="text" name="cue" required></label>
    </p>
    <p>
        <label>Contraseña (matc): <br>
        <input type="password" name="matc" required></label>
    </p>
    <button type="submit">Entrar</button>
</form>

<p><em>(Nota para probar: Usuario: <b>admin</b> / Contraseña: <b>secreto</b>)</em></p>

<?php require "footer.php"; ?>