<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Contenido educativo</title>
  <link rel="stylesheet" href="css/indexc.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body>

  <header>
    <h1>Esta es la página de Ambrocio</h1>
    <p>Esta página está dedicada a publicar contenido educativo</p>
  </header>

  <main>
    <!-- Imagen central -->
    <section class="imagen-central">
      <img src="" alt="Imagen educativa central" />
      <p>Imagen ilustrativa relacionada con educación</p>
    </section>
    <div class="container">
<section class="imagen-central">
  <h1>Tabla de usuarios registrados</h1>
      <table class="table table-hover table-danger">
        <tr>
    <th>Nombre</th>
    <th>Email</th>
    <th>Comentario</th>
    <th>Acciones</th>
  </tr>
  <tr>
    <td>Alfredo</td>
    <td>alfredo@gmail.com</td>
    <td>un comentario del usuario</td>
    <td>Editar / Eliminar</td>
  </tr>
   <tr>
    <td>Alfredo</td>
    <td>alfredo@gmail.com</td>
    <td>un comentario del usuario</td>
    <td>Editar / Eliminar</td>
  </tr>
   <tr>
    <td>Alfredo</td>
    <td>alfredo@gmail.com</td>
    <td>un comentario del usuario</td>
    <td>Editar / Eliminar</td>
  </tr>

        </td>




      </table>
    </section>
</div>
    <!-- Formulario -->
     <hr>
     <h2><?php echo "Hola en php" ?> Formulario de registro</h2>
    <section>
      <form action="registro.php" method="post">
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required />

        <label for="email">Correo electrónico:</label>
        <input type="email" id="email" name="email" placeholder="tu@email.com" required />

        <label for="edad">edad :</label>
        <input type="text" id="edad" name="edad" placeholder="edad" required />
        


        <label for="comentario">Comentario o pregunta:</label>
        <textarea id="comentario" name="comentario" rows="4" placeholder="Escribe aquí tu consulta..." required></textarea>

        <button type="submit">Enviar</button>
      </form>
    </section>
  </main>

  <footer>
    &copy; 2025 Ambrocio - Página educativa. Todos los derechos reservados.
  </footer>

</body>
</html>
