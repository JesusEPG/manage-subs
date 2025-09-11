# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Architecture Overview

This is a subscription management application built with Laravel 12 + Vue.js 3 + Inertia.js + Vuetify. The application manages both credit-based services (tennis classes, therapy sessions) and time-based subscriptions (gym memberships, streaming services).

**Key Technology Stack:**
- Backend: Laravel 12+ with MySQL
- Frontend: Vue.js 3 with Composition API
- SPA Bridge: Inertia.js (no separate API needed)
- UI: Vuetify 3 + Tailwind CSS hybrid approach
- Auth: Laravel Breeze with Inertia integration
- Build: Vite with Laravel plugin

## Development Commands

**Backend Development:**
```bash
php artisan serve                    # Development server (port 8000)
php artisan migrate                  # Run database migrations
php artisan migrate:fresh --seed     # Fresh migrations with seeders
php artisan tinker                   # Interactive Laravel shell
php artisan test                     # Run PHPUnit tests
```

**Frontend Development:**
```bash
npm run dev          # Vite dev server with HMR
npm run build        # Production build
npm run preview      # Preview production build
```

**Integrated Development:**
```bash
composer dev         # Concurrent Laravel + Vite + Queue + Logs
composer test        # Clear config cache + run tests
```

**Database:**
- Uses MySQL in production/development
- SQLite in-memory for testing
- All queries are user-scoped for multi-tenancy

## Domain Model & Architecture

### Subscription Types
The application handles two distinct subscription models:

**Credit-Based Services:**
- Purchase a set number of credits (e.g., 8 tennis classes)
- Track credits used vs remaining
- Optional expiration dates
- Usage logged per credit consumed

**Time-Based Services:**  
- Period-based access (monthly gym membership)
- Start/end dates with auto-renewal options
- Status tracking (active, expired, paused)

### Core Database Structure
```
users (Laravel Breeze auth)
├── categories (Fitness, Health, Education)
│   └── services (Tennis, Gym, Therapy)
│       ├── payments (payment records)
│       ├── credit_subscriptions (8 tennis classes)
│       ├── time_subscriptions (monthly periods)
│       └── usage_logs (credit consumption tracking)
```

### Model Relationships
- All models belong to users (multi-tenant isolation)
- Categories soft-constrain service deletion
- Services can have multiple payment/subscription records
- Credit subscriptions track usage via logs
- Rich helper methods on models (isActive(), useCredits(), etc.)

## Vue.js Component Architecture

**Component Structure:**
- `Pages/` - Inertia.js route components
- `Components/` - Reusable Vue components  
- `Layouts/` - Layout wrappers (Auth, Guest)

**Vue Pattern:**
- Composition API with `<script setup>` 
- Props via Inertia page data
- Forms handled by Inertia form helpers
- No client-side routing (server-side via Laravel)

**Component Order Convention:**
```vue
<script setup>
// Component logic
</script>

<template>
// Component template
</template>

<style scoped>
// Component styles
</style>
```

## UI Framework Strategy

**Hybrid Approach:**
- **Vuetify** for complex components (forms, tables, dialogs)
- **Tailwind CSS** for utility classes and layout
- Material Design consistency via Vuetify theme
- Responsive design built into Vuetify grid

**Vuetify Integration:**
- Configured with light theme by default
- MDI icons imported globally
- Works alongside Tailwind without conflicts

## Inertia.js Patterns

**Data Flow:**
- Server renders Vue components with props
- No separate API - Laravel controllers return Inertia responses
- Client-side navigation feels like SPA
- Form submissions handled server-side with validation

**Route Handling:**
```php
// Laravel Controller
return Inertia::render('Dashboard', [
    'services' => $user->services()->with('category')->get()
]);
```

```vue
<!-- Vue Component -->
<script setup>
defineProps({
    services: Array
})
</script>
```

## Authentication & Security

- Laravel Breeze provides complete auth flow
- All routes protected by auth middleware
- User data isolated via Eloquent relationships  
- CSRF protection enabled by default
- Access `localhost:8000` (not `localhost:5173`)

## Testing Approach

**Test Structure:**
- PHPUnit with SQLite in-memory database
- Feature tests for HTTP workflows
- Unit tests for model business logic
- Authentication tests from Laravel Breeze

**Running Tests:**
```bash
php artisan test                     # All tests
php artisan test --filter=ModelTest # Specific test
```

## Development Workflow

**Typical Development Pattern:**
1. Create/modify migrations for schema changes
2. Update Eloquent models with relationships
3. Build Laravel controllers with Inertia responses
4. Create Vue.js pages and components
5. Style with Vuetify components + Tailwind utilities
6. Test via PHPUnit and browser testing

**Hot Reloading:**
- Vite provides HMR for Vue components
- Laravel routes require server restart
- Database changes need migration runs

## Key Business Logic

**Service Management:**
- Services are categorized and belong to users
- Payment records track financial transactions
- Subscriptions link payments to usage periods
- Status tracking across all subscription types

**Credit Usage Tracking:**
- Credit subscriptions have helper methods: `useCredits(int $amount)`
- Usage logs record when/how credits are consumed
- Automatic status updates (active → depleted → expired)

**Multi-Tenancy:**
- All data scoped by `user_id` foreign keys
- No shared data between users
- Query scoping handled by Eloquent relationships

## Current Implementation Status

**✅ Completed Infrastructure:**
- Full tech stack setup and configuration
- Complete database schema with migrations  
- Eloquent models with relationships and helpers
- Authentication system (register/login/logout)
- Build pipeline with Vite + Laravel integration

**🚧 Next Development Priorities:**
- Subscription management controllers and routes
- Vue.js components for service/payment management
- Dashboard with usage analytics and spending insights
- Form validation and error handling
- Authorization policies for data access control