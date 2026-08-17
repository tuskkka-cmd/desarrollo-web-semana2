<!DOCTYPE html>
<html lang="es">
<head>
    <title>Galería de Fotos</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
        <div class="container-fluid"> 
            <a class="navbar-brand" href="index.php"><i class="fa fa-heart text-danger"></i></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="collapsibleNavbar">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="empresa.php">Nuestra Historia</a></li>
                    <li class="nav-item"><a class="nav-link active" href="productos.php">Galería de Fotos</a></li>
                    <li class="nav-item"><a class="nav-link" href="servicios.php">Metas Juntos</a></li>
                </ul>
            </div>
            <button type="button" class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#myModal">Mensajito</button>               
        </div>
    </nav>       

    <div class="container bg-warning p-4 my-4 rounded">
        <h2 class="text-center mb-4">Galería de Momentos 📸</h2>

        <!-- Carrusel de fotos -->
        <div id="demo" class="carousel slide mb-4" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner rounded">
                <div class="carousel-item active">
                    <img src="img/foto1.jpg" alt="Momento 1" class="d-block w-100">
                </div>
                <div class="carousel-item">
                    <img src="img/foto2.jpg" alt="Momento 2" class="d-block w-100">
                </div>
                <div class="carousel-item">
                    <img src="img/foto3.jpg" alt="Momento 3" class="d-block w-100">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <!-- Tarjetas -->
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card mb-3 text-center">
                    <img class="card-img-top" src="img/foto4.jpg" alt="Recuerdo Especial">
                    <div class="card-body">
                        <h4 class="card-title">Nuestro Retrato</h4>
                        <p class="card-text">Una de mis fotos favoritas juntos.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->   
    <div class="container-fluid bg-dark text-white p-3 text-center">
        <strong>Creado con ❤️ para mi princesa. @ 2026</strong>
    </div>

    <!-- Modal -->     
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Un recordatorio rápido</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Es mi sueño hecho realidad. 🥰</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>