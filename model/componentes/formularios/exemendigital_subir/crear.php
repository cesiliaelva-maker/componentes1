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

    <body style="background-color: rgb(224, 218, 218);">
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
                                    <a class="dropdown-item" href="entrega.html"
                                        >Evaluacion de examenes</a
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



        <div
            class="container"

            style="margin-top: 150px;"
        >
            
 <form action="preguntas.php" method="post">


      <div class="mb-3">
            <label for="" class="form-label">Pregunta 1</label>
            <textarea class="form-control" name="respuesta1" id="" rows="3" style="font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;"></textarea>
           </div>
           


           <div class="mb-3">
            <label for="" class="form-label">Pregunta 1</label>
            <textarea class="form-control" name="respuesta2" id="" rows="3"></textarea>
           </div>
           


            <div class="mb-3">
                <label for="" class="form-label">Pregunta 2</label>
                <textarea class="form-control" name="respuesta3" id="" rows="3"></textarea>
            </div>
            


            <div class="mb-3">
                <label for="" class="form-label">Pregunta 3</label>
                <textarea class="form-control" name="respuesta4" id="" rows="3"></textarea>
            </div>
            

            
            <div class="mb-3">
                <label for="" class="form-label">Pregunta 4</label>
                <textarea class="form-control" name="respuesta5" id="" rows="3"></textarea>
            </div>
            
           <!---pendiente de verificar si se envia sino cambiar el onclick a un form-->
           <button type="submit" class="btn btn-primary" >Enviar</button>

           <button type="reset" class="btn btn-danger" style="float: right;" >Borrar</button>
          
        </form>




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
