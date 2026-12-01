<?php
require_once __DIR__ . '/../conexion_bd.php';

$mensaje = '';
$tipoMensaje = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'crear') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = filter_var($_POST['precio'] ?? '', FILTER_VALIDATE_FLOAT);
    $stock = filter_var($_POST['stock'] ?? '', FILTER_VALIDATE_INT);

    if ($nombre === '' || $precio === false || $precio < 0 || $stock === false || $stock < 0) {
        $mensaje = 'Completa un nombre válido, precio mayor o igual a 0 y stock entero no negativo.';
        $tipoMensaje = 'danger';
    } else {
        $stmt = $conexion->prepare(
            "INSERT INTO productos (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)"
        );
        if ($stmt) {
            $stmt->bind_param("ssdi", $nombre, $descripcion, $precio, $stock);
            if ($stmt->execute()) {
                header("Location: productos.php?creado=1");
                exit;
            } else {
                $mensaje = 'Error al guardar el producto: ' . $stmt->error;
                $tipoMensaje = 'danger';
            }
            $stmt->close();
        } else {
            $mensaje = 'Error al preparar la consulta: ' . $conexion->error;
            $tipoMensaje = 'danger';
        }
    }
}

if (isset($_GET['creado']) && $_GET['creado'] === '1') {
    $mensaje = 'Producto registrado correctamente.';
    $tipoMensaje = 'success';
}

$productos = [];
$sql = "SELECT id, nombre, descripcion, precio, stock FROM productos ORDER BY id DESC";
$resultado = $conexion->query($sql);

if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        $productos[] = $fila;
    }
    $resultado->free();
} else {
    $mensaje = 'Error al consultar productos: ' . $conexion->error;
    $tipoMensaje = 'danger';
}
?>
<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Productos - Panel de administración</title>

    <!-- Bootstrap 5.3.8 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"
    >

    <!-- CSS personalizado -->
    <link rel="stylesheet" href="/componentes1/controller/style/style.css?v=2">
</head>

<body>

    <!-- Cabecera -->
    <header>
        <?php include 'nav/header.php'; ?>
    </header>

    <main class="container-fluid dashboard">

        <div class="row g-4">

            <!-- MENÚ LATERAL -->
            <aside class="col-12 col-lg-2">

                <div class="menu-lateral">

                    <h6 class="menu-titulo">MENÚ PRINCIPAL</h6>

                    <a href="index3.php" class="menu-enlace">
                        <span>&#8962;</span> Inicio
                    </a>

                    <a href="clientes.php" class="menu-enlace">
                        <span>&#9817;</span> Clientes
                    </a>

                    <a href="productos.php" class="menu-enlace activo">
                        <span>&#9699;</span> Productos
                    </a>

                    <a href="facturacion.php" class="menu-enlace">
                        <span>&#9700;</span> Facturación
                    </a>

                </div>

            </aside>

            <!-- CONTENIDO PRINCIPAL -->
            <section class="col-12 col-lg-10 py-3">

                <?php if ($mensaje !== ''): ?>
                    <div class="alert alert-<?php echo htmlspecialchars($tipoMensaje, ENT_QUOTES, 'UTF-8'); ?> alert-dismissible fade show mb-4" role="alert">
                        <?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <div>
                        <h2 class="h3 fw-bold mb-1">Productos</h2>
                        <p class="text-muted mb-0">Administra el catálogo y el stock de tu tienda.</p>
                    </div>

                    <button type="button" class="btn btn-primary fw-semibold px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalNuevoProducto">
                        + Nuevo producto
                    </button>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-primary bg-opacity-25">
                                    <tr>
                                        <th scope="col" class="py-3 px-3">Nombre</th>
                                        <th scope="col" class="py-3 px-3">Descripción</th>
                                        <th scope="col" class="py-3 px-3">Precio</th>
                                        <th scope="col" class="py-3 px-3">Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($productos)): ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">
                                                No hay productos registrados.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($productos as $producto): ?>
                                            <tr>
                                                <td class="px-3"><?php echo htmlspecialchars($producto['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td class="px-3"><?php echo htmlspecialchars($producto['descripcion'] ?: '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td class="px-3"><?php echo number_format((float)$producto['precio'], 2, ',', '.'); ?> &euro;</td>
                                                <td class="px-3"><?php echo (int)$producto['stock']; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </section>

        </div>

    </main>

    <!-- Modal Nuevo Producto -->
    <div class="modal fade" id="modalNuevoProducto" tabindex="-1" aria-labelledby="tituloModalNuevoProducto" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="productos.php">
                    <input type="hidden" name="accion" value="crear">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tituloModalNuevoProducto">Registrar nuevo producto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="prod_nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="prod_nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="prod_descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="prod_descripcion" name="descripcion" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="prod_precio" class="form-label">Precio (€)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="prod_precio" name="precio" required>
                        </div>
                        <div class="mb-3">
                            <label for="prod_stock" class="form-label">Stock</label>
                            <input type="number" min="0" class="form-control" id="prod_stock" name="stock" value="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"
    ></script>

</body>

</html>