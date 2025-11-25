# Role-Based Redirection System

This document explains how the role-based redirection system works in the WRITERS application.

## Overview

After login, users are automatically redirected to different dashboards based on their assigned roles:
- **Admin users** → `/admin/dashboard`
- **Client users** → `/client/dashboard`
- **Consultant users** → `/consultant/dashboard`
- **Users without specific roles** → `/dashboard` (fallback)

## Backend Implementation

### 1. Authentication Controller (`AuthenticatedSessionController.php`)

The `store` method in the authentication controller handles role-based redirection after successful login:

```php
public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();
    $request->session()->regenerate();

    $user = Auth::user();
    
    // Redirect based on user role
    if ($user->hasRole('Admin')) {
        return redirect()->intended(route('admin.dashboard', absolute: false));
    } elseif ($user->hasRole('Client')) {
        return redirect()->intended(route('client.dashboard', absolute: false));
    } elseif ($user->hasRole('Consultant')) {
        return redirect()->intended(route('consultant.dashboard', absolute: false));
    } else {
        // Default fallback to general dashboard
        return redirect()->intended(route('dashboard', absolute: false));
    }
}
```

### 2. Middleware

#### CheckRole Middleware
- **File**: `app/Http/Middleware/CheckRole.php`
- **Purpose**: Verifies that users have the required role to access specific routes
- **Usage**: Applied to role-specific routes

#### RedirectIfUnauthorized Middleware
- **File**: `app/Http/Middleware/RedirectIfUnauthorized.php`
- **Purpose**: Redirects users to appropriate dashboards if they try to access unauthorized areas
- **Usage**: Provides graceful fallback for unauthorized access attempts

### 3. Routes

Role-based routes are protected with appropriate middleware:

```php
// Admin dashboard
Route::get('admin/dashboard', function () {
    return Inertia::render('AdminDashboard');
})->middleware(['auth', 'verified', 'role:Admin', 'redirect.unauthorized'])->name('admin.dashboard');

// Client dashboard
Route::get('client/dashboard', function () {
    return Inertia::render('ClientDashboard');
})->middleware(['auth', 'verified', 'role:Client', 'redirect.unauthorized'])->name('client.dashboard');

// Consultant dashboard
Route::get('consultant/dashboard', function () {
    return Inertia::render('ConsultantDashboard');
})->middleware(['auth', 'verified', 'role:Consultant', 'redirect.unauthorized'])->name('consultant.dashboard');
```

## Frontend Implementation

### 1. Role-Based Navigation

The navigation components (`AppHeader.vue` and `AppSidebar.vue`) dynamically show different menu items based on user roles:

- **Admin users** see: Admin Dashboard, User Management, Roles and Permissions
- **Client users** see: Client Dashboard
- **Consultant users** see: Consultant Dashboard
- **Other users** see: General Dashboard

### 2. useAuth Composable

A reusable composable (`resources/js/composables/useAuth.ts`) provides role-checking utilities:

```typescript
export function useAuth() {
    const hasRole = (role: string) => {
        return auth.value.user?.roles?.some((userRole: any) => userRole.name === role) || false;
    };

    const isAdmin = () => hasRole('Admin');
    const isClient = () => hasRole('Client');
    const isConsultant = () => hasRole('Consultant');

    const getDashboardRoute = () => {
        if (isAdmin()) return '/admin/dashboard';
        if (isClient()) return '/client/dashboard';
        if (isConsultant()) return '/consultant/dashboard';
        return '/dashboard';
    };

    return { auth, hasRole, isAdmin, isClient, isConsultant, getDashboardRoute };
}
```

### 3. User Data

User roles are included in the shared Inertia data via the `HandleInertiaRequests` middleware:

```php
'auth' => [
    'user' => $user ? [
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'avatar' => $user->avatar,
        'email_verified_at' => $user->email_verified_at,
        'created_at' => $user->created_at,
        'updated_at' => $user->updated_at,
        'roles' => $user->roles, // Roles are included here
    ] : null,
],
```

## Security Features

1. **Server-side role verification**: All role checks are performed on the backend
2. **Middleware protection**: Routes are protected with role-specific middleware
3. **Graceful fallbacks**: Unauthorized access attempts are redirected to appropriate dashboards
4. **Session security**: Proper session regeneration after login

## Default Users

The system includes default test users (created via `RoleSeeder`):

- **Admin User**: `admin@writers.com` / `password`
- **Client User**: `client@writers.com` / `password`

## Testing the System

1. Run the database seeder: `php artisan db:seed`
2. Login with admin credentials → Should redirect to `/admin/dashboard`
3. Login with client credentials → Should redirect to `/client/dashboard`
4. Try accessing unauthorized routes → Should redirect to appropriate dashboard

## Dashboard Pages

- **AdminDashboard.vue**: Administrative interface with user management, role management, and analytics
- **ClientDashboard.vue**: Client interface with services, consultations, and profile management
- **Dashboard.vue**: General dashboard for users without specific roles 