# Análisis de Gestión de Usuarios - Proyecto Legacy

## Resumen Ejecutivo

Análisis del proyecto legacy (`Coderic/reservas`) para mejorar la gestión de usuarios en el panel de operador actual.

## Características Destacadas del Legacy

### 1. **UserResource en Panel "Gestion"**

**Ubicación:** `/gestion/users`

**Características principales:**

#### Tabla de Usuarios (`UsersTable`)
- **Avatar circular** (`ImageColumn`) - Foto de perfil visible en la tabla
- **Columna de teléfono** (`phone`) - Información de contacto
- **Toggle de estado** (`status`) - Activar/desactivar usuarios fácilmente
- **Rol como badge** - Visual con colores según el enum
- **Acciones como iconos** - View (info), Edit, Delete como icon buttons
- **Badge de conteo** en navegación - Muestra total de usuarios

#### Formulario de Usuario (`UserForm`)
- **Layout Split** - Dos secciones lado a lado:
  - Izquierda: Datos principales (nombre, email, teléfono, contraseña, rol)
  - Derecha: Avatar y estado
- **ToggleButtons para rol** - Interfaz visual con botones agrupados en lugar de Select
- **FileUpload con editor de imagen** - Para avatar con preview
- **Password condicional** - Solo requerido en creación, opcional en edición
- **Helper text** - Advertencia sobre cambios de credenciales

#### Páginas Adicionales
- **ViewUser** - Página de visualización detallada (no solo edición)
- **Tabs en ListUsers** - Filtrado por rol con badges:
  - Todos
  - Recursos (Professional)
  - Operadores (Assistant)
  - Administradores (Administrator)

### 2. **Modelo User Mejorado**

**Campos adicionales:**
- `avatar_url` - URL de foto de perfil
- `phone` - Teléfono de contacto
- `status` - Boolean para activar/desactivar

**Características:**
- Implementa `HasAvatar` de Filament
- `getFilamentAvatarUrl()` - Método para obtener avatar
- `canAccessPanel()` - Control de acceso por panel y estado
- Activity Log integrado (`LogsActivity`)

### 3. **Enum Roles vs UserRole**

**Legacy usa `Roles` (int enum):**
- `Administrator = 1`
- `Assistant = 2`
- `Professional = 3`

**Nuestro proyecto usa `UserRole` (string enum):**
- `CLIENT = 'client'`
- `STAFF = 'staff'`
- `OPERATOR = 'operator'`
- `ADMIN = 'admin'`
- `SUPERUSER = 'superuser'`

### 4. **Sistema de Permisos**

El legacy tiene un sistema de permisos (`Perm`) que se crea automáticamente cuando se crea un usuario `Assistant`:
- Permisos por recurso (Agreement, Booking, Eps, Client, Perm, Program, User)
- Se gestionan automáticamente en `booted()` del modelo

## Recomendaciones para Mejorar Nuestro Panel de Operador

### 1. **Mejorar UserResource en Panel Operator**

**Agregar al OperatorPanel:**
- Crear `UserResource` en `app/Filament/Operator/Resources/Users/`
- Solo ADMIN puede gestionar usuarios (OPERATOR solo ve)

**Mejoras visuales:**
- Agregar columna de avatar (si implementamos avatar_url)
- Agregar columna de teléfono
- Agregar toggle de estado
- Usar `ToggleButtons` para selección de rol (más visual)
- Agregar página `ViewUser` para ver detalles

### 2. **Tabs por Rol en ListUsers**

```php
public function getTabs(): array
{
    return [
        'all' => Tab::make('Todos')
            ->badge(User::count()),
        'staff' => Tab::make('Recursos')
            ->badge(User::where('role', UserRole::STAFF)->count())
            ->icon(UserRole::STAFF->getIcon())
            ->modifyQueryUsing(fn (Builder $query) =>
                $query->where('role', UserRole::STAFF)),
        'operator' => Tab::make('Operadores')
            ->badge(User::where('role', UserRole::OPERATOR)->count())
            ->icon(UserRole::OPERATOR->getIcon())
            ->modifyQueryUsing(fn (Builder $query) =>
                $query->where('role', UserRole::OPERATOR)),
        'admin' => Tab::make('Administradores')
            ->badge(User::where('role', UserRole::ADMIN)->count())
            ->icon(UserRole::ADMIN->getIcon())
            ->modifyQueryUsing(fn (Builder $query) =>
                $query->where('role', UserRole::ADMIN)),
    ];
}
```

### 3. **Formulario Mejorado con Split Layout**

```php
Forms\Components\Split::make([
    Forms\Components\Section::make([
        // Datos principales
    ]),
    Forms\Components\Section::make([
        // Avatar y estado
    ])->grow(false),
])->columnSpanFull()
```

### 4. **ToggleButtons para Rol**

```php
Forms\Components\ToggleButtons::make('role')
    ->label('Rol')
    ->options(UserRole::class)
    ->grouped()
    ->required()
    ->helperText('Advertencia: Cambiar el rol afectará los permisos del usuario')
    ->live(),
```

### 5. **Agregar Campos al Modelo User**

Considerar agregar:
- `phone` (string, nullable)
- `status` (boolean, default true)
- `avatar_url` (string, nullable)

### 6. **Acciones Mejoradas en Tabla**

```php
->actions([
    Tables\Actions\ViewAction::make()->iconButton()->color('info'),
    Tables\Actions\EditAction::make()->iconButton(),
    Tables\Actions\DeleteAction::make()->iconButton(),
])
```

## Diferencias Clave

| Característica | Legacy | Nuestro Proyecto |
|---------------|--------|------------------|
| Panel | `/gestion` | `/operator` |
| Filament | 3.2 | 5.x |
| Enum Roles | `Roles` (int) | `UserRole` (string) |
| Avatar | ✅ Sí | ❌ No |
| Teléfono | ✅ Sí | ❌ No |
| Estado | ✅ Sí | ❌ No |
| Tabs por Rol | ✅ Sí | ❌ No |
| ViewUser Page | ✅ Sí | ❌ No |
| ToggleButtons | ✅ Sí | ❌ No (usa Select) |
| Split Layout | ✅ Sí | ❌ No |

## Próximos Pasos

1. Crear `UserResource` en el panel Operator
2. Implementar tabs por rol en ListUsers
3. Mejorar formulario con Split layout y ToggleButtons
4. Agregar campos opcionales (phone, status, avatar_url)
5. Agregar página ViewUser
6. Mejorar acciones de tabla con icon buttons
