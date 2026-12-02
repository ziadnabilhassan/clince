# Project Rules & Coding Standards

This document defines the professional structure and best practices for this Laravel project (Medical Clinic System).

---

## 1. General Rules

### Model Rules
- Always use `$fillable` (never `$guarded`)
- Define all relationships clearly
- Use proper `$casts` as possible
- Use Local Query Scopes when needed
- Keep models clean and focused on data layer only

### Controller Rules
- Keep controllers as thin as possible
- Controllers should only handle HTTP flow
- No database queries or complex logic inside controllers
- Use dependency injection

### Validation Rules
- Always use Form Request classes for validation
- Never write validation logic directly in controllers
- Keep validation rules organized in Request files


## 2. Service Class

### Use Service Classes to separate the business logic and database queries from controllers

- All major business logic must be placed inside Service classes
- One service class per main feature/entity when possible
- Services handle communication between Controller and Models
- Controllers should only call services and return responses

## 3. Event-Driven Architecture

### Use Laravel Events & Listeners for decoupled and callback operations 

- Use events for actions that have side effects
- Keep main flow clean and trigger events for secondary actions

## 4. Enum Strategy

### Use Enums for all fixed status values and predefined options

- Create Enum classes for all status fields and fixed options
- Use Enums in:
  - Model casts
  - Form Requests (validation)
  - Services and Controllers
  - API Resources


## 5. Pagination Strategy

### Use consistent pagination across the project

- Always use Laravel’s `paginate()` method for big listing endpoints
- Accept `per_page` parameter from the request
- Set a reasonable default value (30)
- Allow the client to control the number of items per page via `per_page`

## 6. Naming Conventions

- Models: camelCase
- Tables: snake_case
- Methods: camelCase
- Variables: camelCase
- Enums: UPPER_CASE

## 7. Git & Commit Standards

- Use clear commit messages
- Example: `feat: add patient registration service`
- `fix:`, `refactor:`, ...
