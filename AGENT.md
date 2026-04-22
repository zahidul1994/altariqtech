# AGENT.md — altariqtech

> This file is the authoritative guide for AI coding agents working on this project.
> Read it fully before writing any code, creating files, or proposing commands.

---

## 📋 Table of Contents

1. [Project Overview](#1-project-overview)
2. [Tech Stack](#2-tech-stack)
3. [Project Structure](#3-project-structure)
4. [Architecture & Conventions](#4-architecture--conventions)
5. [Laravel Backend Conventions](#5-laravel-backend-conventions)
6. [Frontend: Tailwind CSS v4](#6-frontend-tailwind-css-v4)
7. [Frontend: Vue 3 + Pinia](#7-frontend-vue-3--pinia)
8. [Routing](#8-routing)
9. [API Layer](#9-api-layer)
10. [Database & Migrations](#10-database--migrations)
11. [Development Commands](#11-development-commands)
12. [Code Style & Linting](#12-code-style--linting)
13. [Common Patterns](#13-common-patterns)
14. [Do's and Don'ts](#14-dos-and-donts)

---

## 1. Project Overview

**altariqtech** is a full-stack Laravel 12 application with:
- A **Blade-rendered portal** (backend admin) at `/portal/*`
- A **public-facing frontend** using Blade + Tailwind CSS
- A **REST API** at `/api/*` consumed by the Vue 3 SPA and external clients
- A **Vue 3 SPA** embedded within Blade layouts for complex interactive sections

---

## 2. Tech Stack

### Backend
| Technology | Version | Purpose |
|---|---|---|
| PHP | ^8.2 | Runtime |
| Laravel | ^12.0 | Framework |
| Laravel Sanctum | ^4.1 | API token auth |
| Laravel Socialite | ^5.24 | OAuth (social login) |
| Spatie Permission | ^6.20 | Roles & permissions |
| Spatie Activity Log | ^4.10 | Audit trail |
| Maatwebsite Excel | ^3.1 | Excel import/export |
| Intervention Image | ^1.5 | Image processing |
| mPDF | ^8.1 | PDF generation |
| Laravel DataTables | 12.0 | Server-side tables |
| Laravel Firebase | ^6.2 | Push notifications (FCM) |
| SEO Tools | ^1.3 | SEO meta management |
| Laravel Toastr | ^5.57 | Flash notifications |

### Frontend
| Technology | Version | Purpose |
|---|---|---|
| Tailwind CSS | ^4.1 | Utility-first CSS |
| Vue 3 | ^3.5 | SPA component framework |
| Vite | ^6.2 | Asset bundler |
| Pinia | ^2.1 | State management |
| Vue Router | ^4.5 | Client-side routing |
| Axios | ^1.13 | HTTP client |
| vform | ^2.1 | Form handling |
| vue-sweetalert2 | ^5.0 | Alert dialogs |
| vue3-toastify | ^0.2 | Toast notifications |
| GSAP | ^3.14 | Advanced animations |
| Moment.js | ^2.30 | Date formatting |
| Font Awesome | ^7.1 | Icon library |

---

## 3. Project Structure

```
altariqtech/
├── app/
│   ├── Console/            # Artisan commands
│   ├── Constants/          # App-wide constant classes
│   ├── Enums/              # PHP 8.1+ enums
│   ├── Handlers/           # Custom handler classes
│   ├── Helpers/
│   │   └── Helpers.php     # Global helper functions (autoloaded)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/        # REST API controllers (JSON responses)
│   │   │   ├── Portal/     # Admin/portal controllers (Blade views)
│   │   │   └── Auth/       # Auth controllers
│   │   ├── Middleware/
│   │   └── Resources/      # API resource transformers
│   ├── Imports/            # Maatwebsite Excel importers
│   ├── Jobs/               # Queue jobs
│   ├── Mail/               # Mailables
│   ├── Models/             # Eloquent models
│   ├── Notifications/      # Laravel notifications
│   ├── Observers/          # Model observers
│   ├── Providers/          # Service providers
│   └── Service/            # Business logic service classes
├── config/                 # Laravel config files
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/                 # Web root (compiled assets go here)
├── resources/
│   ├── css/
│   │   └── app.css         # Main CSS entry (imports Tailwind v4)
│   ├── sass/
│   │   └── app.scss        # SCSS entry (legacy/Bootstrap overrides)
│   ├── js/
│   │   ├── app.js          # Main JS entry
│   │   ├── App.vue         # Root Vue component
│   │   ├── components/     # Reusable Vue components
│   │   │   └── backends/   # Portal-specific components
│   │   ├── pages/          # Vue page components (mapped to routes)
│   │   ├── router/         # Vue Router config
│   │   ├── stores/         # Pinia stores
│   │   ├── mixins/         # Vue mixins (shared logic)
│   │   ├── includes/       # JS utility includes
│   │   └── partials/       # Partial Vue components
│   └── views/
│       ├── auth/           # Auth Blade views
│       ├── backend/        # Admin/portal Blade views
│       ├── frontend/       # Public Blade views
│       ├── layouts/        # Shared layout Blade files
│       ├── portal/         # Portal-specific layouts
│       ├── partial/        # Shared Blade partials
│       └── errors/         # HTTP error pages
├── routes/
│   ├── web.php             # Public web routes
│   ├── api.php             # REST API routes
│   ├── portal.php          # Admin portal routes
│   └── sitemap.php         # Sitemap routes
├── stubs/                  # Custom Artisan stubs
├── tailwind.config.js      # Tailwind configuration (v3 config syntax, v4 runtime)
└── vite.config.js          # Vite build config
```

---

## 4. Architecture & Conventions

### Three Distinct Layers

This project has **three separate routing/rendering layers**. Always identify which layer you are working in:

| Layer | Routes File | Controller Directory | View Directory | Auth Guard |
|---|---|---|---|---|
| **Public Frontend** | `routes/web.php` | `app/Http/Controllers/` (root) | `resources/views/frontend/` | None / `web` |
| **Portal (Admin)** | `routes/portal.php` | `app/Http/Controllers/Portal/` | `resources/views/backend/` | `auth` middleware |
| **REST API** | `routes/api.php` | `app/Http/Controllers/Api/` | JSON responses via Resources | `sanctum` |

### Service Layer
Business logic lives in `app/Service/` — keep controllers thin. If logic exceeds ~20 lines or is reused, move it to a Service class.

### Helpers
Global functions live in `app/Helpers/Helpers.php` and are autoloaded via `composer.json`. Add new helpers here.

---

## 5. Laravel Backend Conventions

### Controller Naming
- **Resource controllers**: `SomethingController` with standard CRUD methods (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`).
- **Portal controllers** are in `App\Http\Controllers\Portal\` namespace.
- **API controllers** are in `App\Http\Controllers\Api\` namespace.

### Models
- All models live in `app/Models/`.
- Use Eloquent conventions: `$fillable`, relationships, and casts.
- Location-related models are in `app/Models/Locations/`.

### API Responses
- Return JSON using `App\Http\Resources\*` (API Resources).
- Always include HTTP status codes explicitly: `response()->json([...], 200)`.
- Use `sanctum` auth guard for protected API endpoints.

### Roles & Permissions
- Use **Spatie Permission** for all access control.
- Check permissions in controllers with `$this->authorize()` or `can()` helper.
- Do NOT hardcode user role checks — always use named permissions/roles.

### Image Uploads
- Use **Intervention Image Laravel** for resizing/optimizing.
- Store uploads in `storage/app/public/` and link via `php artisan storage:link`.
- Use **UniSharp Laravel Filemanager** for rich media management in portal forms.

### Flash Notifications
- Use **Laravel Toastr** for server-side flash messages:
  ```php
  toastr()->success('Record saved.');
  toastr()->error('Something went wrong.');
  ```

### ID Generation
- Use `haruncpi/laravel-id-generator` for human-readable IDs where applicable.

### Activity Logging
- Use `spatie/laravel-activitylog` to log significant model changes.

---

## 6. Frontend: Tailwind CSS v4

### Setup
- Tailwind **v4** is used via the `@tailwindcss/vite` Vite plugin.
- The config file `tailwind.config.js` defines the **design token system**.
- Entry CSS is `resources/css/app.css`.
- `resources/sass/app.scss` is compiled separately for SCSS/legacy styles.

### Design Token System

All custom tokens are defined in `tailwind.config.js → theme.extend`. **Always use these tokens; never hardcode raw hex values in class names.**

#### Color Palette
| Token | Usage |
|---|---|
| `primary-{50–950}` | Brand blue — primary actions, links, highlights |
| `secondary-{50–950}` | Brand purple — secondary UI accents |
| `accent-{50–950}` | Fuchsia/pink — decorative highlights |
| `success-{50–950}` | Green — success states |
| `warning-{50–950}` | Amber — warnings |
| `danger-{50–950}` | Red — errors, destructive actions |
| `info-{50–950}` | Sky blue — informational states |

Social media tokens: `facebook`, `twitter`, `instagram`, `linkedin`, `whatsapp`, `youtube`, `pinterest`, `tiktok`.

#### Typography
```
font-sans     → Inter (default body text)
font-display  → Poppins (headings, display text)
font-body     → Roboto (body paragraphs)
```

#### Custom Animations
Use these pre-defined animations via `animate-{name}`:
- `animate-shimmer`, `animate-float`, `animate-glow`
- `animate-slide-up`, `animate-slide-down`, `animate-slide-left`, `animate-slide-right`
- `animate-fade-in`, `animate-fade-out`
- `animate-scale-in`, `animate-scale-out`
- `animate-wiggle`, `animate-spin-slow`, `animate-bounce-slow`

#### Glow Shadows
```
shadow-glow-sm      → subtle primary glow
shadow-glow         → standard primary glow
shadow-glow-lg      → strong primary glow
shadow-glow-purple  → purple glow
shadow-glow-pink    → pink glow
shadow-glow-green   → green glow
shadow-neon         → neon primary effect
```

#### Gradients
```
bg-gradient-sunset, bg-gradient-ocean, bg-gradient-purple,
bg-gradient-fire, bg-gradient-ice, bg-gradient-forest,
bg-gradient-candy, bg-gradient-lemon, bg-gradient-rose,
bg-gradient-aurora, bg-gradient-twilight, bg-gradient-rainbow
```

#### Dark Mode
- Dark mode is **class-based** (`darkMode: 'class'`).
- Add the `dark` class to `<html>` to activate.
- Use `dark:` prefix variants in all components.

### Tailwind in Blade Templates

Apply Tailwind classes directly in `.blade.php` files. The `content` array in `tailwind.config.js` scans:
- `resources/**/*.blade.php`
- `resources/**/*.js`
- `resources/**/*.vue`

> ⚠️ **Never use Tailwind purge-unsafe patterns** like dynamic class concatenation (`'text-' + color`). Use full class names.

### Component Styling Approach
1. Use Tailwind utility classes directly.
2. For complex reusable components, add `@layer components` blocks in `resources/css/app.css`.
3. Avoid inline `style=""` attributes — use Tailwind or CSS classes instead.

---

## 7. Frontend: Vue 3 + Pinia

### Entry Point
`resources/js/app.js` bootstraps Vue, Vue Router, Pinia, and global plugins.

### Component Location
- **Reusable components**: `resources/js/components/`
- **Portal (backend) components**: `resources/js/components/backends/`
- **Page-level components**: `resources/js/pages/`
- **Layout partials**: `resources/js/partials/`

### State Management (Pinia)
- All stores are in `resources/js/stores/`.
- Name stores descriptively: `useAuthStore`, `useOrderStore`, etc.
- Use **Composition API** style in stores.

### Forms
- Use **vform** (`vform ^2.1`) for form handling + validation error display.
- Pattern:
  ```js
  import Form from 'vform';
  const form = new Form({ name: '', email: '' });
  await form.post('/api/endpoint');
  // Errors auto-populated at form.errors
  ```

### HTTP Requests
- Use **Axios** (already configured in `bootstrap.js`) for all API calls.
- The Axios base URL is set to `/api`. Add `Authorization: Bearer <token>` via Sanctum token or session cookie.

### Notifications
- Use **vue3-toastify** for in-SPA toast notifications.
- Use **vue-sweetalert2** for confirmation dialogs (destructive actions).

### Pagination
- Use **laravel-vue-pagination** component (`<vue-pagination>`) for paginated API responses.

### Date Formatting
- Use **Moment.js** for all date/time formatting.

### Animations
- Use **GSAP** for complex programmatic animations.
- Use Tailwind's `animate-*` classes for CSS-only micro-animations.

### Vue Router
Config is in `resources/js/router/`. Use named routes and the `<router-view>` component.

---

## 8. Routing

### Route Files

| File | Prefix | Middleware | Purpose |
|---|---|---|---|
| `routes/web.php` | `/` | `web` | Public pages, frontend |
| `routes/portal.php` | `/portal` | `auth`, `web` | Admin dashboard |
| `routes/api.php` | `/api` | `api`, `sanctum:stateful` | REST API |
| `routes/sitemap.php` | `/sitemap` | `web` | SEO sitemaps |

### Naming Convention
- Web: `home`, `blog.index`, `blog.show`
- Portal: `portal.dashboard`, `portal.users.index`
- API: no names needed; use clear URI paths

### Route Resource Pattern
```php
// portal.php
Route::resource('categories', CategoryController::class)->names('portal.categories');
```

---

## 9. API Layer

### Authentication
- Protected routes use `auth:sanctum` middleware.
- Token-based for mobile/third-party clients.
- Session/cookie-based for SPA (via `EnsureFrontendRequestsAreStateful`).

### API Resources
- Transform Eloquent models using `App\Http\Resources\*`.
- Always use resources; never return raw model instances.

### Response Format
```json
{
  "status": true,
  "message": "Success",
  "data": { ... }
}
```

For collections:
```json
{
  "status": true,
  "data": [ ... ],
  "meta": { "current_page": 1, "total": 100, ... }
}
```

### API Versioning
No versioning prefix currently. If adding a v2 API, use prefix `/api/v2/`.

---

## 10. Database & Migrations

### Conventions
- Use `snake_case` for table and column names.
- Every table should have `id`, `created_at`, `updated_at` (Eloquent timestamps).
- Soft deletes (`deleted_at`) where appropriate.
- Foreign keys must have index constraints.

### Running Migrations
```bash
php artisan migrate
php artisan migrate:fresh --seed   # Dev only — resets DB
```

### Factories & Seeders
- Factories: `database/factories/`
- Seeders: `database/seeders/`

---

## 11. Development Commands

### Starting Dev Server
```bash
# Full stack (server + queue + vite)
composer dev

# Or individually:
php artisan serve
npm run dev
php artisan queue:listen --tries=1
```

### Common Artisan Commands
```bash
# Clear all caches
php artisan optimize:clear

# Generate app key
php artisan key:generate

# Storage symlink
php artisan storage:link

# Run queue worker
php artisan queue:work

# Generate IDE helpers (if installed)
php artisan ide-helper:generate
php artisan ide-helper:models
```

### Asset Building
```bash
npm run dev      # Development with HMR
npm run build    # Production build
```

### Code Formatting
```bash
./vendor/bin/pint            # Format PHP (Laravel Pint)
./vendor/bin/pint --dirty    # Format only changed files
```

---

## 12. Code Style & Linting

### PHP
- Follow **PSR-12** code style.
- Use **Laravel Pint** (`./vendor/bin/pint`) for auto-formatting.
- Config is in `.editorconfig` and Pint uses Laravel preset by default.

### Blade
- Use `.bladeformatterrc` for Blade formatting rules.
- Keep logic minimal in Blade templates — delegate to controllers/services.

### JavaScript / Vue
- Use **ES Modules** (`"type": "module"` in `package.json`).
- Use `<script setup>` syntax for all new Vue components (Composition API).
- Use `const` over `let`; avoid `var`.

### Tailwind
- Group utility classes: layout → spacing → typography → colors → effects.
- Use `@apply` sparingly and only in `app.css @layer components`.

---

## 13. Common Patterns

### Portal CRUD Controller Pattern

```php
namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\SomeModel;
use Illuminate\Http\Request;

class SomeController extends Controller
{
    public function index()
    {
        $items = SomeModel::latest()->paginate(15);
        return view('backend.common.some_model.index', compact('items'));
    }

    public function create()
    {
        return view('backend.common.some_model.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([...]);
        SomeModel::create($validated);
        toastr()->success('Created successfully.');
        return redirect()->route('portal.some_models.index');
    }

    public function edit(SomeModel $someModel)
    {
        return view('backend.common.some_model.edit', compact('someModel'));
    }

    public function update(Request $request, SomeModel $someModel)
    {
        $validated = $request->validate([...]);
        $someModel->update($validated);
        toastr()->success('Updated successfully.');
        return redirect()->route('portal.some_models.index');
    }

    public function destroy(SomeModel $someModel)
    {
        $someModel->delete();
        toastr()->success('Deleted successfully.');
        return back();
    }
}
```

### API Controller Pattern

```php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SomeModelResource;
use App\Models\SomeModel;
use Illuminate\Http\Request;

class SomeController extends Controller
{
    public function index()
    {
        return SomeModelResource::collection(
            SomeModel::latest()->paginate(15)
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([...]);
        $item = SomeModel::create($data);
        return response()->json([
            'status'  => true,
            'message' => 'Created successfully.',
            'data'    => new SomeModelResource($item),
        ], 201);
    }
}
```

### Blade Blade + Tailwind Card Component Pattern

```blade
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-md hover:shadow-glow transition-all duration-300 p-6">
    <h3 class="font-display text-xl font-semibold text-gray-900 dark:text-white mb-2">
        {{ $title }}
    </h3>
    <p class="font-body text-sm text-gray-600 dark:text-gray-300">
        {{ $description }}
    </p>
</div>
```

### Vue + Tailwind Component Pattern

```vue
<script setup>
import { ref } from 'vue'
defineProps({ title: String })
const isOpen = ref(false)
</script>

<template>
  <div class="rounded-xl bg-white dark:bg-gray-800 shadow-glow-sm p-6 transition-all duration-300 hover:shadow-glow">
    <h2 class="font-display text-2xl font-bold text-primary-600 dark:text-primary-400">
      {{ title }}
    </h2>
  </div>
</template>
```

---

## 14. Do's and Don'ts

### ✅ Do

- **Do** put new Portal controllers in `app/Http/Controllers/Portal/`.
- **Do** put new API controllers in `app/Http/Controllers/Api/`.
- **Do** use Tailwind custom tokens (`primary-500`, `font-display`) from `tailwind.config.js`.
- **Do** use `animate-*` custom animation classes for micro-animations.
- **Do** use `dark:` variants for all color/background classes.
- **Do** return `toastr()` flash messages in portal controllers.
- **Do** use `spatie/laravel-permission` for all access control.
- **Do** use Vue `<script setup>` + Composition API for new Vue components.
- **Do** use Pinia stores for shared state in Vue.
- **Do** use `vform` for all Vue form submissions.
- **Do** validate all incoming requests in controllers before touching models.
- **Do** use `php artisan make:migration` for all schema changes — never alter DB directly.
- **Do** run `composer dev` to start all services together.

### ❌ Don't

- **Don't** put business logic directly in controllers — use `app/Service/` classes.
- **Don't** use hardcoded hex colors in Blade or Vue — use Tailwind tokens.
- **Don't** use `@tailwind` directives in `app.css` (Tailwind v4 uses `@import "tailwindcss"` or Vite plugin).
- **Don't** return raw Eloquent models from API endpoints — always use API Resources.
- **Don't** add inline `style=""` attributes if a Tailwind utility exists.
- **Don't** use the Options API for new Vue components — use Composition API (`<script setup>`).
- **Don't** hardcode user IDs or role strings — use permission names.
- **Don't** run `migrate:fresh` on any environment other than local dev.
- **Don't** commit `.env` files or secrets to version control.
- **Don't** add new dependencies without checking if an existing package already covers the use case.

---

## 📝 Notes for Agents

- When asked to add a new feature, **always identify which layer** (frontend, portal, API) it belongs to before writing code.
- When creating Blade views, **always use the Tailwind design tokens** and dark mode variants.
- When editing Vue components, **use `<script setup>` + Composition API**.
- Always run `php artisan optimize:clear` after changing config or adding service providers.
- When adding migrations, make sure to include rollback logic in the `down()` method.
- When adding images, use `intervention/image-laravel` for resize/optimization before storage.
