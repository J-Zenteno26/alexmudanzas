# Alex Mudanzas y Fletes V1 — opciones dinámicas y reseñas

**Cambios puntuales sobre el ZIP corregido:** se conservan el hero, las 5 imágenes, CSS base, navegación y mensaje WhatsApp. Los selectores de servicio y ayudantes ahora son tarjetas seleccionables y accesibles. La sección Opiniones incorpora estrellas, formulario y moderación en `/admin/`, con el mismo estilo azul/amarillo. No se instaló ninguna dependencia.

## Cotización

Configura `whatsapp_number` en `config/app.php` (formato 569XXXXXXXX). Este formulario no guarda datos; abre WhatsApp con el mensaje preparado, el cliente debe presionar Enviar.

## Reseñas (habilitación opcional)

Para habilitar el formulario y moderación, se requiere PostgreSQL y la extensión `pdo_pgsql` de PHP. Sin conexión configurada la página muestra la sección visual, pero **no permite enviar opiniones**. No hay credenciales predefinidas.

1. Ejecutar manualmente `database/reviews.sql` en una base PostgreSQL de tu propiedad (no ejecutar sobre producción sin revisar).
2. Configurar variables de entorno de servidor: `ALEX_DB_HOST`, `ALEX_DB_PORT` (por defecto 5432), `ALEX_DB_NAME`, `ALEX_DB_USER`, `ALEX_DB_PASS`. La conexión se realiza con `sslmode=require`.
3. Crear hash seguro en consola: `php -r "echo password_hash('TU_CONTRASEÑA_LARGA', PASSWORD_DEFAULT), PHP_EOL;"`. Configurar `ALEX_ADMIN_PASSWORD_HASH` con el hash resultante (no con la contraseña en claro).
4. Abrir `/admin/` para aprobar o rechazar reseñas. Solo las aprobadas aparecen públicamente.

**Seguridad:** CSRF, validación y límites de longitud en servidor, consultas preparadas, escape HTML, trampa honeypot y demora de 120s entre envíos por sesión; protección básica de intentos de login. Estas protecciones no sustituyen un CAPTCHA anti-bots profesional, un rate limiter por IP ni un aviso de privacidad integral antes de producción. Es necesario revisar el almacenamiento de comentarios, el tratamiento de datos y la configuración de Hostinger antes de habilitarlo al público.

**Protección de archivos:** `.htaccess` bloquea el acceso HTTP a `config/`, `includes/`, `database/` en Apache (Hostinger); si usas nginx, configúralo explícitamente. El servidor PHP integrado no interpreta `.htaccess` y solo debe usarse para pruebas locales, no para Internet.

**Pruebas:** `php -l` en archivos PHP, verificación de archivos originales y apertura del ZIP; no se ejecutaron pruebas web end-to-end ni pruebas con PostgreSQL real.

## Ajuste de formulario V1.3
- Tres grupos: Tus datos, Detalles del transporte, Información adicional.
- Radio cards compactas, iconos al lado de los títulos y selección accesible.
- Eliminado aviso técnico de configuración en la interfaz pública. Si no está configurado el número, el botón permanece deshabilitado.
- Sin cambios en el formulario de opiniones, PHP de administración, JavaScript ni recursos gráficos.
