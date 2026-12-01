
<?php
require_once __DIR__ . '/../conexion_bd.php';

$mensaje = '';
$tipoMensaje = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'crear_factura') {
    $numeroFactura = trim($_POST['numero_factura'] ?? '');
    $fecha = trim($_POST['fecha'] ?? '');
    $clienteNombre = trim($_POST['cliente'] ?? '');
    $cif = trim($_POST['cif'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $concepto = trim($_POST['concepto'] ?? '');
    $importeNeto = filter_var($_POST['importe_neto'] ?? '', FILTER_VALIDATE_FLOAT);
    $ivaPorcentaje = filter_var($_POST['iva_porcentaje'] ?? '21', FILTER_VALIDATE_FLOAT);
    $irpfPorcentaje = filter_var($_POST['irpf_porcentaje'] ?? '0', FILTER_VALIDATE_FLOAT);

    $datosIncompletos = ($numeroFactura === '') || ($fecha === '') || ($clienteNombre === '') || ($concepto === '');
    $importeNoValido = ($importeNeto === false) || ($importeNeto < 0);

    if ($datosIncompletos || $importeNoValido) {
        $mensaje = 'Completa número de factura, fecha, cliente, concepto y un importe neto válido.';
        $tipoMensaje = 'danger';
    } else {
        $ivaPct = ($ivaPorcentaje !== false && $ivaPorcentaje >= 0) ? $ivaPorcentaje : 21.0;
        $irpfPct = ($irpfPorcentaje !== false && $irpfPorcentaje >= 0) ? $irpfPorcentaje : 0.0;

        $ivaImporte = round($importeNeto * ($ivaPct / 100), 2);
        $irpfImporte = round($importeNeto * ($irpfPct / 100), 2);
        $totalImporte = round($importeNeto + $ivaImporte - $irpfImporte, 2);

        $stmt = $conexion->prepare(
            "INSERT INTO facturas (
                numero_factura, fecha, cliente_nombre, cif, direccion, concepto,
                importe_neto, iva_porcentaje, iva_importe, irpf_porcentaje, irpf_importe, total_importe
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            $stmt->bind_param(
                "ssssssdddddd",
                $numeroFactura,
                $fecha,
                $clienteNombre,
                $cif,
                $direccion,
                $concepto,
                $importeNeto,
                $ivaPct,
                $ivaImporte,
                $irpfPct,
                $irpfImporte,
                $totalImporte
            );

            if ($stmt->execute()) {
                header("Location: facturacion.php?creada=1");
                exit;
            } else {
                $mensaje = ($conexion->errno === 1062)
                    ? 'Ese número de factura ya existe.'
                    : 'Error al guardar la factura: ' . $stmt->error;
                $tipoMensaje = 'danger';
            }
            $stmt->close();
        } else {
            $mensaje = 'Error al preparar la consulta: ' . $conexion->error;
            $tipoMensaje = 'danger';
        }
    }
}

if (isset($_GET['creada']) && $_GET['creada'] === '1') {
    $mensaje = 'Factura creada correctamente.';
    $tipoMensaje = 'success';
}

$facturas = [];
$sql = "SELECT id, numero_factura, fecha, cliente_nombre, cif, direccion, concepto, importe_neto, iva_importe, irpf_importe, total_importe FROM facturas ORDER BY id DESC";
$resultado = $conexion->query($sql);

$totalFacturas = 0;
$sumaNeto = 0.0;
$sumaIva = 0.0;
$sumaIrpf = 0.0;
$sumaTotal = 0.0;
$facturaMaxima = 0.0;
$clientesUnicos = [];

if ($resultado) {
    while ($fila = $resultado->fetch_assoc()) {
        $facturas[] = $fila;
        $totalFacturas++;
        $sumaNeto += (float)$fila['importe_neto'];
        $sumaIva += (float)$fila['iva_importe'];
        $sumaIrpf += (float)$fila['irpf_importe'];
        $totalFila = (float)$fila['total_importe'];
        $sumaTotal += $totalFila;
        if ($totalFila > $facturaMaxima) {
            $facturaMaxima = $totalFila;
        }
        $clienteKey = strtolower(trim($fila['cliente_nombre']));
        if ($clienteKey !== '') {
            $clientesUnicos[$clienteKey] = true;
        }
    }
    $resultado->free();
} else {
    $mensaje = 'Error al consultar facturas: ' . $conexion->error;
    $tipoMensaje = 'danger';
}

$ticketMedio = ($totalFacturas > 0) ? ($sumaTotal / $totalFacturas) : 0.0;
$totalClientesFacturados = count($clientesUnicos);
?>
<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Facturación - Panel de administración</title>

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

                    <a href="productos.php" class="menu-enlace">
                        <span>&#9699;</span> Productos
                    </a>

                    <a href="facturacion.php" class="menu-enlace activo">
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

                <!-- Barra de acciones -->
                <div class="card shadow-sm border mb-4">
                    <div class="card-body d-flex flex-wrap align-items-center gap-2">
                        <button type="button" class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalCrearFactura">
                            &#9998; Crear Factura
                        </button>
                        <button type="button" class="btn btn-primary fw-semibold" onclick="alert('Módulo de recibos en preparación.')">
                            &#9998; Crear recibo
                        </button>
                        <button type="button" class="btn btn-primary fw-semibold" data-bs-toggle="collapse" data-bs-target="#panelContabilidad" aria-expanded="false" aria-controls="panelContabilidad">
                            &#128196; Contabilidad
                        </button>
                        <button type="button" class="btn btn-primary fw-semibold" data-bs-toggle="collapse" data-bs-target="#panelEstadisticas" aria-expanded="false" aria-controls="panelEstadisticas">
                            &#128203; Estadisticas
                        </button>
                    </div>
                </div>

                <!-- Panel desplegable: Contabilidad -->
                <div class="collapse mb-4" id="panelContabilidad">
                    <div class="card shadow-sm border">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h3 class="h6 fw-bold mb-0">Resumen contable (facturación acumulada)</h3>
                            <button type="button" class="btn-close" data-bs-toggle="collapse" data-bs-target="#panelContabilidad" aria-label="Cerrar"></button>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12 col-sm-6 col-xl-3">
                                    <div class="border rounded p-3 bg-light">
                                        <div class="text-muted small">Base imponible (Neto)</div>
                                        <div class="fs-5 fw-bold mt-1"><?php echo number_format($sumaNeto, 2, ',', '.'); ?> &euro;</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-xl-3">
                                    <div class="border rounded p-3 bg-light">
                                        <div class="text-muted small">IVA repercutido</div>
                                        <div class="fs-5 fw-bold text-primary mt-1">+ <?php echo number_format($sumaIva, 2, ',', '.'); ?> &euro;</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-xl-3">
                                    <div class="border rounded p-3 bg-light">
                                        <div class="text-muted small">IRPF retenido</div>
                                        <div class="fs-5 fw-bold text-danger mt-1">- <?php echo number_format($sumaIrpf, 2, ',', '.'); ?> &euro;</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-xl-3">
                                    <div class="border rounded p-3 bg-primary bg-opacity-10 border-primary">
                                        <div class="text-primary small fw-semibold">Total facturado</div>
                                        <div class="fs-5 fw-bold text-primary mt-1"><?php echo number_format($sumaTotal, 2, ',', '.'); ?> &euro;</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panel desplegable: Estadísticas -->
                <div class="collapse mb-4" id="panelEstadisticas">
                    <div class="card shadow-sm border">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h3 class="h6 fw-bold mb-0">Estadísticas de facturación</h3>
                            <button type="button" class="btn-close" data-bs-toggle="collapse" data-bs-target="#panelEstadisticas" aria-label="Cerrar"></button>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-12 col-sm-6 col-xl-3">
                                    <div class="border rounded p-3 bg-light">
                                        <div class="text-muted small">Facturas emitidas</div>
                                        <div class="fs-5 fw-bold mt-1"><?php echo $totalFacturas; ?></div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-xl-3">
                                    <div class="border rounded p-3 bg-light">
                                        <div class="text-muted small">Ticket medio</div>
                                        <div class="fs-5 fw-bold mt-1"><?php echo number_format($ticketMedio, 2, ',', '.'); ?> &euro;</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-xl-3">
                                    <div class="border rounded p-3 bg-light">
                                        <div class="text-muted small">Factura de mayor importe</div>
                                        <div class="fs-5 fw-bold mt-1"><?php echo number_format($facturaMaxima, 2, ',', '.'); ?> &euro;</div>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6 col-xl-3">
                                    <div class="border rounded p-3 bg-light">
                                        <div class="text-muted small">Clientes facturados</div>
                                        <div class="fs-5 fw-bold mt-1"><?php echo $totalClientesFacturados; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Listado de facturas -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 fw-bold mb-0">Facturas emitidas</h2>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-primary bg-opacity-25">
                                    <tr>
                                        <th scope="col" class="py-3 px-3">Factura N#</th>
                                        <th scope="col" class="py-3 px-3">Fecha</th>
                                        <th scope="col" class="py-3 px-3">Cliente</th>
                                        <th scope="col" class="py-3 px-3">Concepto</th>
                                        <th scope="col" class="py-3 px-3">Total importe</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($facturas)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                No hay facturas registradas.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($facturas as $factura): ?>
                                            <tr>
                                                <td class="px-3 fw-semibold"><?php echo htmlspecialchars($factura['numero_factura'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td class="px-3">
                                                    <?php
                                                    $f = DateTime::createFromFormat('Y-m-d', $factura['fecha']);
                                                    echo htmlspecialchars($f ? $f->format('d/m/Y') : $factura['fecha'], ENT_QUOTES, 'UTF-8');
                                                    ?>
                                                </td>
                                                <td class="px-3"><?php echo htmlspecialchars($factura['cliente_nombre'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td class="px-3"><?php echo htmlspecialchars($factura['concepto'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td class="px-3 fw-semibold"><?php echo number_format((float)$factura['total_importe'], 2, ',', '.'); ?> &euro;</td>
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

    <!-- MODAL CREAR FACTURA -->
    <div class="modal fade" id="modalCrearFactura" tabindex="-1" aria-labelledby="tituloModalCrearFactura" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <form method="POST" action="facturacion.php" id="formFactura">
                    <input type="hidden" name="accion" value="crear_factura">

                    <div class="modal-header">
                        <h5 class="modal-title text-lowercase" id="tituloModalCrearFactura">crear factura</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>

                    <div class="modal-body">
                        <div class="border rounded p-3 p-md-4 bg-white">
                            <div class="mb-3">
                                <span class="fs-2 lh-1 d-inline-block" aria-hidden="true">&#127978;</span>
                            </div>

                            <div class="row g-3 align-items-center mb-3">
                                <div class="col-sm-6">
                                    <label for="numero_factura" class="form-label fw-bold text-uppercase mb-1">FACTURA N#</label>
                                    <input type="text" class="form-control" id="numero_factura" name="numero_factura" placeholder="Ej. FAC-001" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="fecha_factura" class="form-label fw-bold mb-1">Fecha</label>
                                    <input type="date" class="form-control" id="fecha_factura" name="fecha" required>
                                </div>
                            </div>

                            <div class="mb-2 row align-items-center">
                                <label for="cliente_factura" class="col-sm-3 col-form-label fw-bold">CLIENTE:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="cliente_factura" name="cliente" required>
                                </div>
                            </div>

                            <div class="mb-2 row align-items-center">
                                <label for="cif_factura" class="col-sm-3 col-form-label fw-bold">CIF:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="cif_factura" name="cif">
                                </div>
                            </div>

                            <div class="mb-4 row align-items-center">
                                <label for="direccion_factura" class="col-sm-3 col-form-label fw-bold">DIRECCION:</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="direccion_factura" name="direccion">
                                </div>
                            </div>

                            <div class="table-responsive mb-3">
                                <table class="table table-bordered align-middle mb-0">
                                    <thead class="table-primary bg-opacity-25">
                                        <tr>
                                            <th scope="col" class="py-2 px-3">Concepto</th>
                                            <th scope="col" class="py-2 px-3" style="width: 190px;">Importe</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="px-3">
                                                <input type="text" class="form-control" name="concepto" placeholder="Concepto de la factura" required>
                                            </td>
                                            <td class="px-3">
                                                <input type="number" step="0.01" min="0" class="form-control" id="importe_neto" name="importe_neto" value="0.00" required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-end fw-semibold px-3">IMPORTE NETO:</td>
                                            <td class="px-3 fw-semibold" id="vista_neto">0,00 €</td>
                                        </tr>
                                        <tr>
                                            <td class="text-end fw-semibold px-3">
                                                IVA (%):
                                                <input type="number" step="0.01" min="0" class="form-control form-control-sm d-inline-block ms-2" style="width: 85px;" id="iva_porcentaje" name="iva_porcentaje" value="21">
                                            </td>
                                            <td class="px-3" id="vista_iva">0,00 €</td>
                                        </tr>
                                        <tr>
                                            <td class="text-end fw-semibold px-3">
                                                IRPF (%):
                                                <input type="number" step="0.01" min="0" class="form-control form-control-sm d-inline-block ms-2" style="width: 85px;" id="irpf_porcentaje" name="irpf_porcentaje" value="0">
                                            </td>
                                            <td class="px-3" id="vista_irpf">0,00 €</td>
                                        </tr>
                                        <tr>
                                            <td class="text-end fw-bold px-3">TOTAL IMPORTE:</td>
                                            <td class="px-3 fw-bold" id="vista_total">0,00 €</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Crear</button>
                        <button type="button" class="btn btn-danger" onclick="window.print()" title="Imprimir">
                            &#128424;
                        </button>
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

    <script>
        (function () {
            const netoInput = document.getElementById('importe_neto');
            const ivaInput = document.getElementById('iva_porcentaje');
            const irpfInput = document.getElementById('irpf_porcentaje');

            const vistaNeto = document.getElementById('vista_neto');
            const vistaIva = document.getElementById('vista_iva');
            const vistaIrpf = document.getElementById('vista_irpf');
            const vistaTotal = document.getElementById('vista_total');

            function formatoEur(valor) {
                return valor.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
            }

            function recalcular() {
                const neto = parseFloat(netoInput.value) || 0;
                const ivaPct = parseFloat(ivaInput.value) || 0;
                const irpfPct = parseFloat(irpfInput.value) || 0;

                const iva = neto * (ivaPct / 100);
                const irpf = neto * (irpfPct / 100);
                const total = neto + iva - irpf;

                vistaNeto.textContent = formatoEur(neto);
                vistaIva.textContent = formatoEur(iva);
                vistaIrpf.textContent = formatoEur(irpf);
                vistaTotal.textContent = formatoEur(total);
            }

            [netoInput, ivaInput, irpfInput].forEach((el) => {
                el.addEventListener('input', recalcular);
            });

            recalcular();
        })();
    </script>

</body>

</html>