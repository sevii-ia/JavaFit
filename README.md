# 💪 JavaFit - Plataforma de Entrenamiento Personalizado

### Proyecto desarrollado por:

* **Sebastián** *(Team Leader)*
* Israel
* Alejandro
* Héctor

---

## 📌 Descripción del Proyecto

**JavaFit** es una plataforma web moderna, funcional e intuitiva, diseñada para generar planes de entrenamiento personalizados en función de los datos físicos y objetivos de cada usuario. Nuestro enfoque está en facilitar el acceso a rutinas efectivas para personas sin experiencia o sin un entrenador personal.

---

## 🎯 Objetivo General

Desarrollar una **página web responsive** que permita al usuario:

1. Ingresar sus datos físicos (edad, peso, altura, experiencia).
2. Seleccionar sus objetivos (pérdida de grasa, ganancia muscular, etc.).
3. Generar un plan de entrenamiento personalizado.
4. Visualizar, editar y actualizar su plan fácilmente.

---

## 👤 Cliente Objetivo

* Personas sin experiencia previa en entrenamiento físico.
* Usuarios intermedios que desean orientación accesible sin contratar entrenadores personales.

---

## 🧩 Funcionalidades Clave

### ✅ Autenticación y usuarios

* Registro con validación de datos físicos (edad, peso, altura, género, experiencia).
* Verificación de cuenta por código numérico de 6 dígitos enviado por email.
* Login / logout seguro con sesiones PHP.
* Recuperación de contraseña vía email (flujo con código de verificación).
* Cambio de contraseña y edición de perfil (foto incluida).
* Roles de usuario: `user`, `manager`, `admin`.
* Bloqueo de cuentas gestionado desde el panel de administración.

### 🏋️ Rutinas y ejercicios

* Flujo guiado paso a paso: tipo de cuerpo → objetivos → días → grupos musculares → plan generado.
* Generación y guardado de rutinas personalizadas en base de datos.
* Visualización de la rutina propia (`Mi Rutina`).
* Catálogo de ejercicios dividido por grupo muscular: abdomen, bíceps, tríceps, pectorales, espalda, hombros, piernas, gemelos.

### 🤖 Chatbot AI

* Asistente de fitness integrado, impulsado por **Groq API** (`llama-3.3-70b-versatile`).
* Responde preguntas sobre entrenamiento, nutrición y uso de la plataforma.

### 💳 Planes y pagos

* Tres niveles de suscripción: **Básico** (€5/mes), **Pro** (€12/mes), **Elite** (€20/mes).
* Pago procesado con **Stripe Checkout** + webhooks para sincronización de estado.
* Restricciones de acceso según plan (número de rutinas, acceso al catálogo de ejercicios).
* Cancelación de suscripción desde el perfil.

### 🛡️ Panel de administración

* Listado y búsqueda de usuarios con filtros.
* Edición de datos de usuario, cambio de rol y bloqueo/desbloqueo de cuentas.

### 🌐 Internacionalización y UX

* Interfaz disponible en **español** e **inglés** (sistema i18n propio en PHP).
* Modo **oscuro / claro** con persistencia en localStorage.
* Banner de cookies con aceptación/rechazo y preferencias.
* Páginas legales: política de privacidad, política de cookies, aviso legal, condiciones de contratación.
* Diseño 100% responsive (Bootstrap 5.3).

### 🔒 Requisitos No Funcionales

* **Seguridad:** contraseñas hasheadas con `password_hash()`, variables sensibles en archivos de entorno, protección contra acceso directo a rutas restringidas.
* **Escalabilidad:** arquitectura modular PHP, base de datos normalizada (8 tablas relacionales).
* **Disponibilidad:** uptime mínimo del 99% (hosting compartido en producción).
* **Compatibilidad:** responsive para móviles, tablets y escritorio.

---

## 🛠️ Herramientas y Tecnologías

| Área                      | Herramientas / Tecnologías                                                  |
| ------------------------- | --------------------------------------------------------------------------- |
| **Frontend**              | HTML5, CSS3, Vanilla JavaScript, Bootstrap 5.3                              |
| **Backend**               | PHP 8.x, Apache (XAMPP local / hosting en producción)                       |
| **Base de Datos**         | MariaDB + phpMyAdmin                                                        |
| **AI / Chatbot**          | Groq API — modelo `llama-3.3-70b-versatile`                                 |
| **Pagos**                 | Stripe (stripe-php ^20), webhooks, modo test                                |
| **Emailing**              | PHPMailer ^7.0 vía Gmail SMTP                                               |
| **Internacionalización**  | Sistema i18n propio en PHP (ES / EN)                                        |
| **Gestión de entorno**    | vlucas/phpdotenv ^5.6 (`assets/.env.public` + `assets/.env.local`)          |
| **Gestor de dependencias**| Composer                                                                    |
| **Temas UI**              | Sistema dark / light mode (CSS custom properties)                           |
| **Diseño UI/UX**          | Figma, Canva, Adobe Color                                                   |
| **Control de versiones**  | Git + GitHub                                                                |

---

## 📁 Estructura del Proyecto

```
JavaFit/
├── index.php                  # Página de inicio
├── login.php / registrar.php  # Autenticación
├── forgotpassword.php         # Recuperación de contraseña
├── rutina.php / mirutina.php  # Generación y vista de rutina
├── ejercicios.php             # Catálogo de ejercicios
├── ej-{grupo}.php             # Ejercicios por grupo muscular (×8)
├── planes.php                 # Planes de suscripción
├── perfil.php                 # Perfil de usuario
├── adminpanel.php             # Panel de administración
├── header.php / footer.php    # Plantillas compartidas
├── assets/
│   ├── css/                   # Estilos por página + theme.css
│   ├── js/                    # Scripts por funcionalidad
│   ├── min/                   # CSS/JS minificados para producción
│   ├── php/                   # Lógica backend (connection, chatbot, stripe, etc.)
│   ├── lang/                  # Traducciones ES / EN
│   ├── bootstrap/             # Bootstrap 5.3 local
│   └── img / uploads/         # Imágenes y avatares de usuario
├── assets/javafit.yaml        # Schema SQL + datos de seed
├── composer.json              # Dependencias PHP
├── tools/minify_assets.php    # Genera assets/min/css y assets/min/js
└── .htaccess                  # Reglas Apache (redirecciones, seguridad)
```

---

## ⚙️ Instalación local

**Requisitos:** PHP 8.x, Apache, MariaDB, Composer (XAMPP recomendado).

```bash
# 1. Clonar el repositorio en htdocs
git clone https://github.com/<org>/JavaFit.git
cd JavaFit

# 2. Instalar dependencias PHP
composer install

# 3. Configurar variables de entorno
# Produccion usa assets/.env.public
# Local usa assets/.env.local y puede sobreescribir cualquier valor
# Editar el archivo correspondiente con tus credenciales (DB, SMTP, Groq, Stripe)

# 4. Importar base de datos
# Abrir phpMyAdmin y ejecutar assets/javafit.yaml
# O desde terminal:
mysql -u root -p < assets/javafit.yaml

# 5. Abrir en el navegador
# http://localhost/JavaFit/
```

> **Nota:** Para pagos con Stripe en local se recomienda usar [Stripe CLI](https://stripe.com/docs/stripe-cli) para reenviar webhooks a `localhost`.

---

## Operacion y Mantenimiento

### Correo SMTP

JavaFit usa un unico proveedor SMTP para todos los correos transaccionales y formularios de contacto.

Ejemplo:

```env
MAIL_DRIVER=smtp
MAIL_LABEL=gmail
MAIL_USER=contacto.javafit@gmail.com
MAIL_PASSWORD=tu_app_password_de_gmail
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_FROM_ADDRESS=contacto.javafit@gmail.com
MAIL_FROM_NAME="JavaFit Web"
```

### Logging centralizado

Los errores backend se escriben por defecto en:

```txt
assets/logs/app.log
```

El log incluye:

* fecha y hora
* nivel del evento
* metodo HTTP
* URI
* IP del cliente
* contexto adicional del error

Tambien existe una pagina interna para administradores:

* `adminlogs.php` para revisar errores desde el panel

Si quieres cambiar la ruta del archivo de log, define:

```env
APP_LOG_FILE=C:/xampp/htdocs/JavaFit/assets/logs/app.log
```

### Archivos de entorno

El proyecto ya no depende de `assets/.env`.

Orden de carga actual:

1. `assets/.env.public`
2. `assets/.env.local`

Esto significa:

* en produccion basta con `assets/.env.public`
* en local puedes tener `assets/.env.local` para sobreescribir DB, SMTP u otras claves
* si ambos existen, `assets/.env.local` tiene prioridad

---

## Optimizacion para produccion

### PHP

Los archivos PHP no se minifican. PHP se ejecuta en el servidor y el usuario no recibe el codigo fuente, asi que minificarlo aporta poco y complica el mantenimiento.

Para produccion se recomienda:

```bash
composer install --no-dev --optimize-autoloader
```

Si las dependencias ya estan instaladas y solo quieres regenerar el autoload optimizado:

```bash
composer run prod-autoload
```

Esto ejecuta `composer dump-autoload -o` y hace que Composer encuentre las clases de `vendor/` mas rapido.

Tambien conviene tener OPcache activado en el hosting si esta disponible.

### CSS y JS

Los archivos editables se mantienen aqui:

```txt
assets/css/
assets/js/
```

Los archivos minificados para produccion se generan aqui:

```txt
assets/min/css/
assets/min/js/
```

Para regenerarlos despues de cambiar CSS o JS:

```bash
php tools/minify_assets.php
```

El archivo `.htaccess` esta configurado para que en produccion Apache sirva automaticamente los archivos de `assets/min/` cuando existan. En `localhost` se siguen usando los archivos normales para facilitar el desarrollo.

Flujo recomendado antes de subir a produccion:

```bash
composer run prod-autoload
php tools/minify_assets.php
```
