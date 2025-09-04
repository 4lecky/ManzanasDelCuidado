<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/registro.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>

<body>

    <!-- <div class="container_registers">
        <section class="izquierda">
            <h1 class="title1"> ¡Sera un gusto tenerne con nosotras!</h1>

            <div class="imagenFondo">
                <img src="../assets/img/women.jpg" alt="Grupo de mujeres" class="imagenMujeres">
            </div>

            <h2 class="title2"> ¡Bienvenida!</h2>


        </section> -->


        <section class="derecha">
            <form id="registerForm" class="p-4 border rounded shadow-sm bg-light" method="POST" action="../controller/AuthController.php?action=registrar">
                <h2 class=" title_regi text-center mb-4">Registro Cuidadora</h2>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre" required>
                    </div>
                    <div class="col-md-6">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" id="apellido" name="apellido" class="form-control" placeholder="Apellido" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono" class="form-control" placeholder="Ej: 3001234567" maxlength="15">
                    </div>

                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input type="email" id="correo" name="email" class="form-control" placeholder="ejemplo@correo.com" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="tipo_documento" class="form-label">Tipo de Documento</label>
                        <select id="tipo_documento" name="tipo_documento" class="form-select" required>
                            <option value="">Seleccione...</option>
                            <option value="CC">Cédula de Ciudadanía</option>
                            <option value="TI">Tarjeta de Identidad</option>
                            <option value="CE">Cédula de Extranjería</option>
                            <option value="NIT">NIT</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="documento" class="form-label">Número de Documento</label>
                        <input type="number" id="documento" name="documento" class="form-control" placeholder="Ej: 1234567890" required>
                    </div>
                </div>
                <div class="row mb-3">

                    <div class="col-md-20">
                        <label for="documento" class="form-label">Contraseña</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>

                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn_registro" name="btn_registrar">Registrarse</button>
                </div>

                <div class="text-center mt-3">
                    <span>¿Ya tienes cuenta? <a href="login.php" class="link-primary">Inicia sesión</a></span>
                </div>
            </form>
        </section>
    </div>

</body>

</html>