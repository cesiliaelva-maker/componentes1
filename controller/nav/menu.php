
<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
?>

<aside class="col-12 col-lg-2">

    <div class="menu-lateral">

        <h6 class="menu-titulo">MENÚ PRINCIPAL</h6>

        <a href="index3.php"
           class="menu-enlace <?php echo ($paginaActual == 'index3.php') ? 'activo' : ''; ?>">

            <span>⌂</span>
            Inicio
        </a>

        <a href="clientes.php" class="menu-enlace">
            <span>♙</span>
            Clientes
        </a>

        <a href="productos.php" class="menu-enlace">
            <span>▣</span>
            Productos
        </a>

        <a href="ventas.php" class="menu-enlace">
            <span>▤</span>
            Ventas
        </a>

    </div>

</aside>
