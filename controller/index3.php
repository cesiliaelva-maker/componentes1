

<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Panel de administración</title>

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
        <?php include 'nav/header.php' ?>
    </header>

    <main class="container-fluid dashboard">

        <div class="row g-4">

            <!-- MENÚ LATERAL -->
           

            
            <!-- MENÚ LATERAL -->
<aside class="col-12 col-lg-2">

    <div class="menu-lateral">

        <h6 class="menu-titulo">MENÚ PRINCIPAL</h6>

        <a href="#" class="menu-enlace activo">
            <span>⌂</span> Inicio
        </a>

        <a href="clientes.php" class="menu-enlace">
            <span>♙</span> Clientes
        </a>

        <a href="productos.php" class="menu-enlace">
            <span>▣</span> Productos
        </a>

        <a href="facturacion.php" class="menu-enlace">
            <span>▤</span> Ventas
        </a>

    </div>

</aside>


            <!-- PANEL DE ESTADÍSTICAS -->
            <section class="col-12 col-lg-4">

                <div class="panel">

                    <div class="panel-cabecera">
                        <h5>Resumen general</h5>
                        <p>Información de tu tienda</p>
                    </div>

                    <!-- NOTIFICACIONES -->
                    <div class="bloque-estadisticas">

                        <h6>♙ Notificaciones</h6>

                        <div class="row g-3">

                            <div class="col-6">
                                <div class="estadistica">
                                    <p>Nuevos mensajes</p>
                                    <h3>0</h3>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="estadistica">
                                    <p>Nuevos productos</p>
                                    <h3>0</h3>
                                </div>
                            </div>

                        </div>

                    </div>


                    <!-- CLIENTES -->
                    <div class="bloque-estadisticas">

                        <h6>♙ Clientes y boletín</h6>

                        <div class="tabla-estadisticas">

                            <div>
                                <span>Nuevos clientes</span>
                                <strong>0</strong>
                            </div>

                            <div>
                                <span>Nuevos suscriptores</span>
                                <strong>0</strong>
                            </div>

                            <div>
                                <span>Total</span>
                                <strong>0</strong>
                            </div>

                        </div>

                    </div>


                    <!-- VISITAS -->
                    <div class="bloque-estadisticas">

                        <h6>◉ Visitas</h6>

                        <div class="tabla-estadisticas">

                            <div>
                                <span>Visitas</span>
                                <strong>0</strong>
                            </div>

                        </div>

                    </div>

                </div>

            </section>


            <!-- PANEL PRINCIPAL -->
            <section class="col-12 col-lg-6">

                <!-- ALERTA -->
                <div class="alert alert-info alert-dismissible fade show alerta-panel"
                     role="alert">

                    <strong>Bienvenido al panel.</strong>
                    Aquí puedes consultar y gestionar tu tienda.

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Cerrar">
                    </button>

                </div>


                <!-- DESPLEGABLES -->
                <div class="panel contenido-panel">

                    <h5 class="titulo-panel">Gestión de la tienda</h5>

                    <div class="accordion" id="acordeonTienda">

                        <!-- FACTURACIÓN -->
                        <div class="accordion-item">

                            <h2 class="accordion-header">

                                <button class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#facturacion">

                                    Facturación

                                </button>

                            </h2>

                            <div id="facturacion"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#acordeonTienda">

                                <div class="accordion-body">

                                    <p>Gestiona las facturas de tu tienda.</p>

                                    <button class="btn btn-primary"
                                            type="button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalFactura">

                                        Crear factura

                                    </button>

                                </div>

                            </div>

                        </div>


                        <!-- PRODUCTOS -->
                        <div class="accordion-item">

                            <h2 class="accordion-header">

                                <button class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#productos">

                                    Productos

                                </button>

                            </h2>

                            <div id="productos"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#acordeonTienda">

                                <div class="accordion-body">

                                    <p>Consulta y administra los productos.</p>

                                    <a href="#" class="btn btn-primary">
                                        Ver productos
                                    </a>

                                </div>

                            </div>

                        </div>


                        <!-- OTROS -->
                        <div class="accordion-item">

                            <h2 class="accordion-header">

                                <button class="accordion-button collapsed"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#otros">

                                    Otras opciones

                                </button>

                            </h2>

                            <div id="otros"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#acordeonTienda">

                                <div class="accordion-body">

                                    Más opciones de administración.

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- TARJETA INFORMATIVA -->
                <div class="panel tarjeta-informativa">

                    <div class="icono-informativo">
                        ✓
                    </div>

                    <h5>Panel de administración</h5>

                    <p>
                        Desde aquí puedes consultar las estadísticas
                        y acceder a las herramientas de gestión.
                    </p>

                </div>

            </section>

        </div>

    </main>


    <!-- MODAL DE FACTURA -->
    <div class="modal fade"
         id="modalFactura"
         tabindex="-1"
         aria-labelledby="tituloModalFactura"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="tituloModalFactura">
                        Crear factura
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Cerrar">
                    </button>

                </div>

                <div class="modal-body">
                    Aquí podrás añadir el formulario de creación de facturas.
                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cerrar
                    </button>

                    <button type="button" class="btn btn-primary">
                        Guardar
                    </button>

                </div>

            </div>

        </div>

    </div>


    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous">
    </script>

</body>
</html>
