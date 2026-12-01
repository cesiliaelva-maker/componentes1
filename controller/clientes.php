
<?php
require_once __DIR__ . '/../conexion_bd.php';

$mensaje = '';
$tipoMensaje = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'crear') {
    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $passwordPlano = $_POST['password'] ?? '';
    $fechaNacimiento = trim($_POST['fecha_nacimiento'] ?? '');

    if ($nombre === '' || $apellido === '' || $correo === '' || $passwordPlano === '') {
        $mensaje = 'Completa nombre, apellido, correo y contraseÃ±a.';
        $tipoMensaje = 'danger';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'Introduce un correo electrÃ³nico vÃ¡lido.';
        $tipoMensaje = 'danger';
    } else {
        $fechaParam = ($fechaNacimiento !== '') ? $fechaNacimiento : null;
        $passwordHash = password_hash($passwordPlano, PASSWORD_DEFAULT);

        $stmt = $conexion->prepare(
            "INSERT INTO clientes (nombre, apellido, correo, password, fecha_nacimiento) VALUES (?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param("sssss", $nombre, $apellido, $correo, $passwordHash, $fechaParam);
            if ($stmt->execute()) {
                header("Location: clientes.php?creado=1");
                exit;
            } else {
                $mensaje = ($conexion->errno === 1062)
                    ? 'Ese correo electrÃ³nico ya estÃ¡ registrado.'
                    : 'Error al guardar el cliente: ' . $stmt->error;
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
    $mensaje = 'Cliente registrado correctamente.';
    $tipoMensaje = 'success';
}

$clientes = [];
$sql = "SELECT id, nombre, apellido, correo, fecha_nacimiento FROM clientes ORDER BY id DESC";
$resultado = $conexion->query($sql);

if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        $clientes[] = $fila;
    }
    $resultado->free();
} else {
    $mensaje = 'Error al consultar clientes: ' . $conexion->error;
    $tipoMensaje = 'danger';
}
?>
<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Clientes - Panel de administraciÃ³n</title>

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

            <!-- MENÃš LATERAL -->
            <aside class="col-12 col-lg-2">

                <div class="menu-lateral">

                    <h6 class="menu-titulo">MENÃš PRINCIPAL</h6>

                    <a href="index3.php" class="menu-enlace">
                        <span>&#8962;</span> Inicio
                    </a>

                    <a href="clientes.php" class="menu-enlace activo">
                        <span>&#9817;</span> Clientes
                    </a>

                    <a href="productos.php" class="menu-enlace"><span>&#9699;</span> Productos</a>

                    <a href="#" class="menu-enlace">
                        <span>&#9700;</span> FacturaciÃ³n
                    </a>

                </div>

            </aside>

            <!-- CONTENIDO PRINCIPAL -->
            <section class="col-12 col-lg-10 py-3">

                <!-- Aviso superior -->
                <div class="alert alert-info alert-dismissible fade show d-flex align-items-center justify-content-between mb-4" role="alert">
                    <div>
                        <strong>GestiÃ³n de clientes.</strong> Consulta suscripciones y solicitudes de recuperaciÃ³n de contraseÃ±a.
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>

                <?php if ($mensaje !== ''): ?>
                    <div class="alert alert-<?php echo htmlspecialchars($tipoMensaje, ENT_QUOTES, 'UTF-8'); ?> alert-dismissible fade show mb-4" role="alert">
                        <?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                <?php endif; ?>

                <!-- Encabezado de secciÃ³n y botones de estado -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <div>
                        <h2 class="h3 fw-bold mb-1">Clientes</h2>
                        <p class="text-muted mb-0">Administra la informaciÃ³n de tus clientes.</p>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-primary fw-semibold px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalNuevoCliente">
                            + Nuevo cliente
                        </button>
                        <button type="button" class="btn btn-outline-primary bg-white fw-semibold px-3 py-2">
                            Suscripciones <span class="badge text-bg-primary ms-1">0</span>
                        </button>
                        <button type="button" class="btn btn-outline-secondary bg-white text-dark fw-semibold px-3 py-2">
                            Notificaciones <span class="badge text-bg-secondary ms-1">0</span>
                        </button>
                    </div>
                </div>

                <!-- Tabla de clientes -->
                <div class="card shadow-sm border-0">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-primary bg-opacity-25">
                                    <tr>
                                        <th scope="col" class="py-3 px-3">Nombre</th>
                                        <th scope="col" class="py-3 px-3">Apellido</th>
                                        <th scope="col" class="py-3 px-3">Correo</th>
                                        <th scope="col" class="py-3 px-3">ContraseÃ±a</th>
                                        <th scope="col" class="py-3 px-3">Fecha de nacimiento</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($clientes)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                No hay clientes registrados.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($clientes as $cliente): ?>
                                            <tr>
                                                <td class="px-3"><?php echo htmlspecialchars($cliente['nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td class="px-3"><?php echo htmlspecialchars($cliente['apellido'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td class="px-3"><?php echo htmlspecialchars($cliente['correo'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td class="px-3 text-muted">&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;</td>
                                                <td class="px-3">
                                                    <?php
                                                    if (!empty($cliente['fecha_nacimiento'])) {
                                                        $fecha = DateTime::createFromFormat('Y-m-d', $cliente['fecha_nacimiento']);
                                                        echo htmlspecialchars($fecha ? $fecha->format('d/m/Y') : $cliente['fecha_nacimiento'], ENT_QUOTES, 'UTF-8');
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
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

    <!-- Modal Nuevo Cliente -->
    <div class="modal fade" id="modalNuevoCliente" tabindex="-1" aria-labelledby="tituloModalNuevoCliente" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="clientes.php">
                    <input type="hidden" name="accion" value="crear">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tituloModalNuevoCliente">Registrar nuevo cliente</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="apellido" class="form-label">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" required>
                        </div>
                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo</label>
                            <input type="email" class="form-control" id="correo" name="correo" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">ContraseÃ±a</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar cliente</button>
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