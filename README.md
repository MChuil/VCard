# VCard QR

Mini aplicación en **CodeIgniter 4** que genera un **código QR con una tarjeta de contacto (vCard 3.0)**. Al escanear el QR con la cámara del móvil, el teléfono ofrece guardar los datos directamente como un nuevo contacto.

**🔗 Demo en vivo: [vcard.miguelchuil.com](https://vcard.miguelchuil.com)**

![Una persona escanea con su móvil el QR de contacto que le muestra otra](public/assets/images/hero.jpg)

## ¿Cómo funciona?

1. En la página principal (`/`) se rellena un formulario con los datos de contacto.
2. Al pulsar **Generar QR**, el formulario se envía por `POST` a `/qr`.
3. `QrController` construye el texto vCard con los campos que no estén vacíos.
4. La librería [chillerlan/php-qrcode](https://github.com/chillerlan/php-qrcode) convierte ese texto en una imagen PNG (data URI).
5. La vista envía el formulario con `fetch`, muestra el QR en el panel lateral sin recargar la página y permite descargarlo como imagen.

### Campos del formulario

| Campo del formulario | Propiedad vCard | Notas |
|---|---|---|
| Nombre / Apellidos | `N`, `FN` | `FN` se compone como «Designación Nombre Apellidos» |
| Designación | `N` (prefijo) | ej. Ing., Lic., Dr. |
| Cargo | `TITLE` | Puesto en la empresa |
| Empresa | `ORG` | Si no hay nombre, se usa como `FN` |
| Móvil | `TEL;TYPE=CELL,VOICE` | |
| Oficina | `TEL;TYPE=WORK,VOICE` | |
| Correo electrónico | `EMAIL;TYPE=INTERNET` | |
| Sitio web | `URL` | |
| Dirección | `ADR;TYPE=WORK` | Se guarda en el componente «calle» |

Todos los campos son opcionales: solo se incluyen en la vCard los que tienen valor. Los textos se escapan según el RFC 2426 (`\`, `,`, `;` y saltos de línea), para que comas o puntos y comas en el nombre de la empresa o la dirección no rompan la tarjeta.

## Estructura relevante

```
app/
├── Config/Routes.php          # GET / → Home::index, POST /qr → QrController::index
├── Controllers/
│   ├── Home.php               # Muestra el formulario
│   └── QrController.php       # Genera la vCard y el QR
└── Views/
    └── home.php               # Formulario + vista previa del QR (Tailwind vía CDN)
```

## Requisitos

- PHP 8.2 o superior con las extensiones `intl`, `mbstring` y `gd`
- [Composer](https://getcomposer.org/)
- No necesita base de datos

## Instalación

```bash
composer install
```

El archivo `.env` ya define `CI_ENVIRONMENT = development`. La URL base está configurada en `app/Config/App.php` como `http://localhost:8080/`.

## Ejecución

**Con el servidor de desarrollo de CodeIgniter** (coincide con la `baseURL` por defecto):

```bash
php spark serve
```

Y abrir <http://localhost:8080>.

**Con MAMP:** apuntar el servidor al directorio `public/` del proyecto (o abrir `http://localhost:8888/vcard/public/`) y ajustar `app.baseURL` en `.env` o `$baseURL` en `app/Config/App.php` a esa misma URL; de lo contrario, el formulario y los assets apuntarán a `localhost:8080`.

## Dependencias principales

- [codeigniter4/framework](https://codeigniter.com) v4.7
- [chillerlan/php-qrcode](https://github.com/chillerlan/php-qrcode) v4
- Frontend por CDN: [Tailwind CSS](https://tailwindcss.com) y la fuente Inter (Google Fonts)

## Próximas mejoras

- Validación de los datos en el servidor y protección CSRF.
- Descarga de la vCard como archivo `.vcf`.

## Licencia

MIT. Ver [LICENSE](LICENSE).
