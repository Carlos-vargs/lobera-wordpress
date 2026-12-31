# Lobera · tema inmobiliario para WordPress

Tema clásico de WordPress, hecho a medida y sin plugins, para una inmobiliaria de demostración.
Replica el diseño [Real Estate Landing Page – Nestora](https://dribbble.com/shots/26722099-Real-Estate-Landing-Page-Nestora)
de **Nure Alam** y añade vistas de detalle, contenido editable, formularios, seguridad y SEO.

**Demo en línea:** https://lobera-demo.infy.click

![Portada de Lobera](docs/screenshots/home.jpg)

## Características

- **Portada completa:** hero, nosotros, propiedades, servicios, testimonios, preguntas y llamada final.
- **Menú fijo de vidrio:** se adapta a fondos claros y oscuros, con un resaltado que se desliza entre opciones.
- **Carrusel de testimonios** automático, con pausa al pasar el cursor.
- **Responsive** para escritorio, tablet y móvil.
- **Todo editable** desde el panel: textos, fotos, botones, menús y redes sociales.
- **Vistas de detalle** de propiedades y servicios con formulario de consulta.
- **Páginas legales** de Términos y Privacidad.
- **Sin plugins:** tipos de contenido, formularios, seguridad y SEO van en el tema.

## Capturas

### Escritorio

| Menú sobre fondo claro | Testimonios |
|---|---|
| ![Menú fijo sobre fondo claro](docs/screenshots/nav-light.jpg) | ![Carrusel de testimonios](docs/screenshots/testimonials.jpg) |

| Detalle de propiedad | Servicios |
|---|---|
| ![Detalle de una propiedad](docs/screenshots/property.jpg) | ![Listado de servicios](docs/screenshots/services.jpg) |

| Política de privacidad | Personalizador |
|---|---|
| ![Página de privacidad](docs/screenshots/privacy.jpg) | ![Panel Lobera en el personalizador](docs/screenshots/customizer.jpg) |

### Móvil

| Portada | Menú | Propiedad |
|---|---|---|
| ![Portada en móvil](docs/screenshots/mobile-home.jpg) | ![Menú en móvil](docs/screenshots/mobile-menu.jpg) | ![Propiedad en móvil](docs/screenshots/mobile-property.jpg) |

<details>
<summary>Portada completa</summary>

![Portada completa](docs/screenshots/home-full.jpg)

</details>

## Instalación

Requiere WordPress reciente y PHP 8.0 o superior.

1. Genera el paquete:
   ```bash
   python3 -c "import shutil; shutil.make_archive('dist/lobera', 'zip', 'theme', 'lobera')"
   ```
2. En el panel: Apariencia → Temas → Añadir → Subir tema, y elige `dist/lobera.zip`.
3. Activa **Lobera**. El contenido de ejemplo, los menús y las páginas legales se crean solos.

Para actualizar, sube el nuevo zip y elige *Reemplazar el instalado con el subido*.

## Entorno local

Con Docker. Crea un archivo `.env` (no se versiona):

```dotenv
DB_PASSWORD=
WP_ADMIN_USER=
WP_ADMIN_PASSWORD=
```

Levanta los servicios:

```bash
docker compose up -d
```

En una base nueva, instala WordPress y activa el tema:

```bash
set -a && . ./.env && set +a && docker compose run --rm cli wp core install --url=http://localhost:8088 --title=Lobera --admin_user="$WP_ADMIN_USER" --admin_password="$WP_ADMIN_PASSWORD" --admin_email=admin@example.test --skip-email
```

```bash
docker compose run --rm cli wp rewrite structure '/%postname%/'
```

```bash
docker compose run --rm cli wp theme activate lobera
```

Sitio en http://localhost:8088 y panel en http://localhost:8088/wp-admin.
La carpeta `theme/lobera` está montada en el contenedor, así que los cambios se ven al recargar.

## Editar contenido

| Qué | Dónde |
|---|---|
| Propiedades, servicios, testimonios y preguntas | Sus menús en el panel |
| Textos, fotos, botones, presupuestos y redes | Apariencia → Personalizar → Lobera |
| Menú superior y enlaces del pie | Apariencia → Menús |
| Logo, nombre e icono del sitio | Personalizar → Identidad del sitio |
| Términos y privacidad | Páginas |
| Suscripciones y consultas | Menú Suscriptores |

Una red social sin enlace no se muestra.

## Estructura

```text
theme/lobera/
├── front-page.php      Portada
├── single.php          Detalle de propiedad y servicio
├── index.php           Listados, páginas y 404
├── header.php, footer.php
├── parts/              Fragmentos reutilizables
├── inc/
│   ├── content.php     Tipos de contenido y personalizador
│   ├── leads.php       Formularios
│   ├── seed.php        Contenido inicial y actualizaciones
│   ├── legal.php       Términos y privacidad
│   ├── security.php    Endurecimiento de WordPress
│   ├── seo.php         Metadatos y datos estructurados
│   └── brand.php       Iconos y login
└── assets/             CSS, JavaScript e imágenes
tools/                  Recorte de imágenes, marca y capturas
```

## Seguridad y SEO

- Cabeceras de seguridad, XML-RPC, contraseñas de aplicación y editor de archivos desactivados.
- Sin enumeración de usuarios y con bloqueo temporal tras varios intentos de acceso fallidos.
- Formularios con trampa antispam y límite de envíos.
- Títulos, meta descripciones, Open Graph, Twitter Cards, datos estructurados y `/wp-sitemap.xml`.

Si instalas un plugin de SEO, quita `inc/seo.php` para no duplicar etiquetas.

## Herramientas

- `tools/crop.py`: recorta las fotos desde una captura del diseño (`design/full.jpg`, no incluida).
- `tools/brand.py`: genera el icono del lobo y la imagen para compartir.
- `tools/screenshots.mjs`: rehace las capturas de este README con Playwright:
  ```bash
  node --env-file=.env tools/screenshots.mjs
  ```

## Créditos y licencia

El diseño y las fotografías son de **Nure Alam** y se usan solo como práctica: no los copies ni los
uses comercialmente. Las propiedades, precios y testimonios son ficticios.
