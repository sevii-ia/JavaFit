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

* **Seguridad:** contraseñas hasheadas con `password_hash()`, variables sensibles en `.env`, protección contra acceso directo a rutas restringidas.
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
| **Gestión de entorno**    | vlucas/phpdotenv ^5.6 (variables en `.env`)                                 |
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
│   ├── php/                   # Lógica backend (connection, chatbot, stripe, etc.)
│   ├── lang/                  # Traducciones ES / EN
│   ├── bootstrap/             # Bootstrap 5.3 local
│   └── img / uploads/         # Imágenes y avatares de usuario
├── assets/javafit.yaml        # Schema SQL + datos de seed
├── composer.json              # Dependencias PHP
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
cp assets/.env.example assets/.env
# Editar assets/.env con tus credenciales (DB, Gmail, Groq, Stripe)

# 4. Importar base de datos
# Abrir phpMyAdmin y ejecutar assets/javafit.yaml
# O desde terminal:
mysql -u root -p < assets/javafit.yaml

# 5. Abrir en el navegador
# http://localhost/JavaFit/
```

> **Nota:** Para pagos con Stripe en local se recomienda usar [Stripe CLI](https://stripe.com/docs/stripe-cli) para reenviar webhooks a `localhost`.

---