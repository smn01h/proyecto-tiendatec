<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tienda Tec - Catálogo</title>
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body>
        <header>
            <h1>Bienvenido a Tienda Tec</h1>
            <nav class="barra-navegacion">
                <a href="index.php">Inicio</a>
                <a href="productos.php">Catálogo</a>
                <a href="contacto.php">Contacto</a>
            </nav>
        </header>

        <main>
            <h2>Catálogo de productos</h2>
            <p class="texto-secundario">Explora los equipos y accesorios disponibles en Tienda Tec.</p>

            <div class="catalogo-grid">
                <article class="tarjeta-producto">
                    <div class="tarjeta-producto__media">Imagen del producto</div>
                    <h3 class="tarjeta-producto__titulo">Mouse Inalámbrico</h3>
                    <p class="tarjeta-producto__precio">$299.00</p>
                    <span class="tarjeta-producto__etiqueta">Periféricos · Disponible</span>
                    <a class="tarjeta-producto__enlace" href="producto_detalle.php?id=mouse-inalambrico">Ver más</a>
                </article>

                <article class="tarjeta-producto">
                    <div class="tarjeta-producto__media">Imagen del producto</div>
                    <h3 class="tarjeta-producto__titulo">Teclado Mecánico Compacto</h3>
                    <p class="tarjeta-producto__precio">$899.00</p>
                    <span class="tarjeta-producto__etiqueta">Periféricos · Disponible</span>
                    <a class="tarjeta-producto__enlace" href="producto_detalle.php?id=teclado-mecanico">Ver más</a>
                </article>

                <article class="tarjeta-producto">
                    <div class="tarjeta-producto__media">Imagen del producto</div>
                    <h3 class="tarjeta-producto__titulo">Audífonos Over-Ear</h3>
                    <p class="tarjeta-producto__precio">$1,150.00</p>
                    <span class="tarjeta-producto__etiqueta">Audio · Disponible</span>
                    <a class="tarjeta-producto__enlace" href="producto_detalle.php?id=audifonos-over-ear">Ver más</a>
                </article>
            </div>
        </main>

        <footer>
            <p class="sin-margen">&copy; 2026 Tienda Tec. Todos los derechos reservados.</p>
        </footer>
    </body>
</html>