<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>

<style>
    
.arrow {
  background-color: #4CAF50; /* Color de fondo de la sección */
  color: white;
  padding: 20px;
  text-align: center;
  position: relative;
  margin: 50px 0;
  clip-path: polygon(0 0, 100% 0, 100% 80%, 50% 100%, 0 80%);
  /* polygon crea la forma de la flecha */
}

.arrow{
  margin: 0;
}

.arrow-section {
  background-color: #4CAF50; /* Color de fondo de la sección */
  color: white;
  padding: 20px;
  text-align: center;
  position: relative;
  margin: 50px 0;
  clip-path: polygon(0 0, 100% 0, 100% 100%, 30% 100%, 0 50%);
  /* polygon crea la forma de la flecha hacia la derecha */
}

.arrow-section h2 {
  margin: 0;
}


.arrow-derecha {
  background-color: #4CAF50; /* Color de fondo de la sección */
  color: white;
  padding: 20px;
  text-align: center;
  position: relative;
  margin: 50px 0;
  clip-path: polygon(100% 0, 100% 100%, 0 100%, 0 50%, 50% 50%);
  /* polygon crea la forma de la flecha hacia la izquierda */
}

.arrow-derecha h2 {
  margin: 0;
}

.titulos{
    background: linear-gradient(30deg, transparent 0%, #FF5252 0%,#FF5252 90%,transparent 5%);
    position: relative;
    outline: none; /* Elimina el outline del elemento */

}


.flecha-container {
	position: relative;
    display: block;
    width: 600px;
    height: 400px;
}

.text{
 	display: block;
 	border: 1px solid red;
    background-color: red;
    color: white;
 	padding: 2rem;
 	margin-top: 2rem;
 	width: 50%;
}
.flecha {
	width: 0;
    height: 0;
    border-top: 60px solid transparent;
    border-bottom: 60px solid transparent;
    border-left: 60px solid red;
    position: absolute;
    right: 175px;
    top: -15px;
}
    </style>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="#">Navbar</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Link</a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Dropdown
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="#">Action</a>
          <a class="dropdown-item" href="#">Another action</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="#">Something else here</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link disabled" href="#">Disabled</a>
      </li>
    </ul>
    <form class="form-inline my-2 my-lg-0">
      <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
    </form>
  </div>
</nav>
<!-- <div class="flecha-container">
 	<span class="text"> soy una flecha </span>
 	<span class="flecha"> </span>
</div> -->

<div class="col-md-6">
<div class="list-group">
  <span href="#" class="titulos">
      <h6 class="list-group-item-heading">PROSPECTOS</h6>
  </span>
</div>
</div>

<div class="arrow-section">
  <h2>Contenido de la sección</h2>
</div>

<div class="arrow-derecha">
  <h2>Contenido de la sección</h2>
</div>
    <div class="mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#detalleModal">
            CUD
        </button>
    </div>
    <button type="submit" class="btn btn-success">Enviar</button>
</form>
</div>

<!-- Modal Flotante -->
<div class="modal fade" id="detalleModal" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="detalleModalLabel">Detalles Adicionales</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form>
                <div class="mb-3">
                    <label for="detalles" class="form-label">Detalles</label>
                    <input type="text" class="form-control" rows="3" placeholder="Nombre y Apellido">
                    <br>
                    <input type="number" class="form-control" rows="3" placeholder="dni" >
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            
            <input type="submit" class="btn btn-primary" >
        </div>
    </div>
</div>
</div>

<!-- Bootstrap JS y Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

</body>
</html>