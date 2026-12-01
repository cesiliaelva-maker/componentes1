<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <nav
                class="navbar navbar-expand-sm navbar-light bg-primary"
            >
                <div class="container">
                    <a class="navbar-brand" href="#">Navbar</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="panel.html" aria-current="page"
                                    >Home
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            
                            <li class="nav-item dropdown">
                                <a
                                    class="nav-link dropdown-toggle"
                                    href="#"
                                    id="dropdownId"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false"
                                    >Examen</a
                                >
                                <div
                                    class="dropdown-menu"
                                    aria-labelledby="dropdownId"
                                >
                                    <a class="dropdown-item" href="crear.html"
                                        >Crear examen</a
                                    >
                                   
                                </div>
                            </li>
                        </ul>
                        <form class="d-flex my-2 my-lg-0">
                            <input
                                class="form-control me-sm-2"
                                type="text"
                                placeholder="Search"
                            />
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Search
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            






        </header>
        <main>

  <!-- ========== Start Corregir examen ========== -->

  <!-- Modal trigger button -->


  
 
  
  <!-- Modal Body -->
  <!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->
  <div
    class="modal fade"
    id="modalId"
    tabindex="-1"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
    
    role="dialog"
    aria-labelledby="modalTitleId"
    aria-hidden="true"
  >
    <div
        class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl"
        role="document"
    >
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitleId">
                    Modal title
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>
            <div class="modal-body">










```php
<?php

$conexion = mysqli_connect("localhost", "root", "", "examen")
    or die("Problema de conexion");


// =====================================================
// GUARDAR LA NOTA
// =====================================================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $identificacion = $_POST['identificacion'];
    $nota1 = $_POST['nota1'];

    // Comprobar qué datos recibe PHP
    echo "<p style='color:blue;'>";
    echo "ID RECIBIDO: " . $identificacion . "<br>";
    echo "NOTA RECIBIDA: " . $nota1;
    echo "</p>";

    // Guardar en la tabla notas
    $sql = "INSERT INTO notas (identificacion, nota1)
            VALUES ('$identificacion', '$nota1')";

    if (mysqli_query($conexion, $sql)) {

        echo "<p style='color:green; font-weight:bold;'>";
        echo "La nota se guardó correctamente.";
        echo "</p>";

    } else {

        echo "<p style='color:red;'>";
        echo "Error al guardar: " . mysqli_error($conexion);
        echo "</p>";
    }
}


// =====================================================
// BUSCAR ESTUDIANTES Y SUS NOTAS
// =====================================================

$registros = mysqli_query($conexion, "

    SELECT 
        respuesta.estudiantes,
        respuesta.identificacion,
        notas.nota1

    FROM respuesta

    LEFT JOIN notas
        ON respuesta.identificacion = notas.identificacion

") or die("Problema en el SELECT: " . mysqli_error($conexion));


// =====================================================
// MOSTRAR ESTUDIANTES
// =====================================================

while ($reg = mysqli_fetch_array($registros)) {

?>

    <div style="margin-bottom:20px;">

        <p class="card-text">
            <strong>Nombre del estudiante:</strong>
            <?php echo $reg['estudiantes']; ?>
        </p>

        <p class="card-text">
            <strong>Identificación:</strong>
            <?php echo $reg['identificacion']; ?>
        </p>

        <p class="card-text">
            <strong>Nota:</strong>
            <?php echo $reg['nota1']; ?>
        </p>


        <!-- FORMULARIO PARA PONER LA NOTA -->

        <form action="" method="post">

            <!-- Identificación del estudiante -->
            <input
                type="hidden"
                name="identificacion"
                value="<?php echo $reg['identificacion']; ?>"
            >

            <!-- Nota -->
            <input
                type="number"
                name="nota1"
                min="0"
                max="10"
                style="width:100px"
                required
            >

            <button
                type="submit"
                class="btn btn-primary"
            >
                Calificar
            </button>

        </form>

    </div>

    <hr>

<?php

}

mysqli_close($conexion);

?>
```








            </div>
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Close
                </button>
                <button type="button" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
  </div>
  
  <!-- Optional: Place to the bottom of scripts -->
  <script>
    const myModal = new bootstrap.Modal(
        document.getElementById("modalId"),
        options,
    );
  </script>
  




  
  <!-- ========== End Section ========== -->
  













<?php
                  $conexion=mysqli_connect("localhost","root","","examen") or die("problema de conexion");
                  $registros=mysqli_query($conexion,"SELECT estudiantes,identificacion,respuesta1,respuesta2,respuesta3,respuesta4,respuesta5 FROM respuesta") or die("problema en el select" . mysqli_error($conexion));
                 while($reg=mysqli_fetch_array($registros)){ 
                ?>


<div
    class="container"
    style="margin-top:120px"
>
  
<div
    class="card border-primary"
>
     <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-journal-text" viewBox="0 0 16 16">
  <path d="M5 10.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5m0-2a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5"/>
  <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2"/>
  <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z"/>
</svg>
    <div class="card-body">
        <h4 class="card-title">Entrega</h4>
        <p class="card-text">Nombre del estudiante:<?php echo $reg['estudiantes'];?> </p>
        <p class="card-text">Identificacion:<?php echo $reg['identificacion'];?></p>
             <p class="card-text">Respuesta 1: <br><?php echo $reg['respuesta1'];?></p>
             <hr><br>
             <p class="card-text">Respuesta 2: <br><?php echo $reg['respuesta2'];?></p>
             <hr><br>
             <p class="card-text">Respuesta 3: <br><?php echo $reg['respuesta3'];?></p>
             <hr><br>
             <p class="card-text">Respuesta 4: <br><?php echo $reg['respuesta4'];?></p>
             <hr><br>
             <p class="card-text">Respuesta 5: <br><?php echo $reg['respuesta5'];?></p>
             <hr><br>
<button
    type="button"
    class="btn btn-primary btn-lg"
    data-bs-toggle="modal"
    data-bs-target="#modalId"
  >
    Calificar
  </button>


    </div>
</div>



</div>



<?php
  }
                 
  mysqli_close($conexion);

      ?>


        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
