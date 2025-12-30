<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

# Sistema de Inbox (Laravel + React)

Básicamente es un chat/mensajería interno. Puedes ver tus conversaciones, leer mensajes y responder.

Lo hice full-stack:
- Backend: Laravel con APIs REST + Sanctum para auth
- Frontend: React con una UI que parece terminal (habia una imagen demo en el pdf que me enviaron)

## Qué funciona

**En el backend:**
- Login/logout con tokens (nada de cookies, todo por header)
- Listar conversaciones del usuario
- Ver mensajes de una conversación 
- Responder en conversaciones
- Solo los participantes pueden ver/responder (obvio)

**En el frontend:**
- Pantalla tipo terminal/DOS (nostálgico)
- Lista de chats
- Mensajes
- Input para responser
- Loading states y manejo de errores

## Por qué se hizo asi?

**Auth con Bearer tokens:** Porque el frontend está separado, más orientado a servicios, y es más fácil para consumir desde cualquier lado del cliente.

**Base de datos:** Tablas de conversaciones, tambien para los mensajes y una tabla "intermedia" pivot table conversation_user para saber quién participa.

**Permisos:** El backend verifica todo. Esto es más seguridad.

**APIs REST:** Endpoints simples:
- GET /conversations (tus conversaciones)
- GET /conversations/{id} (mensajes de la conversacion)
- POST /conversations/{id}/messages (responder)

## Cómo usar las APIs

**Login:**

Se dispara un "POST /api/auth/login"

Te devuelve un token que usas en todos los otros requests.

**Ver tus conversaciones:**

Obtiene desde "GET /api/conversations"

Responder existente --- POST /api/conversations/1/messages



**Requisitos del entorno:**
- PHP 8.2+, Composer
- Node 18+
- MySQL o SQLite

**Backend:**
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

**Frontend:**
```bash
cd frontend
npm install
npm run dev
```

Crea un .env en frontend con:
```
VITE_API_URL=http://127.0.0.1:8000/api
```

ya está configurado para localhost:5173.

## Tests

```bash
# Backend
cd backend && php artisan test

# Frontend (si tienes tiempo)
cd frontend && npm test
```

Los tests cubren lo básico: login, permisos, crear mensajes.

## Sobre la UI

La hice tipo terminal como se muestra en el ejemplo. Los estados de loading/error son visibles, los botones tienen labels claros.

## Cómo trabajé

Commits chicos por feature:
1. Setup Laravel + Sanctum
2. Auth endpoints
3. Inbox endpoints + policies
4. UI terminal en React
5. Conectar frontend con backend
6. Tests y documentación

## Uso de IA (siendo honesto)

Sí usé ChatGPT/Copilot para acelerar el boilerplate y revisar casos edge. Pero la arquitectura, integración y corrección de bugs reales fue mío.

**Lo que hice yo:**
- Definir la estructura de APIs y base de datos
- Integrar React con estados reales (loading, errores, etc)
- Arreglar problemas de CORS, imports, policies
- Adaptar snippets a los requerimientos

**Lo que me ayudó la IA:**
- Boilerplate inicial de controllers/requests
- Ideas para la UI terminal
- Snippets de Laravel que después ajusté

Prompts que usé:
- "UI tipo terminal para chat en React"
- "Endpoints REST para inbox con Sanctum"
- "Policies para conversaciones en Laravel"
- "Resolver CORS con Sanctum token mode"

Todo lo generado lo revisé, entendí y adapté para que funcione.

## Cosas que faltan (si tuviera más tiempo)

- Contador de mensajes no leídos
- Crear conversaciones nuevas desde la UI
- Búsqueda de conversaciones
- Más tests en el frontend
- Notificaciones en tiempo real (websockets)
