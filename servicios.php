<!DOCTYPE html>
<html lang="es">
<head>
    <title>Metas Juntos</title>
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
                    <li class="nav-item"><a class="nav-link" href="productos.php">Galería de Fotos</a></li>
                    <li class="nav-item"><a class="nav-link active" href="servicios.php">Metas Juntos</a></li>
                </ul>
            </div>
            <button type="button" class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#myModal">Mensajito</button>               
        </div>
    </nav>       

    <div class="container bg-warning p-4 my-4 rounded">
        <h2 class="text-center mb-4">Nuestras Metas a Futuro 🎯</h2>
        
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-3 text-center">
                    <div class="card-body">
                        <h4 class="card-title">✈️ Viajes</h4>
                        <p class="card-text">Conocer nuevos lugares y sumar más recuerdos juntos.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-3 text-center">
                    <div class="card-body">
                        <h4 class="card-title">🎓 Proyectos</h4>
                        <p class="card-text">Apoyarnos en nuestros estudios y crecimiento personal.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card mb-3 text-center">
                    <div class="card-body">
                        <h4 class="card-title">🍕 Momentos</h4>
                        <p class="card-text">Crear muchos mas recuerdos y COMER MUCHO JAJA.</p>
                    </div>
                </div>
            </div>
        </div>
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
                    <p>Eres mi sueño hecho realidad. 🥰</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>