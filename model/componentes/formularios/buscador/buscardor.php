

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

    <body style="background-color: gainsboro;">
        <header>
           <nav class="navbar navbar-expand navbar-light bg-danger">
            <div class="nav navbar-nav">
                <a class="nav-item nav-link active" href="#" aria-current="page"
                    >Home <span class="visually-hidden">(current)</span></a
                >
                <a class="nav-item nav-link" href="#">Buscar</a>
            </div>
           </nav>
           





        </header>
        <main>

    <h1 style="text-align: center;margin-top: 50px;">Buscar Usuario</h1>
             <div
                class="container"
                style="margin-top: 100px;margin-left: 500px;"
             > 
               <div
                class="card border-primary"
                style="width: 500px;text-align: center;background-color: tomato;border-radius: 20px;"
               >
                <img class="card-img-top" src="1.png" alt="Title" style="width: 20%;">
                <div class="card-body">
                    <h4 class="card-title">Buscar</h4>
                   <?php
include 'conec.php';


$registros = mysqli_query($conexion, "SELECT nombre , genero FROM registros WHERE mail='$_REQUEST[mail]'") or die ("problemas en el select: " . mysqli_error($conexion));
if($reg = mysqli_fetch_array($registros)){

    echo "<h2>" . "Nombre: " . $reg['nombre'] . "</h2>" . "<br>";
    echo "<h2>" ."Genero: " . $reg['genero'] . "</h2>" . "<br>";
    
}else{
   echo '<script>
    alert("No se encontro el usuario");
    window.location.href="index2.php";
 </script>';

}
mysqli_close($conexion);
?>
<a href="index.html">
<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-arrow-left-square-fill" viewBox="0 0 16 16">
  <path d="M16 14a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2zm-4.5-6.5H5.707l2.147-2.146a.5.5 0 1 0-.708-.708l-3 3a.5.5 0 0 0 0 .708l3 3a.5.5 0 0 0 .708-.708L5.707 8.5H11.5a.5.5 0 0 0 0-1"/>
</svg>
</a>

                </div>
               </div>
               






             </div>
             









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















