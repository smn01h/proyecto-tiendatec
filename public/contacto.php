<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tienda Tec - Contacto</title>
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body>
        <header>
            <h1>Bienvenido a Tienda Tec</h1>
            <nav>
                <a href="index.php">Inicio</a>
                <a href="productos.php">Catálogo</a>
                <a href="contacto.php">Contacto</a>
            </nav>
        </header>

        <main>
            <section>
                <h2>Contáctanos</h2>
                <p>¿Tienes alguna duda? Envíanos un mensaje y te responderemos pronto.</p>

                <form action="#" method="POST">
                    <label for="nombre">Nombre:</label><br>
                    <input type="text" id="nombre" name="nombre" required><br><br>

                    <label for="correo">Correo electrónico:</label><br>
                    <input type="email" id="correo" name="correo" required><br><br>

                    <label for="mensaje">Mensaje:</label><br>
                    <textarea id="mensaje" name="mensaje" rows="4" required></textarea><br><br>

                    <button type="submit">Enviar</button>
                </form>
            </section>
        </main>

        <footer>
            <p>&copy; 2024 Tienda Tec. Todos los derechos reservados.</p>
        </footer>
    </body>
</html>