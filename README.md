# ayel.cl

Sitio de Ayel Centro Terapéutico (Valle de Elqui). HTML estático con un formulario en PHP.

## Estructura
- `index.html`: página única (lavado de sangre, Reiki y gemoterapia, nosotros, contacto)
- `css/styles.css`: estilos
- `img/`, `video/`: imágenes, logo (SVG) y video del lavado de sangre
- `contacto.php`: envía el formulario a ayelcentro@gmail.com
- `.cpanel.yml`: copia el sitio a la carpeta de publicación al hacer Deploy en cPanel

## Publicar
1. Hacer push a `main` en GitHub.
2. En cPanel > Git Version Control > ayel > Pull or Deploy: "Update from Remote" y luego "Deploy HEAD Commit".

Hoy se publica en el subdominio de prueba `nuevo.ayel.cl`. Para pasar a producción, cambiar `DEPLOYPATH` en `.cpanel.yml` a `$HOME/public_html/` (respaldando antes el WordPress antiguo).
