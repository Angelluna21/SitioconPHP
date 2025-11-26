<?php require "header.php"; ?>

<h1>Agregar Nuevo Cliente</h1>

<form action="cliente-guardar.php" method="post">
    <p>
        <label>
            Nombre del Cliente / Empresa: <br>
            <input type="text" name="nombre" required autofocus>
        </label>
    </p>

    <p>
        <button type="submit">Guardar</button>
        <a href="clientes.php" style="margin-left:10px; color:red;">Cancelar</a>
    </p>
</form>

<?php require "footer.php"; ?>