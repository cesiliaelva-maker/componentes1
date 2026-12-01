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

    <body style="background-color: rgb(207, 207, 207);">
        <header>
           <nav class="navbar navbar-expand navbar-light bg-primary">
            <div class="nav navbar-nav">
                <a class="nav-item nav-link active" href="#" aria-current="page" data-bs-toggle="modal"
                data-bs-target="#modalId"
                    ><svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
  <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
</svg> <span class="visually-hidden">(current)</span>inicio</a
                >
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
                    class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-sm"
                    role="document"
                >
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalTitleId">
                                Ingresar
                            </h5>
                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                            ></button>
                        </div>
                        <div class="modal-body" >
                          <form name="login">
                           <div class="mb-3">
                            <label for="" class="form-label">USUARIO:</label>
                            <input
                                type="text"
                                class="form-control"
                                name="usuario"
                                value=""
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            
                           </div>
                            <div class="mb-3">
                                <label for="" class="form-label">CLAVE</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    name="password"
                                    value=""
                                    id=""
                                    aria-describedby="helpId"
                                    placeholder=""
                                />
                                
                            </div>
                           <p> Usuario=profe clave=123 </p>
                            <a href="" onclick="clave2()">Para cambiar clave y usuario haga click aqui</a>
                            <script>
                                function clave2(){
                                    alert("Debe de cambiar de plan");
                                }
                            </script>
      

                        </div>
                        <div class="modal-footer">
                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal"
                            >
                                Close
                            </button>
                            <button type="button" class="btn btn-primary" onclick="clave()">entrar</button>
                            </form>
                        </div>
                    </div>
                </div>
               </div>

               <script>
                  function clave(){
                  var usuario=document.login.usuario.value;
                  var password=document.login.password.value;
                  if(usuario=="profe" && password=="123"){
                     window.location.href="panel.html";
                  }else{
                       alert("🚀Clave o usuario incorrecto\n 🚀Intente de nuevo");
                  }
                  }
               </script>





               
               <!-- Optional: Place to the bottom of scripts -->
               <script>
                const myModal = new bootstrap.Modal(
                    document.getElementById("modalId"),
                    options,
                );
               </script>
              

           





















                <a class="nav-item nav-link" href="#">Home</a>
            </div>
           </nav>
           
        </header>
        <main>
         <div
            class="container"
            style="margin-top: 80px;"

         >
            
         <img src="img/1.png" alt="" style="width: 120px;display: flex;justify-content: center;align-items: center;">
         <h1 style="text-align: center;font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;">Examen Digital</h1>

         <br><br>

          <form action="coneccion.php" method="post">
             <div
                class="row justify-content-center align-items-center g-2"
             >
                <div class="col"><div class="mb-3">
                    <label for="" class="form-label"><b>Estudiante</b></label>
                    <input
                        type="text"
                        class="form-control"
                        name="estudiantes"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                </div>
                <div class="col">
                 <div class="mb-3">
                    <label for="" class="form-label"><b>Identificacion</b></label>
                    <input
                        type="text"
                        class="form-control"
                        name="identificacion"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                 </div>
                 


                </div>
                
             </div>
             
            
          <?php
                  $conexion=mysqli_connect("localhost","root","","examen") or die("problema de conexion");
                  $registros=mysqli_query($conexion,"SELECT respuesta1,respuesta2,respuesta3,respuesta4,respuesta5 FROM preguntas") or die("problema en el select" . mysqli_error($conexion));
                 while($reg=mysqli_fetch_array($registros)){ 
                ?>



           <div class="mb-3">
            <label for="" class="form-label"> <p class="card-text">Respuesta 1: <br><?php echo $reg['respuesta1'];?></p></label>
            <textarea class="form-control" name="respuesta1" id="" rows="3" style="font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;"></textarea>
           </div>
           


           <div class="mb-3">
            <label for="" class="form-label"> <p class="card-text">Respuesta 1: <br><?php echo $reg['respuesta2'];?></p></label>
            <textarea class="form-control" name="respuesta2" id="" rows="3"></textarea>
           </div>
           


            <div class="mb-3">
                <label for="" class="form-label"> <p class="card-text">Respuesta 1: <br><?php echo $reg['respuesta3'];?></p></label>
                <textarea class="form-control" name="respuesta3" id="" rows="3"></textarea>
            </div>
            


            <div class="mb-3">
                <label for="" class="form-label"> <p class="card-text">Respuesta 1: <br><?php echo $reg['respuesta4'];?></p></label>
                <textarea class="form-control" name="respuesta4" id="" rows="3"></textarea>
            </div>
            

            
            <div class="mb-3">
                <label for="" class="form-label"> <p class="card-text">Respuesta 1: <br><?php echo $reg['respuesta5'];?></p></label>
                <textarea class="form-control" name="respuesta5" id="" rows="3"></textarea>
            </div>
            
<?php
                 }
        mysqli_close($conexion);

?>


           <!---pendiente de verificar si se envia sino cambiar el onclick a un form-->
           <button type="submit" class="btn btn-primary" onclick="mensaje()">Enviar</button>

           <button type="reset" class="btn btn-danger" style="float: right;" >Borrar</button>
          
        </form>


         </div>
         


    <script>
        function mensaje(){
       if(confirm("Esta seguro que quiere enviar el examen")){
        aler("confirmado");
       }else{
        alert("cancelado");
       }
    }
    </script>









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
