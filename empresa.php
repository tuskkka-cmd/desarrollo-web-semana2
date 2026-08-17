<!DOCTYPE html>
<html lang="es">
<head>
    <title>Nuestra Historia</title>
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
                    <li class="nav-item"><a class="nav-link active" href="empresa.php">Nuestra Historia</a></li>
                    <li class="nav-item"><a class="nav-link" href="productos.php">Galería de Fotos</a></li>
                    <li class="nav-item"><a class="nav-link" href="servicios.php">Metas Juntos</a></li>
                </ul>
            </div>
            <button type="button" class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#myModal">Mensajito</button>               
        </div>
    </nav>       

    <!-- Seccion Nuestra Historia -->
    <div class="container bg-warning p-5 my-4 rounded">
        <h2>Cómo empezó todo 📖</h2>
        <p class="lead mt-3">
            Nos conocimos un dia cualquiera en el trabajo, apenas la vi no pude dejar de apreciar lo hermosa que es y no me la pude sacar de mi cabeza :3.
        </p>
        <hr>
        <p>¡Cada día a su lado es una nueva aventura!</p>
        <a href="index.php" class="btn btn-dark mt-2">Volver al Inicio</a>
    </div>

    <!-- Footer -->   
    <div class="container-fluid bg-dark text-white p-3 text-center fixed-bottom">
        <strong>Creado con ❤️ para mi princesa @ 2026</strong>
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