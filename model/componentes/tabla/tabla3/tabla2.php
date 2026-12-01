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
           <nav class="navbar navbar-expand navbar-light bg-danger">
            <div class="nav navbar-nav">
                <a class="nav-item nav-link active" href="#" aria-current="page"
                    ><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-hammer" viewBox="0 0 16 16">
  <path d="M9.972 2.508a.5.5 0 0 0-.16-.556l-.178-.129a5 5 0 0 0-2.076-.783C6.215.862 4.504 1.229 2.84 3.133H1.786a.5.5 0 0 0-.354.147L.146 4.567a.5.5 0 0 0 0 .706l2.571 2.579a.5.5 0 0 0 .708 0l1.286-1.29a.5.5 0 0 0 .146-.353V5.57l8.387 8.873A.5.5 0 0 0 14 14.5l1.5-1.5a.5.5 0 0 0 .017-.689l-9.129-8.63c.747-.456 1.772-.839 3.112-.839a.5.5 0 0 0 .472-.334"/>
</svg> <span class="visually-hidden">(current)</span></a
                >
                <a class="nav-item nav-link" href="tabla.html"> home </a>
               





                
            
            
            
            
            



            </div>
  
  
        </nav>
           






        </header>
        <main>
          <div
            class="container"
            style="margin-top:150px"  >
            
          


           <div
            class="table-responsive"
           >
            <table
                class="table table-bordered border-dark"
            >
                <thead class=" table-danger">
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Apellido</th>
                        <th scope="col">Telefono</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Direccion</th>
                    </tr>
                </thead>
                <tbody>
                 <?php
                  $conexion=mysqli_connect("localhost","root","","tabla3") or die("problema de conexion");
                  $registros=mysqli_query($conexion,"SELECT nombre,apellido,telefono,correo,direccion FROM registros") or die("problema en el select" . mysqli_error($conexion));
                 while($reg=mysqli_fetch_array($registros)){ 
                ?>

                    <tr>   
                           
                        <td ><?php echo $reg['nombre'];?></td>
                        <td><?php echo $reg['apellido'];?></td>
                         <td><?php echo $reg['telefono'];?></td>
                        <td><?php echo $reg['correo'];?></td>
                        <td><?php echo $reg['direccion'];?></td>
<?php
}  
mysqli_close($conexion);

?>







                </tbody>
            </table>
           </div>
           
<?php
$conexion=mysqli_connect("localhost","root","","tabla3") or die("problema de conexion");
$registros=mysqli_query($conexion,"SELECT count(*) as nombre   from registros") or die ("problema en el select" . mysqli_error($conexion));
$reg =mysqli_fetch_array($registros);
echo "TOTAL REGISTROS: " . $reg['nombre'];
?>
















<!-- Modal trigger button -->
<button
    type="button"
    class="btn btn-primary btn-lg"
    data-bs-toggle="modal"
    data-bs-target="#modalId"
    style="float:right"
><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
  <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0"/>
</svg>
    Eliminar Registro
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
        class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-sm"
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

              <form action="eliminar.php" method="post">
            <div class="mb-3">
                <label for="" class="form-label">Ingrese Correo</label>
                <input
                    type="text"
                    class="form-control"
                    name="correo"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />   
            </div>
            
            

            </div>
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Close
                </button>
                <button type="submit" class="btn btn-primary">Eliminar</button>
                </form>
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
