# Graph Report - .  (2026-04-19)

## Corpus Check
- Large corpus: 688 files · ~476,783 words. Semantic extraction will be expensive (many Claude tokens). Consider running on a subfolder, or use --no-semantic to run AST-only.

## Summary
- 151 nodes · 133 edges · 58 communities detected
- Extraction: 95% EXTRACTED · 5% INFERRED · 0% AMBIGUOUS · INFERRED: 6 edges (avg confidence: 0.81)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- [[_COMMUNITY_DB Connection & Session Core|DB Connection & Session Core]]
- [[_COMMUNITY_Shared Layout & Documentation|Shared Layout & Documentation]]
- [[_COMMUNITY_Email Service (PHPMailer)|Email Service (PHPMailer)]]
- [[_COMMUNITY_Chatbot JS (FitBot UI)|Chatbot JS (FitBot UI)]]
- [[_COMMUNITY_Body Type SVG Canvas|Body Type SVG Canvas]]
- [[_COMMUNITY_Routine DB & Save Logic|Routine DB & Save Logic]]
- [[_COMMUNITY_Registration & Code Verification|Registration & Code Verification]]
- [[_COMMUNITY_Workout Wizard JS|Workout Wizard JS]]
- [[_COMMUNITY_Admin Panel & Profile Edit|Admin Panel & Profile Edit]]
- [[_COMMUNITY_i18n Language System|i18n Language System]]
- [[_COMMUNITY_Profile Page JS|Profile Page JS]]
- [[_COMMUNITY_Admin Filters JS|Admin Filters JS]]
- [[_COMMUNITY_Email Blast Admin JS|Email Blast Admin JS]]
- [[_COMMUNITY_Header  Nav JS|Header / Nav JS]]
- [[_COMMUNITY_Connection Bootstrap (AST)|Connection Bootstrap (AST)]]
- [[_COMMUNITY_Ejercicios Php|Ejercicios Php]]
- [[_COMMUNITY_Assets Php Verificar Codigo Php|Assets Php Verificar Codigo Php]]
- [[_COMMUNITY_Connection Csrf|Connection Csrf]]
- [[_COMMUNITY_404 Php|404 Php]]
- [[_COMMUNITY_Avisolegal Php|Avisolegal Php]]
- [[_COMMUNITY_Condicionescontratacion Php|Condicionescontratacion Php]]
- [[_COMMUNITY_Cuerpo Php|Cuerpo Php]]
- [[_COMMUNITY_Ej Abdomen Php|Ej Abdomen Php]]
- [[_COMMUNITY_Ej Biceps Php|Ej Biceps Php]]
- [[_COMMUNITY_Ej Espalda Php|Ej Espalda Php]]
- [[_COMMUNITY_Ej Gemelos Php|Ej Gemelos Php]]
- [[_COMMUNITY_Ej Hombros Php|Ej Hombros Php]]
- [[_COMMUNITY_Ej Pectorales Php|Ej Pectorales Php]]
- [[_COMMUNITY_Ej Piernas Php|Ej Piernas Php]]
- [[_COMMUNITY_Ej Triceps Php|Ej Triceps Php]]
- [[_COMMUNITY_Politicacookies Php|Politicacookies Php]]
- [[_COMMUNITY_Politicaprivacidad Php|Politicaprivacidad Php]]
- [[_COMMUNITY_Sobrenosotros Php|Sobrenosotros Php]]
- [[_COMMUNITY_Terminoscondiciones Php|Terminoscondiciones Php]]
- [[_COMMUNITY_Assets Js Adminpanel Edituser Js|Assets Js Adminpanel Edituser Js]]
- [[_COMMUNITY_Assets Js Codigocheck Js|Assets Js Codigocheck Js]]
- [[_COMMUNITY_Assets Js Contactanos Js|Assets Js Contactanos Js]]
- [[_COMMUNITY_Assets Js Cookie Banner Js|Assets Js Cookie Banner Js]]
- [[_COMMUNITY_Assets Js Generarcodigo Js|Assets Js Generarcodigo Js]]
- [[_COMMUNITY_Assets Js Registercheck Js|Assets Js Registercheck Js]]
- [[_COMMUNITY_Assets Js Registrar Js|Assets Js Registrar Js]]
- [[_COMMUNITY_Assets Lang En Php|Assets Lang En Php]]
- [[_COMMUNITY_Assets Lang Es Php|Assets Lang Es Php]]
- [[_COMMUNITY_Assets Php Cambiardatos Php|Assets Php Cambiardatos Php]]
- [[_COMMUNITY_Assets Php Cancelar Plan Php|Assets Php Cancelar Plan Php]]
- [[_COMMUNITY_Assets Php Chatbot Php|Assets Php Chatbot Php]]
- [[_COMMUNITY_Assets Php Contactanos Php|Assets Php Contactanos Php]]
- [[_COMMUNITY_Assets Php Generarcodigo Php|Assets Php Generarcodigo Php]]
- [[_COMMUNITY_Assets Php Guardarrutina Php|Assets Php Guardarrutina Php]]
- [[_COMMUNITY_Assets Php Login Php|Assets Php Login Php]]
- [[_COMMUNITY_Assets Php Logout Php|Assets Php Logout Php]]
- [[_COMMUNITY_Assets Php Registrar Php|Assets Php Registrar Php]]
- [[_COMMUNITY_Assets Php Stripe Success Php|Assets Php Stripe Success Php]]
- [[_COMMUNITY_Assets Php Stripe Webhook Php|Assets Php Stripe Webhook Php]]
- [[_COMMUNITY_Assets Php Suscribirse Php|Assets Php Suscribirse Php]]
- [[_COMMUNITY_Generarcodigo Email Change|Generarcodigo Email Change]]
- [[_COMMUNITY_Login Page Php|Login Page Php]]
- [[_COMMUNITY_Js Cuerpo|Js Cuerpo]]

## God Nodes (most connected - your core abstractions)
1. `connection.php вЂ” Bootstrap & DB` - 15 edges
2. `guardarrutina.php вЂ” Save Workout Routine` - 7 edges
3. `cambiardatos.php вЂ” Update User Profile` - 6 edges
4. `DB Table: usuarios` - 6 edges
5. `setupAreaEvents()` - 5 edges
6. `Blocked User Check & Plan Refresh` - 5 edges
7. `DB Table: suscripciones` - 5 edges
8. `emailLayout()` - 4 edges
9. `lang.php вЂ” i18n t()/t_raw()` - 4 edges
10. `generarcodigo.php вЂ” Email Verification Code` - 4 edges

## Surprising Connections (you probably didn't know these)
- `enviarcorreos.php вЂ” Admin Email Blast Page` --calls--> `connection.php вЂ” Bootstrap & DB`  [EXTRACTED]
  enviarcorreos.php → assets/php/connection.php
- `Diagrama de Gantt вЂ” Development Timeline` --references--> `README.md вЂ” Project Overview`  [INFERRED]
  assets/docs/Diagrama de Gantt.md → README.md
- `codigoEmailHtml() Verification Code Email` --calls--> `emailLayout()`  [EXTRACTED]
  assets/php/enviarcorreos.php → assets\php\enviarcorreos.php
- `enviarcorreos.js вЂ” Admin Email Blast JS` --calls--> `enviarcorreos.php вЂ” Admin Email Blast Page`  [EXTRACTED]
  assets/js/enviarcorreos.js → enviarcorreos.php
- `registrar.php вЂ” Registration Page` --references--> `registrar.js вЂ” Registration Form JS`  [EXTRACTED]
  registrar.php → assets/js/registrar.js

## Hyperedges (group relationships)
- **Authentication Flow** — connection_php, login_php, logout_php, registrar_php, generarcodigo_php, verificar_codigo_php, connection_session, connection_csrf [EXTRACTED 0.95]
- **Email Notification System** — enviarcorreos_php, enviarcorreos_emaillayout, enviarcorreos_codigo, generarcodigo_php, contactanos_php [EXTRACTED 0.95]
- **Stripe Payment Flow** — planes_php, suscribirse_php, stripe_success_php, stripe_webhook_php, cancelar_plan_php, db_suscripciones, db_planes [EXTRACTED 0.97]
- **Database Schema** — db_usuarios, db_suscripciones, db_planes, db_rutinas, db_rutina_objetivos, db_rutina_dias, db_rutina_grupos [EXTRACTED 0.95]
- **Shared Page Layout Components** — header_php, footer_php, index_php, planes_php, rutina_php, mirutina_php, perfil_php, ejercicios_php, adminpanel_php [EXTRACTED 0.90]
- **Workout Generation & AI Flow** — rutina_php, cuerpo_php, guardarrutina_php, mirutina_php, db_rutinas, db_rutina_objetivos, db_rutina_dias, db_rutina_grupos, chatbot_php [EXTRACTED 0.93]
- **Admin Panel** — adminpanel_php, enviarcorreos_page, cambiardatos_php, db_usuarios [INFERRED 0.85]
- **Frontend JavaScript Layer** — js_rutina, js_chatbot, js_perfil, js_registrar, js_registercheck, js_codigocheck, js_generarcodigo, js_contactanos, js_adminpanel_edituser, js_adminpanel_filters, js_cuerpo, js_header, js_cookie_banner, js_enviarcorreos [INFERRED 0.90]
- **Internationalisation System (ES/EN)** — lang_php, lang_es, lang_en, js_header, header_php [EXTRACTED 0.93]
- **Two-Step Registration with Email Verification** — registrar_page_php, js_registrar, js_registercheck, generarcodigo_php, generarcodigo_registro, verificar_codigo_php, enviarcorreos_php, enviarcorreos_codigo, db_usuarios [EXTRACTED 0.97]

## Communities

### Community 0 - "DB Connection & Session Core"
Cohesion: 0.15
Nodes (15): cancelar_plan.php вЂ” Cancel Subscription, chatbot.php вЂ” Groq AI FitBot, Blocked User Check & Plan Refresh, MariaDB mysqli Connection, connection.php вЂ” Bootstrap & DB, DB Table: planes, DB Table: suscripciones, DB Table: usuarios (+7 more)

### Community 1 - "Shared Layout & Documentation"
Cohesion: 0.18
Nodes (7): Diagrama de Gantt вЂ” Development Timeline, README.md вЂ” Project Overview, cookie-banner.js вЂ” Cookie Consent Banner, header.js вЂ” Navigation & Language Toggle, lang/en.php вЂ” English Translations, lang/es.php вЂ” Spanish Translations, lang.php вЂ” i18n t()/t_raw()

### Community 2 - "Email Service (PHPMailer)"
Cohesion: 0.22
Nodes (8): contactanos.php вЂ” Contact Form Email, audienceCount(), codigoEmailHtml() Verification Code Email, codigoEmailHtml(), emailLayout(), getAudienceRecipients(), generarcodigo: type=registro flow, contactanos.js вЂ” Contact Form AJAX

### Community 3 - "Chatbot JS (FitBot UI)"
Cohesion: 0.29
Nodes (7): addToHistory(), appendMessage(), appendTyping(), renderHistory(), saveHistory(), scrollToBottom(), showEmpty()

### Community 4 - "Body Type SVG Canvas"
Cohesion: 0.57
Nodes (6): draw(), init(), pointInPoly(), resizeCanvas(), scaleCoords(), setupAreaEvents()

### Community 5 - "Routine DB & Save Logic"
Cohesion: 0.33
Nodes (6): DB Table: rutina_dias, DB Table: rutina_grupos_musculares, DB Table: rutina_objetivos, DB Table: rutinas, guardarrutina.php вЂ” Save Workout Routine, rutina.js вЂ” Wizard Step Controller

### Community 6 - "Registration & Code Verification"
Cohesion: 0.29
Nodes (7): generarcodigo.php вЂ” Email Verification Code, codigocheck.js вЂ” Verification Code Input UI, generarcodigo.js вЂ” Code Request JS, registercheck.js вЂ” Frontend Validation, registrar.js вЂ” Registration Form JS, registrar.php вЂ” Registration Page, verificar_codigo.php вЂ” Verify Email Code

### Community 7 - "Workout Wizard JS"
Cohesion: 0.4
Nodes (2): saveRoutine(), showResult()

### Community 8 - "Admin Panel & Profile Edit"
Cohesion: 0.47
Nodes (4): cambiardatos.php вЂ” Update User Profile, adminpanel-edituser.js вЂ” Edit User Modal, adminpanel-filters.js вЂ” Admin Table Filters, perfil.js вЂ” Profile Form Handler

### Community 9 - "i18n Language System"
Cohesion: 0.4
Nodes (0): 

### Community 10 - "Profile Page JS"
Cohesion: 0.67
Nodes (2): handleEmailChange(), showEmailError()

### Community 11 - "Admin Filters JS"
Cohesion: 1.0
Nodes (2): applyFilters(), clearAll()

### Community 12 - "Email Blast Admin JS"
Cohesion: 0.67
Nodes (0): 

### Community 13 - "Header / Nav JS"
Cohesion: 0.67
Nodes (0): 

### Community 14 - "Connection Bootstrap (AST)"
Cohesion: 0.67
Nodes (0): 

### Community 15 - "Ejercicios Php"
Cohesion: 1.0
Nodes (0): 

### Community 16 - "Assets Php Verificar Codigo Php"
Cohesion: 1.0
Nodes (0): 

### Community 17 - "Connection Csrf"
Cohesion: 1.0
Nodes (1): Session Init & Security Headers

### Community 18 - "404 Php"
Cohesion: 1.0
Nodes (0): 

### Community 19 - "Avisolegal Php"
Cohesion: 1.0
Nodes (0): 

### Community 20 - "Condicionescontratacion Php"
Cohesion: 1.0
Nodes (0): 

### Community 21 - "Cuerpo Php"
Cohesion: 1.0
Nodes (0): 

### Community 22 - "Ej Abdomen Php"
Cohesion: 1.0
Nodes (0): 

### Community 23 - "Ej Biceps Php"
Cohesion: 1.0
Nodes (0): 

### Community 24 - "Ej Espalda Php"
Cohesion: 1.0
Nodes (0): 

### Community 25 - "Ej Gemelos Php"
Cohesion: 1.0
Nodes (0): 

### Community 26 - "Ej Hombros Php"
Cohesion: 1.0
Nodes (0): 

### Community 27 - "Ej Pectorales Php"
Cohesion: 1.0
Nodes (0): 

### Community 28 - "Ej Piernas Php"
Cohesion: 1.0
Nodes (0): 

### Community 29 - "Ej Triceps Php"
Cohesion: 1.0
Nodes (0): 

### Community 30 - "Politicacookies Php"
Cohesion: 1.0
Nodes (0): 

### Community 31 - "Politicaprivacidad Php"
Cohesion: 1.0
Nodes (0): 

### Community 32 - "Sobrenosotros Php"
Cohesion: 1.0
Nodes (0): 

### Community 33 - "Terminoscondiciones Php"
Cohesion: 1.0
Nodes (0): 

### Community 34 - "Assets Js Adminpanel Edituser Js"
Cohesion: 1.0
Nodes (0): 

### Community 35 - "Assets Js Codigocheck Js"
Cohesion: 1.0
Nodes (0): 

### Community 36 - "Assets Js Contactanos Js"
Cohesion: 1.0
Nodes (0): 

### Community 37 - "Assets Js Cookie Banner Js"
Cohesion: 1.0
Nodes (0): 

### Community 38 - "Assets Js Generarcodigo Js"
Cohesion: 1.0
Nodes (0): 

### Community 39 - "Assets Js Registercheck Js"
Cohesion: 1.0
Nodes (0): 

### Community 40 - "Assets Js Registrar Js"
Cohesion: 1.0
Nodes (0): 

### Community 41 - "Assets Lang En Php"
Cohesion: 1.0
Nodes (0): 

### Community 42 - "Assets Lang Es Php"
Cohesion: 1.0
Nodes (0): 

### Community 43 - "Assets Php Cambiardatos Php"
Cohesion: 1.0
Nodes (0): 

### Community 44 - "Assets Php Cancelar Plan Php"
Cohesion: 1.0
Nodes (0): 

### Community 45 - "Assets Php Chatbot Php"
Cohesion: 1.0
Nodes (0): 

### Community 46 - "Assets Php Contactanos Php"
Cohesion: 1.0
Nodes (0): 

### Community 47 - "Assets Php Generarcodigo Php"
Cohesion: 1.0
Nodes (0): 

### Community 48 - "Assets Php Guardarrutina Php"
Cohesion: 1.0
Nodes (0): 

### Community 49 - "Assets Php Login Php"
Cohesion: 1.0
Nodes (0): 

### Community 50 - "Assets Php Logout Php"
Cohesion: 1.0
Nodes (0): 

### Community 51 - "Assets Php Registrar Php"
Cohesion: 1.0
Nodes (0): 

### Community 52 - "Assets Php Stripe Success Php"
Cohesion: 1.0
Nodes (0): 

### Community 53 - "Assets Php Stripe Webhook Php"
Cohesion: 1.0
Nodes (0): 

### Community 54 - "Assets Php Suscribirse Php"
Cohesion: 1.0
Nodes (0): 

### Community 55 - "Generarcodigo Email Change"
Cohesion: 1.0
Nodes (1): generarcodigo: type=email_change flow

### Community 56 - "Login Page Php"
Cohesion: 1.0
Nodes (1): login.php вЂ” Login Page

### Community 57 - "Js Cuerpo"
Cohesion: 1.0
Nodes (1): cuerpo.js вЂ” Body Type Selection JS

## Knowledge Gaps
- **22 isolated node(s):** `Session Init & Security Headers`, `MariaDB mysqli Connection`, `logout.php вЂ” Session Destroy`, `generarcodigo: type=registro flow`, `generarcodigo: type=email_change flow` (+17 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **Thin community `Ejercicios Php`** (2 nodes): `ejercicios.php`, `tieneAcceso()`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Verificar Codigo Php`** (2 nodes): `verificar_codigo.php`, `checkPending()`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Connection Csrf`** (2 nodes): `CSRF Token & verifyCsrf()`, `Session Init & Security Headers`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `404 Php`** (1 nodes): `404.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Avisolegal Php`** (1 nodes): `avisolegal.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Condicionescontratacion Php`** (1 nodes): `condicionescontratacion.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Cuerpo Php`** (1 nodes): `cuerpo.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Ej Abdomen Php`** (1 nodes): `ej-abdomen.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Ej Biceps Php`** (1 nodes): `ej-biceps.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Ej Espalda Php`** (1 nodes): `ej-espalda.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Ej Gemelos Php`** (1 nodes): `ej-gemelos.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Ej Hombros Php`** (1 nodes): `ej-hombros.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Ej Pectorales Php`** (1 nodes): `ej-pectorales.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Ej Piernas Php`** (1 nodes): `ej-piernas.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Ej Triceps Php`** (1 nodes): `ej-triceps.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Politicacookies Php`** (1 nodes): `politicacookies.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Politicaprivacidad Php`** (1 nodes): `politicaprivacidad.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Sobrenosotros Php`** (1 nodes): `sobrenosotros.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Terminoscondiciones Php`** (1 nodes): `terminoscondiciones.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Js Adminpanel Edituser Js`** (1 nodes): `adminpanel-edituser.js`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Js Codigocheck Js`** (1 nodes): `codigocheck.js`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Js Contactanos Js`** (1 nodes): `contactanos.js`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Js Cookie Banner Js`** (1 nodes): `cookie-banner.js`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Js Generarcodigo Js`** (1 nodes): `generarcodigo.js`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Js Registercheck Js`** (1 nodes): `registercheck.js`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Js Registrar Js`** (1 nodes): `registrar.js`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Lang En Php`** (1 nodes): `en.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Lang Es Php`** (1 nodes): `es.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Cambiardatos Php`** (1 nodes): `cambiardatos.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Cancelar Plan Php`** (1 nodes): `cancelar_plan.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Chatbot Php`** (1 nodes): `chatbot.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Contactanos Php`** (1 nodes): `contactanos.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Generarcodigo Php`** (1 nodes): `generarcodigo.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Guardarrutina Php`** (1 nodes): `guardarrutina.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Login Php`** (1 nodes): `login.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Logout Php`** (1 nodes): `logout.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Registrar Php`** (1 nodes): `registrar.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Stripe Success Php`** (1 nodes): `stripe_success.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Stripe Webhook Php`** (1 nodes): `stripe_webhook.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Assets Php Suscribirse Php`** (1 nodes): `suscribirse.php`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Generarcodigo Email Change`** (1 nodes): `generarcodigo: type=email_change flow`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Login Page Php`** (1 nodes): `login.php вЂ” Login Page`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.
- **Thin community `Js Cuerpo`** (1 nodes): `cuerpo.js вЂ” Body Type Selection JS`
  Too small to be a meaningful cluster - may be noise or needs more connections extracted.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `connection.php вЂ” Bootstrap & DB` connect `DB Connection & Session Core` to `Shared Layout & Documentation`, `Email Service (PHPMailer)`, `Routine DB & Save Logic`, `Registration & Code Verification`, `Admin Panel & Profile Edit`?**
  _High betweenness centrality (0.103) - this node is a cross-community bridge._
- **Why does `guardarrutina.php вЂ” Save Workout Routine` connect `Routine DB & Save Logic` to `DB Connection & Session Core`?**
  _High betweenness centrality (0.032) - this node is a cross-community bridge._
- **What connects `Session Init & Security Headers`, `MariaDB mysqli Connection`, `logout.php вЂ” Session Destroy` to the rest of the system?**
  _22 weakly-connected nodes found - possible documentation gaps or missing edges._