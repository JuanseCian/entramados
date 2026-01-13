<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso no autorizado</title>
    <link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet"  href="http://prodenya.test/css/style-login.css">
    <link rel="stylesheet" href="https://unpkg.com/bs-brain@2.0.4/components/logins/login-5/assets/css/login-5.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .background-image {
            background-image: url('./assets/img/fondo-03.png');
            background-repeat: no-repeat; /* Evita la repetición de la imagen */
    background-size: cover; /* Asegura que la imagen cubra todo el contenedor */
    background-position: center; /* Centra la imagen en el contenedor */
        }
        body {
            background-image: url('assets/img/fondo-body.png');
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
        .card {
            max-width: 1200px; 
            margin: auto;
        }
        .card-body {
            padding: 60px; 
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 15px 0;
            text-align: center;
            position: relative;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <main>
        <section class="p-3 p-md-4 p-xl-5">
            <div class="container">
                <div class="card border-light-subtle shadow-sm" id="login">
                    <div class="row g-0">
                        
                        <div class="col-12 col-md-6 background-image">
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <div class="col-10 col-xl-8 py-3">
                                    <img class="img-fluid rounded mb-4 logo-adjustment" loading="lazy" src="./assets/img/prodenia horizontal_Mesa de trabajo 1_Mesa de trabajo 1.png" width="500" height="105" alt="Logo Prodenya">
                                    <hr class="border-primary-subtle mb-4">
                                    <h2 class="h2 mb-4" style="color:white;">Protección y promoción de los derechos de niños, niñas y adolescentes.</h2>
                                    <p class="lead m-0"style="color:white;">San Nicolás De Los Arroyos</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md-6">
                            <div class="card-body p-3 p-md-4 p-xl-5">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-5">
                                            <h3 class="text-primary">Acceso no autorizado</h3>
                                        </div>
                                    </div>
                                </div>
                               
                                <div class="alert alert-danger" role="alert">
                                    <h4 class="alert-heading">Acceso no autorizado</h4>
                                    <p>No tienes permisos para acceder a esta página.</p>
                                    <hr>
                                    <p class="mb-0">Por favor, contacta al administrador del sistema si crees que deberías tener acceso.</p>
                                </div>
                              
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <div class="d-grid mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg">Cerrar sesión</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    
    <footer class="bg-dark text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 text-center text-md-start">
                    <a href="https://www.sannicolasciudad.gob.ar/" target="_blank">
                        <img src="./assets/img/escudo-6bf53e62ccbff61affd77071b53a840f39442aaa4d88138b7128bc4cb3d29389.png" alt="Logo Footer" width="150" class="footer-logo">
                    </a>
                </div>
                <div class="col-md-9 text-center text-md-end">
                    <p>
                        <i class="fas fa-map-marker-alt"></i> Alte. Brown & José Luis Lazarte<br>
                        San Nicolás de Los Arroyos, Provincia de Buenos Aires<br>
                        <a href="mailto:prodenya.sn@gmail.com" class="text-white text-decoration-none">
                            <i class="fas fa-envelope"></i> prodenya.sn@gmail.com
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>