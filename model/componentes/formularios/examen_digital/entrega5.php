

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

    <body >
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
           <?php
          $conexion=mysqli_connect("localhost","root","","examen") or die("problema de conexion");
          $registros=mysqli_query($conexion,"SELECT estudiantes,identificacion,respuesta1,respuesta2,respuesta3,respuesta4,respuesta5 FROM respuesta") or die("problema en el select" . mysqli_error($conexion));
          while($reg=mysqli_fetch_array($registros)){

            ?>
            

            <div
                class="container"
                style="margin-top: 100px;"
            >
               
             <div
                class="card border-dark"
             >
               <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-layout-text-sidebar-reverse" viewBox="0 0 16 16">
  <path d="M12.5 3a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1zm0 3a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1zm.5 3.5a.5.5 0 0 0-.5-.5h-5a.5.5 0 0 0 0 1h5a.5.5 0 0 0 .5-.5m-.5 2.5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1z"/>
  <path d="M16 2a2 2 0 0 0-2-2H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2zM4 1v14H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zm1 0h9a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5z"/>
</svg>
                <div class="card-body">
                    <h4 class="card-title">Examen Enviado</h4>
                    <h5 class="card-text">Nombre del Estudiante: <?php echo $reg ['estudiantes']; ?><br></h5>
                    <hr><br>
                    <h5 class="card-text">Identificacion: <?php echo $reg ['identificacion']; ?><br></h5>
                    <hr><br>
                    <p class="card-text">Respuesta 1: <?php echo $reg ['respuesta1']; ?><br></p>
                    <hr><br>
                    <p class="card-text">Respuesta 2:<?php echo $reg ['respuesta2']; ?> <br></p>
                    <hr><br>
                    <p class="card-text">Respuesta 3:<?php echo $reg ['respuesta3']; ?><br></p>
                    <hr><br>
                    <p class="card-text">Respuesta 4:<?php echo $reg ['respuesta4']; ?><br></p>
                    <hr><br>
                    <p class="card-text">Respuesta 5:<?php echo $reg ['respuesta5']; ?><br></p>
                    <hr><br>

                   <!-- Modal trigger button -->
                   <button
                    type="button"
                    class="btn btn-primary btn-lg"
                    data-bs-toggle="modal"
                    data-bs-target="#modalId"
                   >
                    Launch
                   </button>
                   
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












                            <!--?php
                            $conexion=mysqli_connect("localhost","root","","examen") or die("problema de conexion");

                         
                            
                          if($_SERVER["REQUEST_METHOD"] == "POST"){
                           $identificacion=$_POST['identificacion'];
                           $nota1=$_POST['nota1'];
                         //Comprobar que datos recibe PHP

                         echo "<p style='color: blue;'>";
                         echo "ID RECIBIDO:" . $identificacion . "<BR>";
                         echo "NOTA RECIBIDO:" . $nota1;
                         echo "</p>";

                         $sql="INSERT INTO notas(identificacion,nota1) VALUES('$identificacion,$nota1')";

                         if(mysqli_query($conexion, $sql)){
                            echo "<p>";
                            echo "La nota se guardo correctamente";
                            echo "</p>";
                         }else{
                            echo "<p>";
                            echo "error al guardar" . mysqli_error($conexion) ;
                            echo "</p>";
                         }

                          }

                        -
                           $registros=mysqli_query($conexion,"
                                SELECT
                                   respuesta.estudiantes,
                                   respuesta.identificacion,
                                   notas.nota1
                                FROM respuesta
                                LEFT JOIN notas
                                  ON respuesta.identificacion=notas.identificacion")or die("problema en el select" . mysqli_error($conexion));

                                 
                            while($reg=mysqli_fetch_array($registros)){
                            ?>
                            <div style="margin: bottom 20px;">

                                <p class="card-text">
                                  <strong>Nombre del Estudiante:</strong>
                                  <!--?php echo $reg['estudiantes']; ?>
                                </p>
                           
                                <p class="card-text">
                                  <strong>Identificacion:</strong>
                                  <!--?php echo $reg['identificacion']; ?>
                                </p>

                                <p class="card-text">
                                  <strong>Nota:</strong>
                                  <!--?php echo $reg['nota1']; ?>
                                </p>
                            <
                             <form action="notas.php" method="post">

                            
                                <input
                                    type="hidden"
                                    class="form-control"
                                    name="identificacion"
                                    value="<!--?php echo $reg['identificacion'];?>"
                                />

                                <input
 
                                    type="number"
                                    class="form-control"
                                    name="nota1"
                                    min="0"
                                    max="10"
                                    style="width:100px"
                                    required
                                />

                                <button
                                 type="submit"
                                 class="btn btn-primary"
 
                             >Evaluar</button>
                               
                             
 






                             </form>
</div>

                             <?php
                            }
                            mysqli_close($conexion);

                            ?>









                            
                            <!-- ========== End formulario ========== -->
                            


       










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
