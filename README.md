# 🌤️ Chatbot del Clima  

Un chatbot interactivo desarrollado con **Laravel 12**, **Vue 3 (Inertia.js)** y **Vite**, que permite a los usuarios autenticados consultar información sobre el clima mediante la API de **OpenAI**.  

Este proyecto fue creado como prueba técnica para demostrar conocimientos en backend, frontend, autenticación y consumo de APIs externas.  

---

## 📌 Características principales

- ✅ Registro e inicio de sesión con **Laravel Breeze** (autenticación lista).
- ✅ Integración con **Sanctum** para proteger las rutas de la API.  
- ✅ Chat en tiempo real estilo mensajería entre **usuario** y **bot**.  
- ✅ El bot responde exclusivamente preguntas sobre el **clima**.  
- ✅ Historial de conversación almacenado en base de datos (MySQL).  
- ✅ Frontend con **Vue 3 + TailwindCSS** para UI limpia y responsive.  

---

## 🛠️ Requisitos previos

Antes de instalar, asegúrate de tener en tu entorno:

- [PHP 8.2+](https://www.php.net/downloads)  
- [Composer 2.x](https://getcomposer.org/)  
- [Node.js 20+](https://nodejs.org/) y [npm 9+](https://www.npmjs.com/)  
- [MySQL 8+](https://dev.mysql.com/downloads/) o MariaDB  
- [Git](https://git-scm.com/)  

---

## 🚀 Instalación del proyecto

### 1. Clonar el repositorio
```bash
git clone https://github.com/Sot1509/chatbot-clima.git
cd chatbot-clima

2. Instalar dependencias de Laravel
composer install
3. Instalar dependencias de Node.js
npm install

4. Configurar el archivo .env

Copia el archivo de ejemplo:

cp .env.example .env

5. Generar clave de aplicación
php artisan key:generate

6. Ejecutar migraciones
php artisan migrate

▶️ Ejecución del proyecto

En dos terminales distintas, corre:

Backend (Laravel)
php artisan serve


Disponible en 👉 http://127.0.0.1:8000

Frontend (Vite + Vue)
npm run dev


Disponible en 👉 http://127.0.0.1:5173

💬 Uso del chatbot

Regístrate o inicia sesión.

Ve al Dashboard.

Escribe un mensaje en el chat (ejemplo: "¿Cuál es el clima en Bogotá?").

El bot responderá usando el modelo GPT-4o-mini de OpenAI.

📂 Estructura principal del proyecto
chatbot-clima/
├── app/
│   ├── Models/Conversation.php   # Modelo de conversaciones
│   ├── Models/Message.php        # Modelo de mensajes
├── resources/
│   ├── js/Components/ChatApp.vue # Frontend del chat
│   ├── js/Pages/Dashboard.vue    # Página principal con el chat
├── routes/
│   ├── api.php                   # Endpoints de la API protegidos por Sanctum
│   ├── web.php                   # Rutas web
├── database/migrations/          # Migraciones de BD
├── .env                          # Configuración del entorno
└── README.md                     # Este archivo

🔒 Autenticación

Se utiliza Laravel Breeze con Inertia.js + Vue 3.

El login es obligatorio para acceder al chat.

Las rutas /api/chat/* están protegidas con auth:sanctum.

⚡ Comandos útiles

Limpiar cachés:

php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear


Reconstruir dependencias front:

rm -rf node_modules package-lock.json
npm install

👨‍💻 Autor

Jhoan Sebastian Sandoval Soto
📧 GitHub

🏷️ Marca del proyecto

Este proyecto está identificado con el tag:
# cGFuZ29saW4=