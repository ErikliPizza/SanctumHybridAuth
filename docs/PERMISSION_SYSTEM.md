# permission system

## Scope

This document describes the current custom **Permission System** setup after removing Spatie Permission.

Covered topics:

- Database schema
- Model/trait behavior
- `can:` middleware integration
- Cache strategy and invalidation
- API endpoints and command usage

---

## Design Summary

The project uses a **direct user-permission** model:

- No roles
- No polymorphic `model_has_permissions`
- Permissions are assigned directly to users via `user_permissions`

Authorization paths:

- Route-level checks: `middleware('can:view users')`
- Manual checks in code: `$user->checkPermissionTo('manage permissions')`

Both paths resolve to the same underlying permission list.

---

## Database Schema

Source migration:

- `database/migrations/0001_01_01_000006_create_permission_tables.php`
- `database/migrations/0001_01_01_000005_1_create_roles_table.php`

### 1) `roles`

Stores role groupings used to classify permissions (replaces the former string `category` on permissions).

Columns:

- `id` (bigint unsigned, PK)
- `name` (varchar, unique, not null)
- `description` (varchar, nullable)
- `created_at`, `updated_at`

### 2) `permissions`

Stores permission definitions.

Columns:

- `id` (bigint unsigned, PK)
- `name` (varchar, unique, not null)
- `description` (varchar, nullable)
- `action` (varchar, nullable)
- `role_id` (bigint unsigned, FK → `roles.id`, nullable, null on delete)
- `created_at`, `updated_at`

### 3) `user_permissions`

Pivot table for direct assignments.

Columns:

- `id` (bigint unsigned, PK)
- `user_id` (bigint unsigned, FK, not null)
- `permission_id` (bigint unsigned, FK, not null)
- `created_at`, `updated_at`

Constraints and indexes:

- Foreign key: `user_id -> users.id` (cascade delete)
- Foreign key: `permission_id -> permissions.id` (cascade delete)
- Unique: (`user_id`, `permission_id`)

---

## Core Code Map

- `app/Models/Permission.php`
- `app/Models/User.php` (`permissions()` relation)
- `app/Traits/HasPermissionOnlyChecks.php`
- `app/Providers/AppServiceProvider.php` (`Gate::before`)
- `app/Services/PermissionService.php`
- `app/Console/Commands/SyncPermissionsCommand.php`
- `routes/api/v1/permissions.php`

---

## Request Authorization Flow

### A) Route-level (`can:*`)

Example:

- `middleware('can:view users')`

Flow:

1. Laravel evaluates `can:view users`
2. `Gate::before` in `AppServiceProvider` runs first
3. It calls `$user->hasPermissionTo($ability)`
4. Trait resolves permission from cached user permission names
5. Access granted/denied

### B) Service/request-level checks

Example:

- `$user->checkPermissionTo('manage permissions')`

Flow:

1. Input permission is normalized (enum/string support)
2. User permission names are loaded from cache or DB
3. Membership check is performed

---

## Cache Strategy

Implemented in `HasPermissionOnlyChecks`:

- Cache key format: `user_permissions:{userId}`
- TTL: `3600` seconds
- Cached value: collection of permission names

### Read path

- `getPermissionNames()` uses `Cache::remember(...)`
- `hasPermissionTo()` / `checkPermissionTo()` consume this list

### Invalidation path

Cache is explicitly cleared after permission mutations:

- `PermissionService::assignPermissionsToUser()`
- `PermissionService::syncUserPermissions()`
- `PermissionService::destroy()` (for affected users)
- `UserService` when syncing user permissions
- `PermissionsSeeder` (delegates to `permissions:sync`)
- `permissions:sync` command

Rule: every write path touching user-permission mapping must call `forgetPermissionCache()`.

---

## API Endpoints

Defined in `routes/api/v1/permissions.php`:

- `GET /api/v1/permissions`
- `POST /api/v1/permissions`
- `GET /api/v1/permissions/{permission}`
- `PUT|PATCH /api/v1/permissions/{permission}`
- `DELETE /api/v1/permissions/{permission}`
- `POST /api/v1/permissions/assign-user`
- `POST /api/v1/permissions/sync-user`
- `GET /api/v1/permissions/user/{userId}`

All are protected by:

- `can:manage permissions`

---

## Sync Command

Command:

- `php artisan permissions:sync`

Behavior:

- Upserts the predefined permission list
- Clears permission caches for all users
- Runs `optimize:clear`

The command acts as the single source for default permission definitions.

---

## Usage Guidelines

- Add new permission definitions inside `SyncPermissionsCommand::$permissions`
- Run `php artisan permissions:sync` after updates
- Use route middleware for endpoint protection:
  - `->middleware('can:view x')`
- Use explicit checks in domain logic when needed:
  - `$user->checkPermissionTo('permission name')`

---

## Non-Goals (Current Setup)

Out of scope by design:

- Role-based access control
- Permission inheritance via roles
- Team/tenant-scoped permission partitions
- Wildcard permissions

If those become requirements later, they should be introduced as a separate design phase.
