

<!doctype html>
<html lang="es" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Plantillas de Login</title>

    <!-- Bootstrap 5.3.8 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"
    >

    <!-- Estilos personalizados -->
    <style>
        body {
            background-color: #f4f6fb;
            font-family: Arial, sans-serif;
            color: #202b45;
        }

        .cabecera {
            padding: 65px 20px 35px;
            text-align: center;
        }

        .cabecera h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #172554;
        }

        .cabecera p {
            color: #64748b;
            font-size: 1.1rem;
            margin-top: 15px;
        }

        .tarjeta {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            background: white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.07);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .tarjeta:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.13);
        }

        .tarjeta img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            object-position: center;
        }

        .tarjeta .card-body {
            padding: 25px;
            text-align: center;
        }

        .tarjeta h5 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .tarjeta p {
            color: #64748b;
            font-size: 0.95rem;
        }

        .btn-plantilla {
            background-color: #3156d3;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 11px 24px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .btn-plantilla:hover {
            background-color: #1e3a8a;
            color: white;
        }

        footer {
            text-align: center;
            padding: 35px 15px;
            margin-top: 50px;
            color: #64748b;
        }

        @media (max-width: 576px) {
            .cabecera {
                padding-top: 40px;
            }

            .cabecera h1 {
                font-size: 2rem;
            }

            .tarjeta img {
                height: 220px;
            }
        }
    </style>
</head>

<body>

    <!-- Cabecera -->
    <header class="cabecera">
        <div class="container">
            <h1>Plantillas de Login</h1>
            <p>Elige el diseño que más te guste para tu página de inicio de sesión.</p>
        </div>
    </header>

    <!-- Contenido principal -->
    <main class="container pb-5">

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

            <!-- Tarjeta 1 -->
            <div class="col">
                <div class="card tarjeta h-100">

                    <img src="img/login1.jpeg"
                         class="card-img-top"
                         alt="Diseño de formulario de contacto">

                    <div class="card-body">
                        <h5 class="card-title">Diseño Social</h5>

                        <p class="card-text">
                            Plantilla de inicio de sesión con un diseño sencillo y moderno.
                        </p>

                        <a href="descargar.php?archivo=pagina1"
                           class="btn-plantilla">
                            Descargar plantilla
                        </a>
                    </div>

                </div>
            </div>

            <!-- Tarjeta 2 -->
            <div class="col">
                <div class="card tarjeta h-100">

                    <img src="img/login2.jpeg"
                         class="card-img-top"
                         alt="Diseño de formulario con imagen">

                    <div class="card-body">
                        <h5 class="card-title">Diseño Profesional</h5>

                        <p class="card-text">
                            Una plantilla visual con imagen y formulario integrado.
                        </p>

                        <a href="descargar.php?archivo=pagina2"
                           class="btn-plantilla">
                            Descargar plantilla
                        </a>
                    </div>

                </div>
            </div>

            <!-- Tarjeta 3 -->
            <div class="col">
                <div class="card tarjeta h-100">

                    <img src="img/login3.jpeg"
                         class="card-img-top"
                         alt="Diseño oscuro de formulario de acceso">

                    <div class="card-body">
                        <h5 class="card-title">Diseño Oscuro</h5>

                        <p class="card-text">
                            Plantilla de estilo oscuro con un aspecto elegante.
                        </p>

                        <a href="descargar.php?archivo=pagina3"
                           class="btn-plantilla">
                            Descargar plantilla
                        </a>
                    </div>

                </div>
            </div>

        </div>

    </main>

    <!-- Pie de página -->
    <footer>
        <p class="mb-0">Galería de plantillas de inicio de sesión</p>
    </footer>

    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous">
    </script>

</body>
</html>
