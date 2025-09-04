<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/login.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
</head>

<body>
    <div class="containers">
        <!-- <section class="izquierda">

            <h1 class="title1"> ¡Estamos aqui para ti!</h1>

            <div class="imagenFondo">
                <img src="../assets/img/women.jpg" alt="Grupo de mujeres" class="imagenMujeres" action="../controller/AuthController.php?action=login">
            </div>

            <h2 class="title2"> ¡Bienvenida!</h2>
        </section> -->

        <section class="derecha">


            <form id="loginForm" class="p-4 border rounded shadow-sm bg-light" method="POST" action="../controller/AuthController.php?action=login">
                <h2 class="text-center mb-4 title_inicio">Iniciar Sesión</h2>

                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico *</label>
                    <input type="email" id="email" class="form-control" placeholder="Correo electrónico" name="correo" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña *</label>
                    <input type="password" id="password" class="form-control" placeholder="Contraseña" name="contrasena" required>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn_login">Entrar</button>
                </div>

                <div class="text-center">
                    <span>¿No tienes cuenta? <a href="registro.php" class="link-primary">Regístrate</a></span>
                </div>
            </form>
        </section>
    </div>
</body>

</html>