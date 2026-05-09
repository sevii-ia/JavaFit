# JavaFit - Plataforma de Entrenamiento Personalizado

## Descripcion

JavaFit es una aplicacion web de fitness orientada a generar rutinas personalizadas a partir del perfil fisico y los objetivos del usuario. El proyecto esta construido como una aplicacion PHP clasica sobre Apache y MariaDB, con frontend en HTML, CSS, JavaScript vanilla y Bootstrap.

El sistema incluye autenticacion, recuperacion de cuenta, perfil de usuario, generacion y guardado de rutinas, catalogo de ejercicios, chatbot con Groq, suscripciones con Stripe, panel de administracion, modo de mantenimiento, pagina publica de estado y logging centralizado.

## Equipo

- Sebastian - Team Lead
- Israel
- Alejandro
- Hector
- Vsevolod

## Funcionalidades principales

### Autenticacion y usuarios

- Registro con validacion de datos fisicos y verificacion por codigo enviado por email
- Login con sesiones PHP, CSRF y throttling basado en fichero
- Recuperacion y cambio de contrasena
- Edicion de perfil, subida de foto y gestion de datos personales
- Roles `user`, `manager` y `admin`
- Bloqueo de cuentas desde administracion
- Soporte de login con Google cuando el esquema y las credenciales estan disponibles

### Rutinas y ejercicios

- Flujo guiado de generacion de rutina
- Guardado de rutinas en base de datos para usuarios autenticados
- Vista de rutina guardada en `mirutina.php`
- Catalogo de ejercicios por grupo muscular
- Restricciones de acceso segun el plan activo

### Planes y pagos

- Planes `Basico`, `Pro` y `Elite`
- Checkout de Stripe en modo suscripcion
- Sincronizacion por `stripe_success.php` y `stripe_webhook.php`
- Cancelacion de suscripcion desde `planes.php`

### Administracion y operaciones

- `adminpanel.php` para gestion de usuarios, roles y bloqueo
- `adminlogs.php` para inspeccion de logs
- `status.php` como pagina publica de estado del sistema
- `maintenance.php` para modo mantenimiento
- Logging centralizado en `assets/logs/app.log`

### UX e infraestructura

- i18n ES/EN con sistema propio
- Tema oscuro/claro
- Cookie banner
- PWA basica con `sw.js`
- Assets minificados para produccion

## Stack tecnico

| Capa | Tecnologia |
| --- | --- |
| Frontend | HTML5, CSS3, JavaScript vanilla, Bootstrap 5.3 |
| Backend | PHP 8.x |
| Servidor | Apache (XAMPP local / hosting compartido en produccion) |
| Base de datos | MariaDB |
| Dependencias | Composer |
| Email | PHPMailer ^7.0 |
| Pagos | Stripe `stripe/stripe-php ^20.0` |
| IA | Groq API - `llama-3.3-70b-versatile` |
| Entorno | `vlucas/phpdotenv ^5.6` |

## Estructura del proyecto

```text
JavaFit/
|-- index.php
|-- login.php
|-- registrar.php
|-- forgotpassword.php
|-- changepassword.php
|-- perfil.php
|-- rutina.php
|-- mirutina.php
|-- ejercicios.php
|-- cuerpo.php
|-- planes.php
|-- status.php
|-- maintenance.php
|-- adminpanel.php
|-- adminlogs.php
|-- bloqueado.php
|-- 404.php
|-- header.php
|-- footer.php
|-- avisolegal.php
|-- politicacookies.php
|-- politicaprivacidad.php
|-- terminoscondiciones.php
|-- condicionescontratacion.php
|-- sw.js
|-- composer.json
|-- .htaccess
|-- assets/
|   |-- config/
|   |   |-- maintenance.json
|   |   `-- status_cache.json
|   |-- css/
|   |-- js/
|   |-- min/
|   |   |-- css/
|   |   `-- js/
|   |-- php/
|   |   |-- bootstrap.php
|   |   |-- connection.php
|   |   |-- *_init.php
|   |   |-- enviarcorreos.php
|   |   |-- chatbot.php
|   |   |-- suscribirse.php
|   |   |-- cancelar_plan.php
|   |   |-- stripe_success.php
|   |   |-- stripe_webhook.php
|   |   |-- google_auth.php
|   |   |-- google_start.php
|   |   `-- google_callback.php
|   |-- lang/
|   |-- logs/
|   |   |-- app.log
|   |   `-- login_attempts.json
|   |-- uploads/
|   |-- img/
|   |-- docs/
|   `-- javafit.sql
`-- tools/
    `-- minify_assets.php
```

## Arquitectura

El proyecto usa un patron simple de separacion entre vistas root y logica PHP:

- cada pagina root (`login.php`, `perfil.php`, `status.php`, etc.) incluye su `assets/php/*_init.php`
- `assets/php/bootstrap.php` concentra logging, utilidades comunes y mantenimiento
- `assets/php/connection.php` inicializa sesion, CSRF, entorno, conexion MySQL y estado del usuario
- los endpoints POST viven en `assets/php/`

Esto permite mantener el HTML de las paginas limpio y dejar la logica de negocio en ficheros reutilizables.

## Base de datos

Las tablas principales del flujo funcional son:

- `usuarios`
- `planes`
- `suscripciones`
- `rutinas`
- `rutina_objetivos`
- `rutina_dias`
- `rutina_grupos_musculares`

Ademas, el esquema incluye tablas auxiliares como `tipos_cuerpo`, `objetivos`, `dias` y `grupos_musculares`.

## Configuracion de entorno

El proyecto ya no depende de `assets/.env`.

Orden de carga:

1. `assets/.env.public`
2. `assets/.env.local` cuando el entorno se detecta como local

Notas:

- produccion usa `assets/.env.public`
- local puede sobrescribir DB, SMTP, Stripe, Groq y otras claves con `assets/.env.local`
- la deteccion local se basa en `localhost`, `127.0.0.1`, `::1` y rangos privados

## Instalacion local

Requisitos:

- PHP 8.x
- Apache
- MariaDB
- Composer

Pasos:

```bash
git clone <repo>
cd JavaFit
composer install
```

Importa la base de datos desde:

```text
assets/javafit.sql
```

Configura:

- `assets/.env.public`
- `assets/.env.local`

Abre el proyecto en:

```text
http://localhost/JavaFit/
```

Nota: en este entorno concreto el proyecto tambien puede estar montado como:

```text
http://localhost/,/JavaFit/
```

## Operacion

### Logging

El backend registra errores y eventos en:

```text
assets/logs/app.log
```

Cada entrada incluye timestamp, nivel, metodo HTTP, URI, IP y contexto adicional.

### Status

`status.php` muestra una vista publica del estado del sistema y combina:

- disponibilidad del sitio
- conexion a base de datos
- transporte SMTP configurado
- estado de Groq
- estado de Stripe
- eventos recientes del log

El resultado directo se cachea en:

```text
assets/config/status_cache.json
```

### Maintenance mode

El estado de mantenimiento se guarda en:

```text
assets/config/maintenance.json
```

Cuando el mantenimiento esta activo:

- usuarios normales son redirigidos a `maintenance.php`
- `login.php` y `status.php` siguen accesibles
- administradores autenticados hacen bypass automaticamente

### Email

Todos los correos salen a traves de `sendMail()` en `assets/php/enviarcorreos.php`.

El codigo actual usa un unico transporte SMTP o `mail()` segun configuracion; no hay un fallback SMTP secundario implementado en este momento.

### Stripe

Flujo actual:

1. `planes.php` muestra planes y formulario
2. `assets/php/suscribirse.php` crea la sesion Checkout
3. `assets/php/stripe_success.php` valida la sesion devuelta por Stripe
4. `assets/php/stripe_webhook.php` sincroniza eventos de suscripcion
5. `assets/php/cancelar_plan.php` cancela la suscripcion activa

## Optimizacion para produccion

Para optimizar autoload:

```bash
composer run prod-autoload
```

Para regenerar assets minificados:

```bash
php tools/minify_assets.php
```

En produccion, `.htaccess` sirve automaticamente versiones minificadas de `assets/min/` cuando existen.

## Estado documental

Este README refleja el estado real del proyecto tras la revision tecnica del 2026-05-09, incluyendo:

- `status.php`
- `maintenance.php`
- `adminlogs.php`
- `assets/config/*`
- login con Google condicionado por esquema y credenciales
- sincronizacion Stripe por success handler y webhook
- correccion de rutas y flujos backend verificados por HTTP
