# ayel.cl

Sitio de Ayel Centro Terapéutico (Valle de Elqui). HTML estático. El formulario de reservas arma un mensaje y abre WhatsApp (no usa PHP ni correo).

## Estructura
- `index.html`: página única (lavado de sangre, Reiki y gemoterapia, nosotros, contacto)
- `css/styles.css`: estilos
- `img/`, `video/`: imágenes, logo (SVG) y video del lavado de sangre
- `.cpanel.yml`: copia el sitio a la carpeta de publicación al hacer Deploy en cPanel

## Publicar
1. Hacer push a `main` en GitHub.
2. En cPanel > Git Version Control > ayel > Pull or Deploy: "Update from Remote" y luego "Deploy HEAD Commit".

