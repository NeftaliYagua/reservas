---
name: Sistema de Reservas Simplificado con IA
overview: Crear sistema Laravel monolítico enfocado únicamente en reservas (Recurso Final + Servicio), con API Swagger para integración de IA. Los recursos unifican canchas (físicos) y entrenadores (humanos). Los servicios unifican clases y reservas estándar - ambos tienen duración y precio. El recurso está limitado por disponibilidad, el servicio está limitado por duración y precio.
todos: []
isProject: false
---

# Plan: Sistema de Reservas Simplificado con Integración de IA

## Análisis y Simplificación del Sistema

### Visión del Producto: PaaS Multi-Tenant Genérico

**Objetivo**: Crear un sistema de reservas genérico que funcione para múltiples casos de uso:

- Peluquerías y salones de belleza
- Consultorios médicos y odontológicos
- Veterinarios
- Entrenadores de gym y personal trainers
- Canchas deportivas (caso original)
- Cualquier negocio basado en reservas de tiempo

**Modelo de Negocio**: Producto como Servicio (PaaS) en Heroku

- Cada cliente (tenant) despliega su propia instancia
- Setup rápido ("abre fácil") - configuración en minutos
- Multi-tenant con aislamiento de datos por tenant_id
- Arquitectura genérica y extensible

### Concepto del Sistema

El sistema se enfoca únicamente en **reservas** basadas en dos entidades principales:

1. **Recurso Final** (Resource)

   - Limitado por **disponibilidad**
   - Puede ser:
     - **Recurso Físico**: Cancha, sala, espacio físico (antes `court`)
     - **Recurso Humano**: Entrenador, instructor, profesional (antes `trainer`)
   - Ambos tipos tienen períodos disponibles/no disponibles
   - Se diferencian por `resource_type`

2. **Servicio** (Service)

   - Limitado por **duración** (tiempo de prestación) y **precio**
   - Define el lapso de tiempo que ocupa en la agenda
   - **Unifica**:
     - **Clases** (antes `class`) - Entrenamientos grupales, clases de entrenamiento
     - **Reservas estándar** (usar cancha para jugar) - Uso básico de recurso
   - Todos los servicios tienen `duration` (en minutos) y `price`
   - Puede estar asociado a un tipo de recurso específico (opcional)
   - Ejemplos de servicios:
     - "Usar Cancha" (reserva estándar) - 60 min, $50.000
     - "Clase de Entrenamiento Personal" - 45 min, $80.000
     - "Clase Grupal de Yoga" - 60 min, $30.000

3. **Reserva** (Reservation)

   - Conecta Recurso + Servicio en un tiempo específico
   - Se gestiona a través de una **Agenda** (calendario)
   - Valida disponibilidad del recurso y duración del servicio
   - Funciona igual para recursos físicos (canchas) y humanos (entrenadores)

4. **IA como Asistente/Intermediario**

   - La IA actúa entre el Usuario Final y la Agenda
   - Permite a usuarios reservar a través de la IA
   - Requiere API con Swagger para integración

### Modelo de Datos Simplificado (PaaS - Instancia Única)

**IMPORTANTE: Arquitectura PaaS (No Multi-Tenant)**

- Cada despliegue es una instancia independiente para un cliente
- NO hay `tenant_id` en las tablas (cada base de datos es de un solo cliente)
- Cada cliente tiene su propia base de datos y aplicación
- Setup rápido: después del despliegue, el cliente configura su negocio en minutos

**Entidades Core (Mantener):**

- `user` - Usuarios del sistema (Laravel Auth)
  - Los entrenadores/peluqueros/doctores son usuarios que también pueden ser recursos
  - Campo `role` (ENUM o relación con tabla `roles`): `client`, `staff`, `operator`, `admin`, `superuser`
  - **Nota**: Solo puede haber un usuario con rol `superuser` (único)
- `location` - **NUEVO**: Ubicaciones/Sucursales del negocio
  - `name`, `address`, `timezone`, `is_active`
  - Permite múltiples sucursales por cliente (peluquerías, clínicas con varias sedes)
  - Un cliente puede tener una o múltiples ubicaciones
- `client` - Perfil de cliente (opcional, puede simplificarse)
  - `user_id` (nullable), `phone`, `email`, `notes`
- `resource` - Recurso Final con disponibilidad
  - `location_id` (nullable) - Puede estar en una ubicación específica
  - **Unifica**: Canchas (antes `court`) + Entrenadores (antes `trainer`) + Sillas de peluquería + Consultorios
  - Campo `type_id` diferencia el tipo (referencia a `resource_types`)
  - Campo `user_id` (nullable) - Si es recurso humano (entrenador, peluquero, doctor), referencia al usuario
  - Campo `capacity` (default: 1) - Para reservas grupales (clases, consultorios compartidos)
  - Campo `metadata` (JSON, nullable) - Campos personalizables usando KeyValue de Filament
- `resource_type` - Tipos de recurso
  - **TABLA** (editable por usuario) - El operador puede crear tipos de recursos
  - Ejemplos: "Cancha de Fútbol", "Cancha de Tenis", "Entrenador Personal", "Instructor de Yoga"
  - Campo `is_human` (boolean) - Distingue recursos físicos de humanos
- `service` - Servicio con duración y precio
  - `location_id` (nullable - puede ser específico de ubicación)
  - **TABLA** (editable por usuario) - El operador puede crear servicios
  - **Unifica**: Clases (antes `class`) + Reservas estándar (antes `reservation_type`) + Servicios de peluquería + Consultas médicas
  - Todos los servicios tienen `duration` (en minutos) y `price`
  - Campo `buffer_before` (minutos, default: 0) - Tiempo de preparación antes
  - Campo `buffer_after` (minutos, default: 0) - Tiempo de limpieza después
  - Campo `capacity` (default: 1) - Capacidad máxima (para clases grupales, consultorios compartidos)
  - Campo `max_advance_days` (días, nullable) - Límite de anticipación para reservar
  - Campo `min_advance_hours` (horas, default: 0) - Mínimo de anticipación
  - Puede tener `type_id` (opcional) para restringir a tipos específicos de recurso
  - Campo `metadata` (JSON, nullable) - Campos personalizables usando KeyValue de Filament
  - Ejemplos:
    - Servicio "Usar Cancha" (reserva estándar) - 60 min, $50.000
    - Servicio "Corte de Cabello" (peluquería) - 30 min, $25.000, buffer_after: 5
    - Servicio "Consulta Médica" (médico) - 20 min, $80.000, buffer_before: 5
    - Servicio "Clase Grupal Yoga" (antes clase) - 60 min, $30.000, capacity: 15
- `reservation` - Reserva que conecta recurso + servicio + tiempo
  - `location_id` (nullable)
  - Funciona igual para canchas, entrenadores, peluqueros, doctores, etc.
  - Campo `status` - **ENUM** (fijo del sistema) - Estados: pendiente, confirmada, cancelada, completada, no_show
  - Campo `client_count` (default: 1) - Para reservas grupales
  - Campo `metadata` (JSON, nullable) - Campos personalizables adicionales
  - Campo `recurring_rule_id` (nullable) - Si es parte de una serie recurrente
  - Campo `parent_reservation_id` (nullable) - Si es reschedule de otra reserva
  - Campo `timezone` - Zona horaria de la reserva (importante para multi-ubicación)
  - Campo `notes` (texto, nullable) - Notas adicionales
  - Campo `internal_notes` (texto, nullable) - Notas solo para staff
- `reservation_status` - **ELIMINAR TABLA** - Convertir a Enum PHP
- `schedule` - **NUEVO**: Horarios de trabajo de recursos/empleados
  - `resource_id`, `user_id` (nullable - si es horario de empleado)
  - `day_of_week` (0-6), `start_time`, `end_time`
  - `is_available` (boolean)
  - Permite horarios diferentes por día de la semana
- `schedule_exception` - **NUEVO**: Excepciones al horario (vacaciones, días libres, breaks)
  - `resource_id`, `user_id` (nullable)
  - `date` (fecha específica), `start_time`, `end_time`
  - `type` (ENUM: vacation, break, closure, custom)
  - `reason` (texto opcional)

**Entidades Nuevas (Características Genéricas):**

- `recurring_rule` - **NUEVO**: Reglas para citas recurrentes
  - `reservation_id` (nullable - si es plantilla)
  - `frequency` (ENUM: daily, weekly, monthly, yearly)
  - `interval` (cada X días/semanas/meses)
  - `end_date` (nullable) o `occurrences` (número de veces)
  - `days_of_week` (JSON array - para weekly: [1,3,5] = lunes, miércoles, viernes)
- `waitlist` - **NUEVO**: Lista de espera para slots ocupados
  - `resource_id`, `service_id`, `user_id` (cliente)
  - `preferred_start`, `preferred_end` (rango de tiempo deseado)
  - `notify_when_available` (boolean)
  - `status` (ENUM: pending, notified, booked, cancelled)
- `cancellation_policy` - **NUEVO**: Políticas de cancelación configurables
  - `service_id` (nullable - puede ser por servicio o global)
  - `notice` (horas mínimas de anticipación)
  - `refund_percentage` (porcentaje de reembolso)
  - `fee_amount` (monto de penalización, nullable)
  - `is_active`
- `reminder` - **NUEVO**: Configuración de recordatorios automáticos
  - `service_id` (nullable)
  - `type` (ENUM: email, sms, push)
  - `timing` (JSON: { "unit": "hours", "value": 24 } - 24 horas antes)
  - `template` (texto del mensaje con variables)
  - `is_active`
- **ELIMINAR tablas `custom_field` y `custom_field_value`**
  - En su lugar, usar campo `metadata` (JSON) en `resource`, `service`, y `reservation`
  - Usar componente KeyValue de Filament para editar metadatos directamente en formularios
  - Permite campos personalizables sin necesidad de tablas adicionales

**Entidades a Eliminar:**

- `class`, `enrollment` - **Convertir a servicios**: Las clases ahora son servicios con duración y precio
- `reservation_type` - **Convertir a servicios**: Las reservas estándar ahora son servicios
- `tariff`, `tariff_class` - Simplificar a precio en servicio (ya no necesario)
- `document_type` - Eliminar si no es necesario

**Nota importante:**

- No hay diferencia entre "clase" y "reserva estándar" - ambos son **servicios**
- Un servicio puede ser "Usar Cancha" (reserva estándar) o "Clase de Entrenamiento" (antes clase)
- Todos se gestionan igual: tienen duración y precio

**Entidades Opcionales:**

- `payment`, `payment_type` - Solo si se requiere procesar pagos para reservas
  - Si se implementa: `payment_type` sería **ENUM** (fijo: efectivo, tarjeta, transferencia)
- `client` - Simplificar o eliminar si no se necesita perfil extendido
- `document_type` - **ELIMINAR** (no necesario para sistema simplificado)

**Tipos como Enums (Fijos del Sistema):**

Todos los enums implementarán los contratos de Filament: `HasLabel`, `HasIcon`, `HasColor` para integración completa con Filament.

**Paquetes de Iconos Requeridos:**

- `codeat3/blade-carbon-icons` - Iconos Carbon
- `codeat3/blade-fontisto-icons` - Iconos Fontisto
- `codeat3/blade-pepicons` - Iconos Pepicons
- `codeat3/blade-simple-icons` - Iconos Simple Icons
- `codeat3/blade-grommet-icons` - Iconos Grommet
- `ryangjchandler/blade-tabler-icons` - Iconos Tabler
- `troccoli/blade-health-icons` - Iconos Health Icons
- `andreiio/blade-remix-icon` - Iconos Remix
- Heroicons (incluido en Filament)

**Implementación de Enums:**

- `ReservationStatus` (Enum PHP) - Estados fijos:
  - Implementa: `HasLabel`, `HasIcon`, `HasColor`
  - `PENDING` - Pendiente (Label: "Pendiente", Icon: `carbon-intent-request-create`, Color: `gray` / RGB: `#6B7280`)
  - `CONFIRMED` - Confirmada (Label: "Confirmada", Icon: `heroicon-m-check-circle`, Color: `primary` / RGB: `#3B82F6`)
  - `CANCELLED` - Cancelada (Label: "Cancelada", Icon: `heroicon-m-x-circle`, Color: `danger` / RGB: `#EF4444`)
  - `COMPLETED` - Completada (Label: "Completada", Icon: `heroicon-m-check-badge`, Color: `success` / RGB: `#10B981`)
  - `NO_SHOW` - Cliente no se presentó (Label: "No se presentó", Icon: `heroicon-m-hand-thumb-down`, Color: `warning` / RGB: `#F59E0B`)
  - `RESCHEDULED` - Reprogramada (Label: "Reprogramada", Icon: `heroicon-s-clock`, Color: `info` / RGB: `#06B6D4`)
  - Métodos auxiliares: `getRgbColor()`, `getRgbColors()`, `getLabels()`, `toArray()`

- `PaymentType` (Enum PHP, si se implementa pagos) - Tipos fijos:
  - Implementa: `HasLabel`, `HasIcon`, `HasColor`
  - `CASH` - Efectivo (Label: "Efectivo", Icon: `heroicon-m-banknotes`, Color: `success` / RGB: `#10B981`)
  - `CARD` - Tarjeta (Label: "Tarjeta", Icon: `heroicon-m-credit-card`, Color: `primary` / RGB: `#3B82F6`)
  - `TRANSFER` - Transferencia (Label: "Transferencia", Icon: `heroicon-m-arrow-right-circle`, Color: `info` / RGB: `#06B6D4`)
  - `ONLINE` - Pago en línea (Label: "Pago en línea", Icon: `heroicon-m-globe-alt`, Color: `warning` / RGB: `#F59E0B`)

- `RecurringFrequency` (Enum PHP) - Frecuencias de citas recurrentes:
  - Implementa: `HasLabel`, `HasIcon`, `HasColor`
  - `DAILY` - Diario (Label: "Diario", Icon: `heroicon-m-calendar-days`, Color: `primary` / RGB: `#3B82F6`)
  - `WEEKLY` - Semanal (Label: "Semanal", Icon: `heroicon-m-calendar`, Color: `info` / RGB: `#06B6D4`)
  - `MONTHLY` - Mensual (Label: "Mensual", Icon: `carbon-calendar`, Color: `success` / RGB: `#10B981`)
  - `YEARLY` - Anual (Label: "Anual", Icon: `carbon-calendar-heat-map`, Color: `warning` / RGB: `#F59E0B`)

- `ScheduleExceptionType` (Enum PHP) - Tipos de excepciones de horario:
  - Implementa: `HasLabel`, `HasIcon`, `HasColor`
  - `VACATION` - Vacaciones (Label: "Vacaciones", Icon: `heroicon-m-sun`, Color: `success` / RGB: `#10B981`)
  - `BREAK` - Descanso/break (Label: "Descanso", Icon: `heroicon-m-coffee`, Color: `info` / RGB: `#06B6D4`)
  - `CLOSURE` - Cierre del negocio (Label: "Cierre", Icon: `heroicon-m-lock-closed`, Color: `danger` / RGB: `#EF4444`)
  - `CUSTOM` - Personalizado (Label: "Personalizado", Icon: `heroicon-m-cog-6-tooth`, Color: `gray` / RGB: `#6B7280`)

- `ReminderType` (Enum PHP) - Tipos de recordatorio:
  - Implementa: `HasLabel`, `HasIcon`, `HasColor`
  - `EMAIL` - Email (Label: "Email", Icon: `heroicon-m-envelope`, Color: `primary` / RGB: `#3B82F6`)
  - `SMS` - SMS (Label: "SMS", Icon: `heroicon-m-chat-bubble-left-right`, Color: `info` / RGB: `#06B6D4`)
  - `PUSH` - Notificación push (Label: "Notificación Push", Icon: `heroicon-m-bell`, Color: `warning` / RGB: `#F59E0B`)

**Tipos como Tablas (Editables por Usuario):**

- `resource_type` - El operador puede crear tipos de recursos
- `service` - El operador puede crear servicios (no es un tipo, es entidad principal)

### Roles de Usuario y Paneles de Control

El sistema tendrá **4 paneles de control** diferentes según el rol del usuario:

#### 1. Panel Cliente (`/client`) - Laravel Estándar + Livewire

- **Rol**: `CLIENT`
- **Tecnología**: Laravel estándar con Livewire (para mayor personalización)
- **Acceso**: Usuarios finales que hacen reservas
- **Funcionalidades**:
  - Ver y gestionar sus propias reservas
  - Crear nuevas reservas
  - Cancelar sus reservas (según políticas)
  - Ver historial de reservas
  - Perfil de usuario básico
  - Notificaciones de recordatorios

#### 2. Panel Recurso (`/resource`) - Filament

- **Rol**: `STAFF` (recurso humano)
- **Tecnología**: Filament Panel
- **Acceso**: Recursos humanos del sistema (barberos, médicos, profesionales, entrenadores)
- **Características**:
  - El usuario debe estar vinculado a un `Resource` (campo `resource.user_id`)
  - Ve solo sus propias reservas asignadas
  - Puede ver su horario de trabajo
  - Puede confirmar/atender reservas asignadas a él
  - Puede marcar reservas como completadas o no-show
  - Puede ver excepciones de horario (vacaciones, breaks)
  - **NO puede**: Crear/modificar servicios, precios, horarios generales, otros recursos

#### 3. Panel Operador (`/operator`) - Filament

- **Roles**: `OPERATOR`, `ADMIN`
- **Tecnología**: Filament Panel
- **Acceso**: Operadores y administradores que gestionan operaciones del día a día
- **Funcionalidades Comunes (OPERATOR y ADMIN)**:
  - Gestión de reservas (crear, editar, cancelar, confirmar)
  - Ver calendario de reservas
  - Gestionar lista de espera
  - Ver reportes de operaciones
  - Gestionar clientes
  - Confirmar/cancelar reservas
- **Funcionalidades Solo ADMIN** (diferencia clave):
  - **Parametrización**: Crear/editar tipos de recursos, servicios
  - **Precios**: Fijar y modificar precios de servicios
  - **Horarios**: Configurar horarios generales de recursos
  - **Políticas**: Configurar políticas de cancelación
  - **Recordatorios**: Configurar recordatorios automáticos
  - **Ubicaciones**: Gestionar ubicaciones/sucursales
  - **Usuarios**: Gestionar usuarios (operadores, recursos, clientes)
  - **Ejemplo**: En un supermercado, el cajero (OPERATOR) puede cobrar pero no poner precios; el administrador (ADMIN) puede hacer ambas cosas

#### 4. Panel Superusuario (`/sudo`) - Filament

- **Rol**: `SUPERUSER` (único usuario)
- **Tecnología**: Filament Panel
- **Acceso**: Usuario único que renta el PaaS
- **Funcionalidades**:
  - **Logs y Auditoría**: Registro completo de todos los usuarios y acciones
  - **Gestión de Permisos**: Asignar/reducir permisos de operadores a discreción
  - **Gestión de Recursos**: Habilitar/deshabilitar recursos
  - **Funciones de Seguridad**: Configuraciones de seguridad del sistema
  - **Configuraciones Jurídicas**:
    - Nombre comercial
    - Registro de comercio
    - Dirección legal
    - Teléfonos de contacto
    - Configuraciones que afectan la naturaleza del sistema
  - **Configuraciones del Sistema**: Ajustes que no son del alcance de otros usuarios
  - **Gestión de Usuarios**: Control total sobre todos los usuarios del sistema

#### Resumen de Roles:

- **CLIENT**: Cliente final (Panel Cliente - Laravel + Livewire)
- **STAFF**: Recurso humano (Panel Recurso - Filament)
- **OPERATOR**: Operador (Panel Operador - Filament, solo operaciones)
- **ADMIN**: Administrador (Panel Operador - Filament, operaciones + parametrización)
- **SUPERUSER**: Superusuario (Panel Sudo - Filament, control total)
- **IA**: Asistente/intermediario (API con token especial)

## Arquitectura Laravel Propuesta

### Estructura de Directorios Simplificada

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/              # API para IA y usuarios externos
│   │   │   ├── V1/
│   │   │   │   ├── ReservationController.php
│   │   │   │   ├── ResourceController.php
│   │   │   │   ├── ServiceController.php
│   │   │   │   ├── AvailabilityController.php
│   │   │   │   └── AIController.php (endpoints específicos para IA)
│   │   ├── Account/           # Namespace para usuarios finales
│   │   │   ├── ReservationController.php
│   │   │   └── ProfileController.php
│   │   ├── Admin/            # Namespace para operadores
│   │   │   ├── ReservationController.php
│   │   │   ├── ResourceController.php
│   │   │   ├── ServiceController.php
│   │   │   └── DashboardController.php
│   │   └── Sudo/             # Namespace para superusuarios (opcional)
│   │       └── UserController.php
│   ├── Middleware/
│   │   ├── EnsureClientExists.php (opcional)
│   │   ├── EnsureOperatorRole.php
│   │   └── ApiAuth.php (para autenticación de IA)
│   └── Requests/
│       ├── Api/V1/
│       ├── Account/
│       └── Admin/
├── Models/
│   ├── User.php
│   ├── Resource.php (antes Court)
│   ├── ResourceType.php
│   ├── Service.php (antes ReservationType)
│   ├── Reservation.php
│   ├── ReservationStatus.php
│   └── Client.php (opcional)
├── Services/
│   ├── AvailabilityService.php (verificar disponibilidad de recursos)
│   ├── ReservationService.php (lógica de negocio de reservas)
│   └── AgendaService.php (gestión de agenda/calendario)
└── Filament/
    ├── Resources/
    │   ├── ResourceResource.php
    │   ├── ServiceResource.php
    │   ├── ReservationResource.php (con calendario)
    │   └── UserResource.php
    └── Pages/
        └── Dashboard.php
```

## Tareas de Implementación

### Fase 1: Configuración Inicial y Base de Datos Genérica

1. **Crear proyecto Laravel**

   - Instalar Laravel 11+ con PHP 8.2+
   - Configurar PostgreSQL como base de datos
   - Configurar entorno de desarrollo
   - Preparar para despliegue en Heroku (configurar variables de entorno)
   - Instalar paquetes de iconos para enums:
     ```bash
     composer require codeat3/blade-carbon-icons
     composer require codeat3/blade-fontisto-icons
     composer require codeat3/blade-pepicons
     composer require codeat3/blade-simple-icons
     composer require codeat3/blade-grommet-icons
     composer require ryangjchandler/blade-tabler-icons
     composer require troccoli/blade-health-icons
     composer require andreiio/blade-remix-icon
     ```


2. **Crear esquema de base de datos genérico**

   - **Tabla `locations`** (ubicaciones/sucursales)
     - `id`, `name`, `address`, `timezone`, `is_active`
     - `created_at`, `updated_at`
   - **Tabla `resources`** (unifica `courts`, `trainers`, peluqueros, doctores, etc.)
     - `id`, `location_id` (nullable), `resource_type_id`, `name`, `description`
     - `user_id` (nullable) - Si es recurso humano (entrenador, peluquero, doctor), referencia al usuario
     - `capacity` (default: 1) - Para reservas grupales
     - `is_active` (disponibilidad general)
     - `created_at`, `updated_at`
     - **Nota**: Un recurso puede ser:
       - Físico (cancha, sala): `user_id` es NULL
       - Humano (entrenador): `user_id` referencia al usuario entrenador
   - **Tabla `resource_types`** (unifica `court_types` y tipos de entrenador)
     - `id`, `name`, `description`
     - `is_human` (boolean) - true para entrenadores/instructores, false para físicos
     - Ejemplos: "Cancha de Fútbol" (is_human=false), "Entrenador Personal" (is_human=true)
   - **Tabla `services`** (unifica `reservation_types`, `classes`, servicios de peluquería, consultas médicas)
     - `id`, `location_id` (nullable), `name`, `description`
     - `duration` (duración en minutos - obligatorio)
     - `price` (precio del servicio - obligatorio)
     - `buffer_before` (minutos, default: 0) - Tiempo de preparación antes
     - `buffer_after` (minutos, default: 0) - Tiempo de limpieza después
     - `capacity` (default: 1) - Capacidad máxima para reservas grupales
     - `max_advance_days` (días, nullable) - Límite de anticipación para reservar
     - `min_advance_hours` (horas, default: 0) - Mínimo de anticipación
     - `type_id` (nullable) - Si el servicio requiere un tipo específico de recurso
     - `is_active`
     - **Unifica**:
       - Reservas estándar (antes `reservation_type`) - Ej: "Usar Cancha"
       - Clases (antes `class`) - Ej: "Clase de Entrenamiento", "Clase Grupal"
     - **Ejemplos**:
       - Servicio "Usar Cancha" - 60 min, $50.000 (reserva estándar)
       - Servicio "Clase Personal" - 45 min, $80.000 (antes clase)
       - Servicio "Clase Grupal Yoga" - 60 min, $30.000 (antes clase)
   - **Tabla `reservations`** (genérica para todos los casos de uso)
     - `id`, `location_id` (nullable), `user_id` (usuario que hace la reserva)
     - `resource_id`, `service_id`
     - `status` (VARCHAR/ENUM) - Usar Enum PHP `ReservationStatus` (PENDING, CONFIRMED, CANCELLED, COMPLETED, NO_SHOW)
     - `start` (TIMESTAMP - inicio de la reserva)
     - `end` (TIMESTAMP - fin de la reserva, calculado: start + service.duration + buffers)
     - `client_count` (default: 1) - Para reservas grupales
     - `recurring_rule_id` (nullable) - Si es parte de una serie recurrente
     - `parent_reservation_id` (nullable) - Si es reschedule de otra reserva
     - `timezone` - Zona horaria de la reserva
     - `notes` (texto, nullable) - Notas visibles para cliente
     - `internal_notes` (texto, nullable) - Notas solo para staff
     - `metadata` (JSON, nullable) - Campos personalizables por tenant
     - `created_at`, `updated_at`
     - **Nota**: 
       - Funciona igual si el recurso es una cancha o un entrenador
       - Funciona igual si el servicio es "Usar Cancha" (reserva estándar) o "Clase" (antes clase)
       - La duración y precio vienen del servicio
       - El estado es un enum fijo del sistema (no editable por usuario)
   - **Eliminar tabla `reservation_statuses`** - Convertir a Enum PHP
     - Crear Enum `ReservationStatus` en `app/Enums/ReservationStatus.php`
     - Valores: `PENDING`, `CONFIRMED`, `CANCELLED`, `COMPLETED`
     - Campo `status` en tabla `reservations` será de tipo `string` con constraint
   - **Tabla `users`** (Laravel Auth estándar)
     - Eliminar `firebase_id`
     - Agregar campo `role` (ENUM: `client`, `staff`, `operator`, `admin`, `superuser`)
     - **Constraint**: Solo puede haber un usuario con `role = 'superuser'`
   - **Tabla `system_settings`** (configuraciones del sistema - solo SUPERUSER)
     - `id`, `key` (único), `value` (JSON o texto), `description` (nullable)
     - `created_at`, `updated_at`
     - Configuraciones del sistema que afectan la naturaleza del mismo
   - **Tabla `legal_settings`** (configuraciones jurídicas - solo SUPERUSER)
     - `id`, `business_name` (nombre comercial)
     - `trade_registry` (registro de comercio, nullable)
     - `legal_address` (dirección legal)
     - `phone` (teléfono principal)
     - `email` (email de contacto)
     - `tax_id` (NIT/RUT, nullable)
     - `additional_info` (JSON, nullable) - Información adicional
     - `created_at`, `updated_at`
     - **Nota**: Solo una fila debe existir (singleton)
   - **Tabla `installation_status`** (estado de instalación del sistema)
     - `id`, `is_installed` (boolean, default: false)
     - `installed_at` (timestamp, nullable)
     - `installed_by` (user_id, nullable - referencia al superusuario creado)
     - `created_at`, `updated_at`
     - **Nota**: Solo una fila debe existir (singleton)
     - **Propósito**: Verificar si el sistema ya fue configurado por primera vez
   - **Tabla `clients`** (opcional, simplificar o eliminar)
   - **Tabla `schedules`** (horarios de trabajo regulares)
     - `id`, `resource_id`, `user_id` (nullable - si es horario de empleado)
     - `day_of_week` (0-6, 0=domingo), `start_time`, `end_time`
     - `is_available` (boolean)
     - `created_at`, `updated_at`
   - **Tabla `schedule_exceptions`** (excepciones al horario)
     - `id`, `resource_id`, `user_id` (nullable)
     - `date` (fecha específica), `start_time`, `end_time`
     - `type` (ENUM: vacation, break, closure, custom)
     - `reason` (texto opcional)
     - `created_at`, `updated_at`
   - **Tabla `recurring_rules`** (reglas para citas recurrentes)
     - `id`, `reservation_id` (nullable - si es plantilla)
     - `frequency` (ENUM: daily, weekly, monthly, yearly)
     - `interval` (cada X días/semanas/meses)
     - `end_date` (nullable) o `occurrences` (número de veces)
     - `days_of_week` (JSON array - para weekly: [1,3,5])
     - `created_at`, `updated_at`
   - **Tabla `waitlist`** (lista de espera)
     - `id`, `resource_id`, `service_id`, `user_id` (cliente)
     - `preferred_start`, `preferred_end` (rango de tiempo deseado)
     - `notify_when_available` (boolean)
     - `status` (ENUM: pending, notified, booked, cancelled)
     - `created_at`, `updated_at`
   - **Tabla `cancellation_policies`** (políticas de cancelación)
     - `id`, `service_id` (nullable - puede ser por servicio o global)
     - `notice` (horas mínimas de anticipación)
     - `refund_percentage` (porcentaje de reembolso)
     - `fee_amount` (monto de penalización, nullable)
     - `is_active`
     - `created_at`, `updated_at`
   - **Tabla `reminders`** (configuración de recordatorios)
     - `id`, `service_id` (nullable)
     - `type` (ENUM: email, sms, push)
     - `timing` (JSON: { "unit": "hours", "value": 24 })
     - `template` (texto del mensaje con variables)
     - `is_active`
     - `created_at`, `updated_at`
   - **NO crear tablas `custom_fields` ni `custom_field_values`**
     - En su lugar, usar campo `metadata` (JSON) en `resources`, `services`, y `reservations`
     - Usar componente KeyValue de Filament para editar metadatos directamente en formularios
   - **Eliminar tablas**: `class`, `enrollment`, `tariff`, `tariff_class`
     - **Nota**: `class` se convierte en servicios (tabla `services`)
     - **Nota**: `reservation_type` se convierte en servicios (tabla `services`)
   - **Mantener constraint EXCLUDE** para prevenir solapamientos de reservas (considerando buffers)
   - **Función PostgreSQL**: `check_resource_availability` (adaptar de `check_court_availability`, considerar buffers y capacidad)

3. **Configurar autenticación Laravel**

   - Instalar Laravel Breeze (simple y suficiente)
   - Configurar autenticación por email/password
   - Eliminar dependencia de Firebase Auth
   - Configurar roles: `owner`, `admin`, `staff`, `client`

4. **Implementar Instalador/Setup Wizard (Primera Vez - Similar a WordPress)**

   - **Objetivo**: Configurar el sistema la primera vez que se despliega (una sola vez)
   - **Tecnología**: Filament 5.x Wizard (usar última versión, no 3.x)
   - **Comportamiento**: Similar al instalador de WordPress - se muestra solo si el sistema no está configurado
   - **Ruta**: `/setup` - Solo accesible si `installation_status.is_installed = false`
   - **Middleware**: `EnsureSystemNotInstalled` - Redirige a `/` si ya está instalado

   - **Pasos del Wizard (Filament 5.x):**

     1. **Paso 1: Superusuario**

        - Crear cuenta del superusuario (primer usuario)
        - Campos: name, email, password, password_confirmation
        - Este usuario será el único con rol `superuser`
        - Validación: Email único, password mínimo 8 caracteres
        - Icon: `heroicon-m-user-circle`
        - Descripción: "Crea la cuenta del administrador principal del sistema"

     1. **Paso 2: Información Jurídica**

        - Configuraciones jurídicas básicas
        - Campos: business_name (requerido), trade_registry (opcional), legal_address (requerido)
        - Campos: phone (requerido), email (requerido), tax_id (opcional)
        - Icon: `heroicon-m-document-text`
        - Descripción: "Información legal y de contacto de tu negocio"

     1. **Paso 3: Configuración Inicial del Negocio (Opcional)**

        - Crear primera ubicación (opcional, puede saltarse)
        - Campos: name, address, timezone
        - Si se omite, se puede crear después desde el panel
        - Icon: `heroicon-m-map-pin`
        - Descripción: "Configura tu primera ubicación o sucursal (opcional)"

     1. **Paso 4: Finalización**

        - Resumen de lo configurado
        - Botón "Finalizar Instalación"
        - Al hacer clic:
          - Crear usuario superusuario
          - Guardar configuraciones jurídicas
          - Crear ubicación si se proporcionó
          - Marcar `installation_status.is_installed = true`
          - Redirigir a login o directamente al panel sudo
        - Icon: `heroicon-m-check-circle`
        - Descripción: "Revisa la información y finaliza la instalación"

   - **Características del Wizard:**
     - Usar `Filament\Forms\Components\Wizard` (versión 5.x)
     - Validación por paso (usar `afterValidation()` y `beforeValidation()`)
     - Persistir progreso en sesión si el usuario se va
     - Iconos en cada paso
     - Descripciones en cada paso
     - Botón "Siguiente" y "Anterior"
     - Botón "Finalizar" solo en el último paso
     - No permitir saltar pasos (excepto paso 3 que es opcional)

   - **Implementación:**
     - Crear `app/Livewire/SetupWizard.php` (componente Livewire)
     - Crear vista `resources/views/livewire/setup-wizard.blade.php`
     - Usar formulario Filament con Wizard
     - Guardar datos en sesión mientras se completa
     - Al finalizar, crear todos los registros necesarios

   - **Después de la instalación:**
     - El wizard NO se mostrará más
     - El superusuario puede editar configuraciones desde Panel Sudo
     - Ruta `/setup` redirige a `/` si ya está instalado

### Fase 2: Modelos y Relaciones

6. **Crear Enums y Modelos Eloquent**

   - **Instalar paquetes de iconos**
     ```bash
     composer require codeat3/blade-carbon-icons
     composer require codeat3/blade-fontisto-icons
     composer require codeat3/blade-pepicons
     composer require codeat3/blade-simple-icons
     composer require codeat3/blade-grommet-icons
     composer require ryangjchandler/blade-tabler-icons
     composer require troccoli/blade-health-icons
     composer require andreiio/blade-remix-icon
     ```

   - **Crear Enums (tipos fijos del sistema)**
     - `app/Enums/ReservationStatus.php`
       - Implementa: `HasLabel`, `HasIcon`, `HasColor`
       - Valores: `PENDING`, `CONFIRMED`, `CANCELLED`, `COMPLETED`, `NO_SHOW`, `RESCHEDULED`
       - Métodos: `getLabel()`, `getIcon()`, `getColor()`, `getRgbColor()`, `getRgbColors()`, `getLabels()`, `toArray()`
       - Labels, icons y colores según especificación anterior
       - **Ejemplo de estructura:**
         ```php
         <?php
         namespace App\Enums;
         use Filament\Support\Contracts\HasColor;
         use Filament\Support\Contracts\HasIcon;
         use Filament\Support\Contracts\HasLabel;
         
         enum ReservationStatus: int implements HasLabel, HasIcon, HasColor
         {
             case PENDING = 1;
             case CONFIRMED = 2;
             case CANCELLED = 3;
             case COMPLETED = 4;
             case NO_SHOW = 5;
             case RESCHEDULED = 6;
             
             public function getLabel(): ?string
             {
                 return match ($this) {
                     self::PENDING => 'Pendiente',
                     self::CONFIRMED => 'Confirmada',
                     self::CANCELLED => 'Cancelada',
                     self::COMPLETED => 'Completada',
                     self::NO_SHOW => 'No se presentó',
                     self::RESCHEDULED => 'Reprogramada',
                 };
             }
             
             public function getIcon(): ?string
             {
                 return match ($this) {
                     self::PENDING => 'carbon-intent-request-create',
                     self::CONFIRMED => 'heroicon-m-check-circle',
                     self::CANCELLED => 'heroicon-m-x-circle',
                     self::COMPLETED => 'heroicon-m-check-badge',
                     self::NO_SHOW => 'heroicon-m-hand-thumb-down',
                     self::RESCHEDULED => 'heroicon-s-clock',
                 };
             }
             
             public function getColor(): string | array | null
             {
                 return match ($this) {
                     self::PENDING => 'gray',
                     self::CONFIRMED => 'primary',
                     self::CANCELLED => 'danger',
                     self::COMPLETED => 'success',
                     self::NO_SHOW => 'warning',
                     self::RESCHEDULED => 'info',
                 };
             }
             
             public function getRgbColor(): string
             {
                 return match ($this) {
                     self::PENDING => '#6B7280',
                     self::CONFIRMED => '#3B82F6',
                     self::CANCELLED => '#EF4444',
                     self::COMPLETED => '#10B981',
                     self::NO_SHOW => '#F59E0B',
                     self::RESCHEDULED => '#06B6D4',
                 };
             }
             
             public static function getRgbColors(): array
             {
                 $colors = [];
                 foreach (self::cases() as $status) {
                     $colors[] = $status->getRgbColor();
                 }
                 return $colors;
             }
             
             public static function getLabels(): array
             {
                 $labels = [];
                 foreach (self::cases() as $status) {
                     $labels[] = $status->getLabel();
                 }
                 return $labels;
             }
             
             public static function toArray(): array
             {
                 return array_column(self::cases(), 'value');
             }
         }
         ```

     - `app/Enums/PaymentType.php` (opcional, si se implementa pagos)
       - Implementa: `HasLabel`, `HasIcon`, `HasColor`
       - Valores: `CASH`, `CARD`, `TRANSFER`, `ONLINE`
       - Métodos: `getLabel()`, `getIcon()`, `getColor()`, `toArray()`
       - Labels, icons y colores según especificación anterior
     - `app/Enums/RecurringFrequency.php`
       - Implementa: `HasLabel`, `HasIcon`, `HasColor`
       - Valores: `DAILY`, `WEEKLY`, `MONTHLY`, `YEARLY`
       - Métodos: `getLabel()`, `getIcon()`, `getColor()`, `toArray()`
       - Labels, icons y colores según especificación anterior
     - `app/Enums/ScheduleExceptionType.php`
       - Implementa: `HasLabel`, `HasIcon`, `HasColor`
       - Valores: `VACATION`, `BREAK`, `CLOSURE`, `CUSTOM`
       - Métodos: `getLabel()`, `getIcon()`, `getColor()`, `toArray()`
       - Labels, icons y colores según especificación anterior
     - `app/Enums/ReminderType.php`
       - Implementa: `HasLabel`, `HasIcon`, `HasColor`
       - Valores: `EMAIL`, `SMS`, `PUSH`
       - Métodos: `getLabel()`, `getIcon()`, `getColor()`, `toArray()`
       - Labels, icons y colores según especificación anterior

   - **Crear Modelos Eloquent (entidades core)**
     - `Location` (ubicaciones/sucursales)
       - `hasMany` Resource, Service, Reservation
       - Métodos: `timezone()`, `isActive()`
     - `User` (extender Authenticatable de Laravel)
       - `hasOne` Resource (si el usuario es un recurso humano - rol `staff`)
       - Campo `role` (enum o relación): `client`, `staff`, `operator`, `admin`, `superuser`
       - Métodos: `isClient()`, `isStaff()`, `isOperator()`, `isAdmin()`, `isSuperuser()`
       - Métodos: `canParameterize()` - Retorna true si es `admin` o `superuser`
       - Métodos: `canManageOperations()` - Retorna true si es `operator`, `admin` o `superuser`
     - `Resource` (unifica canchas, entrenadores, peluqueros, doctores, etc.)
       - `belongsTo` ResourceType, Location (nullable)
       - `belongsTo` User (nullable, solo si es recurso humano)
       - `hasMany` Reservation, Schedule, ScheduleException
       - Cast: `metadata` → `array`
       - Métodos helper: `isHuman()`, `isPhysical()`
     - `ResourceType` (TABLA - editable por usuario)
       - `hasMany` Resource
       - `hasMany` Service (opcional, servicios que requieren este tipo)
       - Campo `is_human` para distinguir tipos
     - `Service` (TABLA - editable por usuario, unifica clases, reservas estándar, servicios de peluquería, consultas médicas)
       - `belongsTo` Location (nullable), ResourceType (nullable)
       - Campos: `duration`, `price`, `buffer_before`, `buffer_after`, `capacity`, `max_advance_days`, `min_advance_hours`
       - `hasMany` Reservation, CancellationPolicy, Reminder
       - Cast: `metadata` → `array`
       - Métodos: `getTotalDuration()` (duration + buffers), `isAvailableForBooking()`
       - **Nota**: No hay diferencia entre "clase" y "reserva estándar" - ambos son servicios
     - `Reservation` (relaciones: Location, User, Resource, Service)
       - `belongsTo` Location (nullable), User (usuario que reserva), Resource, Service
       - `belongsTo` RecurringRule (nullable), Reservation (nullable - parent para reschedule)
       - `hasMany` Reservation (hijas - para reschedules)
       - Campo `status` usa Enum `ReservationStatus` (no relación)
       - Cast: `status` → `ReservationStatus::class`, `metadata` → `array`
       - Métodos: `calculateEnd()`, `isRecurring()`, `canReschedule()`, `canCancel()`
     - `Schedule` (horarios de trabajo)
       - `belongsTo` Resource, User (nullable)
       - Métodos: `isAvailable()`, `getWorkingHours()`
     - `ScheduleException` (excepciones de horario)
       - `belongsTo` Resource, User (nullable)
       - Cast: `type` → `ScheduleExceptionType::class`
     - `RecurringRule` (reglas de citas recurrentes)
       - `belongsTo` Reservation (nullable)
       - `hasMany` Reservation
       - Cast: `frequency` → `RecurringFrequency::class`, `days_of_week` → `array`
       - Métodos: `generateOccurrences()`, `getNextDate()`
     - `Waitlist` (lista de espera)
       - `belongsTo` Resource, Service, User
       - Cast: `status` → `WaitlistStatus::class`
       - Métodos: `notifyWhenAvailable()`, `bookIfAvailable()`
     - `CancellationPolicy` (políticas de cancelación)
       - `belongsTo` Service (nullable)
       - Métodos: `canCancel()`, `calculateRefund()`, `calculateFee()`
     - `Reminder` (configuración de recordatorios)
       - `belongsTo` Service (nullable)
       - Cast: `type` → `ReminderType::class`, `timing` → `array`
       - Métodos: `shouldSend()`, `send()`
     - `Client` (opcional, solo si se necesita perfil extendido)
       - `belongsTo` User (nullable)
     - `SystemSetting` (configuraciones del sistema)
       - Métodos: `get($key)`, `set($key, $value)`, `all()`
     - `LegalSetting` (configuraciones jurídicas - singleton)
       - Métodos: `getInstance()` - Retorna la única instancia
       - Métodos: `updateSettings(array $data)`
     - `InstallationStatus` (estado de instalación - singleton)
       - Métodos: `isInstalled()` - Retorna boolean
       - Métodos: `markAsInstalled(User $user)` - Marcar como instalado
       - Métodos: `getInstance()` - Retorna la única instancia
       - **Nota**: Una vez marcado como instalado, NO se puede revertir por seguridad

   - **Definir relaciones Eloquent:**
     - `Location` hasMany `Resource`, `Service`, `Reservation`
     - `User` hasOne `Resource` (si es entrenador/peluquero/doctor)
     - `User` hasMany `Reservation`
     - `Resource` belongsTo `Location` (nullable), `ResourceType`, `User` (nullable)
     - `Resource` hasMany `Reservation`, `Schedule`, `ScheduleException`
     - `Service` belongsTo `Location` (nullable), `ResourceType` (nullable)
     - `Service` hasMany `Reservation`, `CancellationPolicy`, `Reminder`
     - `Reservation` belongsTo `Location` (nullable), `User`, `Resource`, `Service`
     - `Reservation` usa Enum `status` (no relación con tabla)
     - `Reservation` belongsTo `RecurringRule` (nullable)
     - `Reservation` hasMany `Reservation` (hijas - para reschedules)

7. **Crear Factories y Seeders**

   - Factories para: Tenant, Location, Resource, ResourceType, Service, Reservation, Schedule
   - Seeders para datos iniciales:
     - **Tenant de ejemplo** (para desarrollo/testing)
     - **Tipos de recurso** (editables, ejemplos iniciales):
     - Tipos de recurso (editables, ejemplos iniciales):
       - "Cancha de Fútbol" (is_human=false)
       - "Cancha de Tenis" (is_human=false)
       - "Entrenador Personal" (is_human=true)
     - Servicios (editables, ejemplos iniciales):
       - "Usar Cancha" (reserva estándar) - duration: 60, price: 50000
       - "Clase de Entrenamiento Personal" (antes clase) - duration: 45, price: 80000
       - "Clase Grupal" (antes clase) - duration: 60, price: 30000
     - **No seeder para estados** - Son enums fijos (PENDING, CONFIRMED, CANCELLED, COMPLETED)

### Fase 3: Servicios y Lógica de Negocio Genérica

8. **Crear servicios core**

   - `AvailabilityService`
     - Método `checkAvailability(Resource $resource, Carbon $start, int $duration, int $capacity = 1)` - Verificar disponibilidad considerando capacidad
     - Método `checkWithBuffers(Resource $resource, Service $service, Carbon $start)` - Verificar considerando buffers
     - Método `getAvailableSlots(Resource $resource, Carbon $date, Service $service)` - Obtener slots disponibles del día
     - Validar horarios de trabajo (Schedule), excepciones (ScheduleException), reservas existentes
     - Validar que no haya reservas solapadas (excluyendo canceladas)
     - Considerar buffers antes/después del servicio
     - Considerar capacidad del recurso y servicio
   - `ReservationService`
     - Método `createReservation(array $data)` - Crear reserva validando disponibilidad, buffers, capacidad
     - Método `createRecurring(RecurringRule $rule, array $data)` - Crear serie de reservas recurrentes
     - Método `calculateEnd(Carbon $start, Service $service)` - Calcular fin considerando buffers
     - Método `cancelReservation(Reservation $reservation, ?string $reason = null)` - Cancelar con política
     - Método `rescheduleReservation(Reservation $reservation, Carbon $newStart)` - Reprogramar
     - Método `checkCancellationPolicy(Reservation $reservation)` - Verificar si puede cancelar
     - Método `addToWaitlist(array $data)` - Agregar a lista de espera
   - `AgendaService`
     - Método `getAgenda(Resource $resource, Carbon $startDate, Carbon $endDate, ?Location $location = null)`
     - Obtener disponibilidad de un recurso en un rango de fechas
     - Retornar slots disponibles y ocupados
     - Considerar timezone de la ubicación
   - `ScheduleService`
     - Método `getWorkingHours(Resource $resource, Carbon $date)` - Obtener horarios de trabajo
     - Método `addException(Resource $resource, Carbon $date, ScheduleExceptionType $type)` - Agregar excepción
     - Método `isAvailable(Resource $resource, Carbon $datetime)` - Verificar si está disponible según horarios
   - `ReminderService`
     - Método `sendReminders()` - Enviar recordatorios programados (ejecutar en cron)
     - Método `scheduleReminder(Reservation $reservation)` - Programar recordatorios para una reserva
   - `WaitlistService`
     - Método `notifyAvailableSlots()` - Notificar cuando hay slots disponibles (ejecutar en cron)
     - Método `autoBookFromWaitlist(Resource $resource, Carbon $start)` - Reservar automáticamente desde waitlist

7. **Eliminar servicios no necesarios**

   - No crear `ReservationPriceCalculator` (precio viene del servicio directamente)
   - No crear `UserService` (usar Laravel Auth directamente)

9. **Configurar Broadcasting con Pusher**

   - Instalar `pusher/pusher-php-server` y `laravel-echo`
   - Configurar Pusher en `config/broadcasting.php`
   - Crear eventos broadcast para reservas:
     - `ReservationCreated` - Emitir cuando se crea una reserva
     - `ReservationUpdated` - Emitir cuando se actualiza una reserva
     - `ReservationCancelled` - Emitir cuando se cancela una reserva
     - `AvailabilityChanged` - Emitir cuando cambia disponibilidad de recurso
     - `WaitlistSlotAvailable` - Emitir cuando hay slot disponible para waitlist
   - Implementar `ShouldBroadcast` en eventos
   - Canales privados para usuarios: `private-user.{userId}`
   - Canales privados para staff: `private-staff`
   - Canales por ubicación: `private-location.{locationId}`
   - **Nota**: Reemplaza el sistema Relay/Socket.io del proyecto anterior

### Fase 4: Controladores y API

8. **Implementar API V1 con Swagger (prioridad para IA)**

   - Instalar `darkaonline/l5-swagger` o `laravel-swagger`
   - `Api/V1/ReservationController`
     - `GET /api/v1/reservations` - Listar reservas (con filtros)
     - `POST /api/v1/reservations` - Crear reserva (IA puede usar esto)
     - `GET /api/v1/reservations/{id}` - Obtener reserva
     - `PUT /api/v1/reservations/{id}` - Actualizar reserva
     - `DELETE /api/v1/reservations/{id}` - Cancelar reserva
   - `Api/V1/ResourceController`
     - `GET /api/v1/resources` - Listar recursos disponibles
     - `GET /api/v1/resources/{id}` - Obtener recurso
   - `Api/V1/ServiceController`
     - `GET /api/v1/services` - Listar servicios disponibles
     - `GET /api/v1/services/{id}` - Obtener servicio con duración y precio
   - `Api/V1/AvailabilityController`
     - `GET /api/v1/availability/resource/{id}` - Verificar disponibilidad de recurso
     - `GET /api/v1/availability/resource/{id}/slots` - Obtener slots disponibles (considerando buffers, capacidad)
     - `GET /api/v1/availability/location/{id}` - Disponibilidad por ubicación
   - `Api/V1/AIController` (endpoints específicos para IA)
     - `POST /api/v1/ai/reservations/create` - Endpoint optimizado para IA
     - `GET /api/v1/ai/availability/query` - Consulta de disponibilidad para IA
     - `POST /api/v1/ai/reservations/recurring` - Crear reservas recurrentes
     - `POST /api/v1/ai/waitlist/add` - Agregar a lista de espera
     - Documentar con Swagger/OpenAPI 3.0

10. **Implementar Panel Cliente (Laravel + Livewire)**

   - Crear rutas en `routes/web.php` con prefijo `/client`
   - Middleware: `auth` + `role:client`
   - Componentes Livewire:
     - `Client/Reservations/Index` - Lista de mis reservas
     - `Client/Reservations/Create` - Crear nueva reserva
     - `Client/Reservations/Show` - Ver detalle de reserva
     - `Client/Reservations/Cancel` - Cancelar reserva
     - `Client/Profile/Edit` - Editar perfil
     - `Client/Dashboard` - Dashboard con próximas reservas
   - Controladores (opcional, si no se usa solo Livewire):
     - `Client/ReservationController`
     - `Client/ProfileController`
   - Vistas Blade con componentes Livewire
   - Diseño personalizado (no Filament)

11. **Implementar Panel Recurso (Filament)**

   - Crear panel Filament separado: `app/Filament/ResourcePanel.php`
   - Configurar ruta `/resource`
   - Middleware: `auth` + `role:staff` + verificar que `user.resource` existe
   - Recursos Filament:
     - `Resource/MyReservationsResource` - Solo reservas asignadas a este recurso
     - `Resource/MyScheduleResource` - Horario del recurso
     - `Resource/MyScheduleExceptionsResource` - Excepciones del recurso
   - Widgets:
     - `Resource/MyReservationsTodayWidget` - Reservas de hoy
     - `Resource/MyUpcomingReservationsWidget` - Próximas reservas
   - Acciones permitidas:
     - Confirmar reservas asignadas
     - Marcar como completada/no-show
     - Ver horario personal

12. **Implementar Panel Operador (Filament)**

   - Crear panel Filament: `app/Filament/OperatorPanel.php`
   - Configurar ruta `/operator`
   - Middleware: `auth` + `role:operator,admin`
   - Recursos Filament (acceso OPERATOR y ADMIN):
     - `Operator/ReservationResource` - CRUD completo de reservas
     - `Operator/ClientResource` - Gestión de clientes
     - `Operator/WaitlistResource` - Lista de espera
     - `Operator/Dashboard` - Estadísticas y agenda general
   - Recursos Filament (solo ADMIN):
     - `Operator/LocationResource` - Gestión de ubicaciones
     - `Operator/ResourceResource` - CRUD de recursos
     - `Operator/ResourceTypeResource` - Tipos de recursos
     - `Operator/ServiceResource` - CRUD de servicios (con precios)
     - `Operator/ScheduleResource` - Configurar horarios
     - `Operator/ScheduleExceptionResource` - Excepciones de horario
     - `Operator/CancellationPolicyResource` - Políticas de cancelación
     - `Operator/ReminderResource` - Recordatorios
     - `Operator/UserResource` - Gestión de usuarios (operadores, recursos)
   - Políticas de autorización:
     - `OperatorPolicy` - Verificar si es ADMIN para recursos de parametrización
     - Usar `can()` en recursos Filament para mostrar/ocultar según rol

13. **Implementar Panel Superusuario (Filament)**

   - Crear panel Filament: `app/Filament/SudoPanel.php`
   - Configurar ruta `/sudo`
   - Middleware: `auth` + `role:superuser`
   - Recursos Filament:
     - `Sudo/UserResource` - Gestión completa de todos los usuarios
     - `Sudo/ActivityLogResource` - Logs de actividad (Spatie Activity Log)
     - `Sudo/PermissionResource` - Gestión de permisos
     - `Sudo/SystemSettingsResource` - Configuraciones del sistema
     - `Sudo/LegalSettingsResource` - Configuraciones jurídicas:
       - Nombre comercial
       - Registro de comercio
       - Dirección legal
       - Teléfonos
       - Configuraciones que afectan la naturaleza del sistema
       - **Nota**: Permite editar las configuraciones establecidas durante el instalador
       - Usar formulario similar al paso 2 del wizard de instalación
     - `Sudo/InstallationStatusResource` (opcional, solo lectura)
       - Ver estado de instalación
       - Ver fecha de instalación
       - Ver usuario que instaló el sistema
       - **NO permitir** marcar como "no instalado" por seguridad
     - `Sudo/ResourceManagementResource` - Habilitar/deshabilitar recursos
     - `Sudo/SecuritySettingsResource` - Configuraciones de seguridad
   - Widgets:
     - `Sudo/SystemStatsWidget` - Estadísticas del sistema
     - `Sudo/RecentActivityWidget` - Actividad reciente
     - `Sudo/UserActivityWidget` - Actividad por usuario

### Fase 5: Instalador y Paneles de Control con Filament y Livewire

14. **Instalar y configurar Filament y Livewire**

    - Instalar `filament/filament` (versión 5.x - última versión)
    - Instalar `filament/fullcalendar-plugin` para calendarios de reservas
    - Instalar `livewire/livewire` para panel de cliente y instalador
    - Configurar múltiples paneles Filament:
      - Panel Recurso (`/resource`)
      - Panel Operador (`/operator`)
      - Panel Superusuario (`/sudo`)

15. **Implementar Instalador/Setup Wizard (Filament 5.x)**

    - **Crear migración para tabla `installation_status`**
      ```php
      Schema::create('installation_status', function (Blueprint $table) {
          $table->id();
          $table->boolean('is_installed')->default(false);
          $table->timestamp('installed_at')->nullable();
          $table->foreignId('installed_by')->nullable()->constrained('users');
          $table->timestamps();
      });
      ```

      - Insertar fila inicial con `is_installed = false`

    - **Crear modelo `InstallationStatus` (singleton)**
      - Método `isInstalled()` - Retorna boolean
      - Método `markAsInstalled(User $user)` - Marcar como instalado
      - Método `getInstance()` - Retorna la única instancia (singleton)
      - **Nota**: Una vez instalado, NO se puede revertir por seguridad

    - **Crear middleware `EnsureSystemNotInstalled` y `EnsureSystemInstalled`**
      - `EnsureSystemNotInstalled`: Redirige a `/` si ya está instalado (solo para `/setup`)
      - `EnsureSystemInstalled`: Redirige a `/setup` si NO está instalado (para todas las demás rutas)

    - **Crear componente Livewire `SetupWizard`** (`app/Livewire/SetupWizard.php`):
      - Usar `Filament\Forms\Components\Wizard` (versión 5.x - última versión)
      - **Estructura del Wizard (4 pasos):**

**Paso 1: Superusuario**

        ```php
        Wizard\Step::make('superuser')
            ->label('Superusuario')
            ->description('Crea la cuenta del administrador principal del sistema')
            ->icon('heroicon-m-user-circle')
            ->schema([
                TextInput::make('name')
                    ->label('Nombre completo')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Correo electrónico')
                    ->email()
                    ->required()
                    ->unique('users', 'email')
                    ->maxLength(255),
                TextInput::make('password')
                    ->label('Contraseña')
                    ->password()
                    ->required()
                    ->minLength(8)
                    ->confirmed(),
                TextInput::make('password_confirmation')
                    ->label('Confirmar contraseña')
                    ->password()
                    ->required(),
            ])
        ```

**Paso 2: Información Jurídica**

        ```php
        Wizard\Step::make('legal')
            ->label('Información Jurídica')
            ->description('Información legal y de contacto de tu negocio')
            ->icon('heroicon-m-document-text')
            ->schema([
                TextInput::make('business_name')
                    ->label('Nombre comercial')
                    ->required()
                    ->maxLength(255),
                TextInput::make('trade_registry')
                    ->label('Registro de comercio')
                    ->maxLength(255),
                Textarea::make('legal_address')
                    ->label('Dirección legal')
                    ->required()
                    ->rows(3),
                TextInput::make('phone')
                    ->label('Teléfono principal')
                    ->tel()
                    ->required()
                    ->maxLength(50),
                TextInput::make('email')
                    ->label('Email de contacto')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('tax_id')
                    ->label('NIT/RUT')
                    ->maxLength(50),
            ])
        ```

**Paso 3: Ubicación (Opcional)**

        ```php
        Wizard\Step::make('location')
            ->label('Primera Ubicación')
            ->description('Configura tu primera ubicación o sucursal (opcional)')
            ->icon('heroicon-m-map-pin')
            ->schema([
                TextInput::make('location_name')
                    ->label('Nombre de la ubicación')
                    ->maxLength(255),
                Textarea::make('location_address')
                    ->label('Dirección')
                    ->rows(3),
                Select::make('timezone')
                    ->label('Zona horaria')
                    ->options(Timezones::all())
                    ->searchable(),
            ])
        ```

**Paso 4: Finalización**

        ```php
        Wizard\Step::make('summary')
            ->label('Resumen')
            ->description('Revisa la información y finaliza la instalación')
            ->icon('heroicon-m-check-circle')
            ->schema([
                // Mostrar resumen de lo configurado (solo lectura)
                // Usar componentes de solo lectura o infolist
            ])
        ```

      - **Características del Wizard:**
        - Validación por paso usando `afterValidation()` y `beforeValidation()`
        - Persistir progreso en sesión si el usuario se va
        - Iconos en cada paso
        - Descripciones en cada paso
        - Botón "Siguiente" y "Anterior"
        - Botón "Finalizar Instalación" solo en el último paso usando `submitAction()`
        - No permitir saltar pasos (excepto paso 3 que es opcional)

      - **Método `save()` del componente:**
        ```php
        public function save(): void
        {
            $data = $this->form->getState();
            
            DB::transaction(function () use ($data) {
                // 1. Crear superusuario
                $superuser = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'role' => 'superuser',
                ]);
                
                // 2. Guardar configuraciones jurídicas
                LegalSetting::create([
                    'business_name' => $data['business_name'],
                    'trade_registry' => $data['trade_registry'] ?? null,
                    'legal_address' => $data['legal_address'],
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                    'tax_id' => $data['tax_id'] ?? null,
                ]);
                
                // 3. Crear ubicación si se proporcionó
                if (!empty($data['location_name'])) {
                    Location::create([
                        'name' => $data['location_name'],
                        'address' => $data['location_address'] ?? null,
                        'timezone' => $data['timezone'] ?? config('app.timezone'),
                        'is_active' => true,
                    ]);
                }
                
                // 4. Marcar como instalado
                InstallationStatus::getInstance()->markAsInstalled($superuser);
            });
            
            // Redirigir a login o panel sudo
            $this->redirect(route('login'));
        }
        ```

    - **Crear vista `resources/views/livewire/setup-wizard.blade.php`**
      - Layout simple y limpio (similar a WordPress)
      - Mostrar logo/título del sistema
      - Renderizar componente Livewire del wizard

    - **Configurar ruta `/setup`**
      ```php
      Route::get('/setup', SetupWizard::class)
          ->middleware(EnsureSystemNotInstalled::class)
          ->name('setup');
      ```

    - **Documentación de referencia**: 
      - Usar Filament 5.x Wizard (última versión)
      - Consultar: https://filamentphp.com/docs/5.x/forms/layout/wizard
      - Si no está disponible, usar documentación general de Filament 5.x
      - **Nota**: El enlace proporcionado es de Filament 3.x, pero la estructura es similar en 5.x

16. **Crear recursos Filament para Panel Operador**

    - **Recursos accesibles por OPERATOR y ADMIN:**
      - `Operator/ReservationResource` (CRUD de reservas con calendario)
        - Vista de calendario con Filament FullCalendar
        - Filtrar por recurso, ubicación, fecha, estado
        - Mostrar disponibilidad visual (considerando buffers)
        - Campo `status` usa Select con Enum `ReservationStatus` (no editable directamente, solo por acciones)
        - Campo `metadata` usando KeyValue de Filament (campos personalizables)
        - Acciones: Confirmar, Cancelar, Reprogramar, Marcar No-Show
        - Tabs: Metadatos, Historial (si es reschedule)
      - `Operator/ClientResource` (gestión de clientes)
      - `Operator/WaitlistResource` (lista de espera)

    - **Recursos solo ADMIN (parametrización):**
      - `Operator/LocationResource` (CRUD de ubicaciones/sucursales)
        - Campos: name, address, timezone (Select con timezones), is_active
        - Relación: hasMany Resources, Services, Reservations
      - `Operator/ResourceResource` (CRUD de recursos)
        - Campos: name, type (Select con ResourceType), location (Select con Location), description
        - Campo user (Select con User, solo si is_human=true)
        - Campo capacity (Number, default: 1)
        - Campo `metadata` usando KeyValue de Filament
        - Tabs: Horarios (Schedule), Excepciones (ScheduleException), Metadatos
        - is_active
      - `Operator/ResourceTypeResource` (CRUD de tipos de recurso - editable por usuario)
        - Campos: name, description, is_human (Toggle)
      - `Operator/ServiceResource` (CRUD de servicios - editable por usuario)
        - Campos: name, description, location (Select, nullable)
        - Campos: duration, **price** (solo ADMIN puede modificar), buffer_before, buffer_after
        - Campos: capacity, max_advance_days, min_advance_hours
        - Campos: type_id (opcional), is_active
        - Campo `metadata` usando KeyValue de Filament (campos personalizables)
        - Tabs: Políticas de Cancelación, Recordatorios, Metadatos
      - `Operator/ScheduleResource` (configurar horarios)
      - `Operator/ScheduleExceptionResource` (excepciones de horario)
      - `Operator/CancellationPolicyResource` (políticas de cancelación)
      - `Operator/ReminderResource` (recordatorios)
      - `Operator/UserResource` (gestión de usuarios - operadores, recursos)
    - `ScheduleResource` (CRUD de horarios de trabajo)
      - Campos: resource, user (nullable), day_of_week, start_time, end_time, is_available
      - Vista de tabla por día de semana
    - `ScheduleExceptionResource` (CRUD de excepciones)
      - Campos: resource, user (nullable), date, start_time, end_time, type, reason
    - `RecurringRuleResource` (CRUD de reglas recurrentes)
      - Campos: frequency, interval, end_date/occurrences, days_of_week (JSON)
    - `WaitlistResource` (CRUD de lista de espera)
      - Campos: resource, service, user, preferred_start, preferred_end, status
      - Acción: Notificar cuando disponible, Reservar automáticamente
    - `CancellationPolicyResource` (CRUD de políticas)
      - Campos: service (nullable - global o por servicio), notice, refund_percentage, fee_amount
    - `ReminderResource` (CRUD de recordatorios)
      - Campos: service (nullable), type, timing (JSON), template, is_active
    - **NO crear `CustomFieldResource`**
      - En su lugar, usar componente KeyValue de Filament en formularios de Resource, Service, y Reservation
      - Campo `metadata` (JSON) editado directamente con KeyValue
    - `Operator/UserResource` (gestión de usuarios - solo ADMIN)
      - Roles: `client`, `staff`, `operator`, `admin`
      - **NO incluir `superuser`** - Solo se gestiona desde Panel Sudo
    - `Sudo/UserResource` (gestión completa de todos los usuarios - solo SUPERUSER)
      - Incluye todos los roles: `client`, `staff`, `operator`, `admin`, `superuser`
      - Puede asignar/cambiar roles
      - Puede habilitar/deshabilitar usuarios
    - **NO crear** `ReservationStatusResource` - Es enum fijo, se gestiona a través de acciones en ReservationResource

17. **Configurar calendarios con Filament FullCalendar**

    - Calendario de reservas por recurso y/o ubicación
    - Vista de disponibilidad en tiempo real (actualizada vía Pusher)
    - Colores por estado de reserva
    - Mostrar buffers visualmente (tiempo de preparación/limpieza)
    - Mostrar capacidad ocupada vs. disponible (para reservas grupales)
    - **Livewire opcional**: Para componentes reactivos de filtros y búsqueda
    - Filtros: Recurso, Ubicación, Estado, Rango de fechas

    - Calendario de reservas por recurso
    - Vista de disponibilidad en tiempo real
    - Colores por estado de reserva

### Fase 6: Rutas, Middleware y Autenticación API

18. **Configurar rutas para 4 paneles y Instalador**

   - `routes/web.php` - Rutas públicas, autenticación, instalador, y paneles
     - `/setup` - Instalador/Setup Wizard (solo si `installation_status.is_installed = false`)
       - Middleware: `EnsureSystemNotInstalled` - Redirige a `/` si ya está instalado
       - Componente Livewire: `SetupWizard`
       - Vista: `livewire.setup-wizard`
       - **Comportamiento**: Similar a WordPress - se muestra solo la primera vez
     - `/client/*` - Panel Cliente (Laravel + Livewire)
       - Middleware: `auth` + `role:client`
       - Componentes Livewire para gestión de reservas
     - `/resource/*` - Panel Recurso (Filament)
       - Middleware: `auth` + `role:staff` + verificar `user.resource` existe
       - Panel Filament para recursos humanos
     - `/operator/*` - Panel Operador (Filament)
       - Middleware: `auth` + `role:operator,admin`
       - Panel Filament para operadores y administradores
     - `/sudo/*` - Panel Superusuario (Filament)
       - Middleware: `auth` + `role:superuser`
       - Panel Filament para superusuario
   - `routes/api.php` - API REST con versionado
     - Grupo `api/v1` para endpoints principales
     - Grupo `api/v1/ai` para endpoints específicos de IA
   - Agrupar rutas por namespace:
     - `/api/v1/*` → `Api\V1\*Controller` (público con autenticación API)
     - `/client/*` → Componentes Livewire (requiere autenticación web + rol client)
     - `/resource/*` → Panel Filament Recurso (requiere autenticación web + rol staff)
     - `/operator/*` → Panel Filament Operador (requiere autenticación web + rol operator/admin)
     - `/sudo/*` → Panel Filament Sudo (requiere autenticación web + rol superuser)

19. **Implementar middleware y autenticación API**

   - **Laravel Sanctum** para autenticación API
     - Tokens para usuarios autenticados
     - Tokens especiales para IA (con permisos específicos)
   - **Middleware personalizados:**
     - `EnsureSystemNotInstalled` - Verificar que `installation_status.is_installed = false`
       - Si está instalado, redirige a `/`
       - Solo para ruta `/setup`
     - `EnsureSystemInstalled` - Verificar que `installation_status.is_installed = true`
       - Si NO está instalado, redirige a `/setup`
       - Aplicar a todas las rutas excepto `/setup` y rutas públicas
     - `EnsureClientRole` - Verificar rol `client`
     - `EnsureStaffRole` - Verificar rol `staff` y que `user.resource` existe
     - `EnsureOperatorRole` - Verificar rol `operator` o `admin`
     - `EnsureAdminRole` - Verificar rol `admin` (para recursos de parametrización)
     - `EnsureSuperuserRole` - Verificar rol `superuser`
   - **Sistema de roles:**
     - Usar enum `UserRole` o tabla `roles` con Spatie Permission
     - Roles: `client`, `staff`, `operator`, `admin`, `superuser`
   - **Políticas de autorización (Policies):**
     - `ReservationPolicy` - Clientes solo pueden ver/editar sus reservas; recursos solo sus asignadas
     - `ResourcePolicy` - Solo ADMIN puede gestionar recursos (crear/editar/eliminar)
     - `ServicePolicy` - Solo ADMIN puede gestionar servicios y precios
     - `LocationPolicy` - Solo ADMIN puede gestionar ubicaciones
     - `UserPolicy` - ADMIN puede gestionar operadores/recursos; SUPERUSER gestiona todos
     - `SystemSettingsPolicy` - Solo SUPERUSER puede modificar configuraciones del sistema

### Fase 7: Validación y Documentación Swagger

20. **Crear Form Requests**

    - `Api/V1/StoreReservationRequest` - Validar creación de reserva
      - Validar que el recurso existe y está activo
      - Validar que el servicio existe y está activo
      - Validar que start es en el futuro
      - Validar disponibilidad del recurso
    - `Api/V1/UpdateReservationRequest` - Validar actualización
    - `Account/StoreReservationRequest` - Similar pero para usuarios
    - `Admin/StoreResourceRequest` - Validar creación de recurso
    - `Admin/StoreServiceRequest` - Validar creación de servicio

21. **Configurar Swagger/OpenAPI**

    - Instalar y configurar `darkaonline/l5-swagger`
    - Documentar todos los endpoints de `Api/V1/*`
    - Especial atención a endpoints de IA (`/api/v1/ai/*`)
    - Incluir ejemplos de requests/responses
    - Documentar autenticación (Bearer Token)
    - Generar documentación en `/api/documentation`

### Fase 8: Testing y Validación

20. **Crear tests**

    - Tests unitarios para servicios:
      - `AvailabilityServiceTest` - Verificar lógica de disponibilidad
      - `ReservationServiceTest` - Verificar creación/cancelación de reservas
      - `AgendaServiceTest` - Verificar generación de agenda
    - Tests de integración para API:
      - `Api/V1/ReservationControllerTest` - Endpoints de reservas
      - `Api/V1/AvailabilityControllerTest` - Endpoints de disponibilidad
      - `Api/V1/AIControllerTest` - Endpoints específicos de IA
    - Tests de características (Feature tests):
      - Flujo completo: Usuario crea reserva → IA consulta disponibilidad → Reserva confirmada
      - Validación de solapamientos
      - Validación de disponibilidad

21. **Validación de integración con IA**

    - Probar endpoints de IA con herramientas como Postman
    - Verificar que Swagger está completo y funcional
    - Documentar casos de uso para integración de IA
    - Crear ejemplos de integración

### Fase 9: Frontend (Opcional - Fase posterior)

22. **Frontend simplificado** (si se requiere)

    - Opción A: Mantener Angular mínimo (solo reservas)
      - Reemplazar Firebase Auth por Laravel Sanctum
      - Actualizar servicios para usar API Laravel
    - Opción B: Migrar a Blade/Livewire (monolítico completo)
      - Crear vistas Blade para usuarios finales
      - Usar Livewire para interacciones reactivas (filtros, búsqueda, formularios dinámicos)
      - Integrar Pusher con Livewire para actualizaciones en tiempo real
      - Filament ya proporciona panel de administración

## Consideraciones Técnicas

### Base de Datos

- **Función PostgreSQL**: Adaptar `check_court_availability` a `check_resource_availability`
  - Opción A: Mantener como función PostgreSQL (más eficiente)
  - Opción B: Migrar lógica a PHP en `AvailabilityService` (más portable)
- **Constraint EXCLUDE**: Mantener para prevenir solapamientos de reservas
  ```sql
  EXCLUDE USING gist (
    resource_id WITH =,
    tsrange(start, end) WITH &&
  ) WHERE (status != 'cancelled')
  ```

  - Nota: Usar valor del enum `CANCELLED` en lugar de `reservation_status_id`
- **Enums en Base de Datos**: 
  - Campo `status` en `reservations` como VARCHAR con constraint CHECK
  - O usar ENUM nativo de PostgreSQL (depende de preferencia)
- **Triggers**: Mantener trigger para `updated_at` automático
- **Índices**: Crear índices en `resource_id`, `start`, `end`, `status` para consultas rápidas

### Autenticación

- **Laravel Breeze**: Para autenticación web de usuarios finales y operadores
- **Laravel Sanctum**: Para autenticación API (usuarios y IA)
  - Tokens personales para usuarios autenticados
  - Tokens especiales para IA con scope `ai:reservations`
- **Roles**: Implementar con Spatie Laravel Permission o roles simples en tabla `users`

### Broadcasting y Tiempo Real

- **Pusher** (implementación nativa de Laravel):
  - Reemplaza el sistema Relay/Socket.io del proyecto anterior
  - Broadcasting de eventos de reservas (creación, actualización, cancelación)
  - Notificaciones en tiempo real para operadores
  - Actualización automática de disponibilidad en calendarios
  - Configuración mediante `config/broadcasting.php`
  - Uso de eventos Laravel Broadcasting (`ShouldBroadcast`)
  - Canales privados para seguridad (`private-operators`, `private-user.{userId}`)
- **Livewire** (cuando sea conveniente):
  - Para componentes reactivos en panel de administración
  - Actualización de UI sin recargar página
  - Ideal para formularios dinámicos y filtros en tiempo real
  - Integración natural con Filament
  - Usar cuando la reactividad mejore la UX sin complejidad adicional
  - Combinar con Pusher para actualizaciones en tiempo real en componentes Livewire

### API y Swagger

- **Versionado**: Usar `/api/v1/` para permitir futuras versiones
- **Swagger/OpenAPI 3.0**: Documentación completa de endpoints
- **Endpoints IA**: Crear endpoints específicos optimizados para IA:
  - Respuestas estructuradas y predecibles
  - Manejo de errores claro
  - Validaciones explícitas

### Calendarios y Agenda

- **Filament FullCalendar**: Para panel de administración
- **Agenda Service**: Generar slots disponibles basados en:
  - Disponibilidad del recurso
  - Duración del servicio
  - Reservas existentes
- **Vista de disponibilidad**: Mostrar slots libres/ocupados en tiempo real

### Comunicación en Tiempo Real

- **Pusher** (implementación nativa de Laravel):
  - Reemplaza el sistema Relay/Socket.io del proyecto anterior
  - Broadcasting de eventos de reservas (creación, actualización, cancelación)
  - Notificaciones en tiempo real para operadores
  - Actualización automática de disponibilidad en calendarios
  - Configuración mediante `config/broadcasting.php`
  - Uso de eventos Laravel Broadcasting (`ShouldBroadcast`)
- **Livewire** (cuando sea conveniente):
  - Para componentes reactivos en panel de administración
  - Actualización de UI sin recargar página
  - Ideal para formularios dinámicos y filtros en tiempo real
  - Integración natural con Filament
  - Usar cuando la reactividad mejore la UX sin complejidad adicional

### Validaciones Core

- **Disponibilidad**: Verificar que no haya solapamientos (excluyendo canceladas)
- **Tiempo futuro**: No permitir reservas en el pasado
- **Duración**: Calcular `end_time` automáticamente desde `start_time + service.duration_minutes`
- **Recurso activo**: Solo permitir reservas en recursos activos
- **Servicio activo**: Solo permitir reservas con servicios activos

## Archivos Clave a Revisar (Referencia del Proyecto Original)

1. **Modelo de datos**: `functions/db/migrations/001_create_schema.sql`

   - Adaptar tablas `court` → `resource` (unificar con entrenadores)
   - Adaptar `reservation_type` → `service` (unificar con clases)
   - **Convertir** `class` → `service` (las clases ahora son servicios)
   - Eliminar tablas: `enrollment`, `tariff`, `tariff_class`
   - **Importante**: 
     - Los entrenadores (`trainer`) ahora son recursos con `user_id` y `resource_type.is_human = true`
     - Las clases (`class`) ahora son servicios con `duration` y `price`
     - Las reservas estándar (`reservation_type`) ahora son servicios con `duration` y `price`
     - **No hay diferencia entre clase y reserva estándar** - ambos son servicios

2. **Rutas Account**: `functions/routes/account/index.js` y `bookings.js`

   - Simplificar a solo reservas (funciona igual para canchas y entrenadores)

3. **Rutas Admin**: `functions/routes/admin/index.js` y `bookings.js`

   - Adaptar a recursos unificados (canchas + entrenadores)

4. **Rutas Trainer**: `functions/routes/trainer/*`

   - **No eliminar completamente**: La lógica de entrenadores se integra en recursos
   - Los entrenadores pueden ver sus reservas como recursos

5. **Función disponibilidad**: `functions/db/migrations/001_create_schema.sql` (función `check_court_availability`)

   - Adaptar a `check_resource_availability` (funciona para canchas y entrenadores)

6. **Middleware Auth**: `functions/server.js` (líneas 190-247)

   - Reemplazar por Laravel Sanctum

## Enums vs Tablas - Decisión de Diseño

### Tipos como Enums (Fijos del Sistema)

**ReservationStatus** - Enum PHP

- `PENDING` - Pendiente
- `CONFIRMED` - Confirmada  
- `CANCELLED` - Cancelada
- `COMPLETED` - Completada (opcional)

**Ventajas:**

- No requiere tabla adicional
- Valores fijos garantizados por el sistema
- Mejor rendimiento (no JOIN necesario)
- Filament puede usar Select con enum directamente
- Cambios de estado se hacen por acciones, no edición directa

**Implementación:**

```php
// app/Enums/ReservationStatus.php
enum ReservationStatus: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';
    
    public function label(): string { ... }
    public function color(): string { ... }
}
```

### Tipos como Tablas (Editables por Usuario)

**ResourceType** - Tabla

- El operador puede crear tipos de recursos
- Ejemplos: "Cancha de Fútbol", "Entrenador Personal"
- Tiene campo `is_human` para distinguir tipos

**Service** - Tabla (entidad principal, no es un tipo)

- El operador puede crear servicios
- Cada servicio tiene `duration` (en minutos) y `price`

**Ventajas:**

- Flexibilidad para el usuario
- Permite personalización del sistema
- Filament CRUD completo para gestión

## Convenciones de Nombres

### Principio: Una Palabra Descriptiva

**Regla general**: Usar una sola palabra descriptiva en lugar de dos cuando sea posible.

**Ejemplos aplicados:**

- `duration_minutes` → `duration` (el tipo de dato ya indica que es en minutos)
- `start_time` → `start` (el contexto indica que es tiempo)
- `end_time` → `end` (el contexto indica que es tiempo)
- `resource_type_id` → `type_id` (el contexto de la tabla `resources` ya indica que es tipo de recurso)
- `fecha_de_nacimiento` → `birthdate` o `natalicio` (preferir palabra simple)

**Excepciones permitidas:**

- `created_at`, `updated_at` - Estándar de Laravel
- `is_active`, `is_human` - Booleanos con prefijo `is_` son claros y descriptivos
- Nombres de tablas compuestas cuando son necesarias: `resource_types` (tabla de tipos)

**Idioma:**

- Todo el código en **inglés** para evitar problemas de codificación (acentos, ñ, etc.)
- Comentarios y documentación pueden estar en español si es necesario

## Filosofía de Desarrollo: Proyecto Perdurable

### Principios Fundamentales

**1. Calidad sobre Velocidad**

- No es un proyecto "abre fácil" - es un proyecto **perdurable**
- Código limpio, bien estructurado, mantenible a largo plazo
- SOLID principles estrictamente aplicados
- Testing TDD obligatorio (Red-Green-Refactor)
- Documentación completa y actualizada

**2. Minimalismo Intencional**

- Solo lo esencial: Recurso + Servicio + Reserva
- Eliminar complejidad innecesaria
- Una palabra descriptiva cuando sea posible (ej: `duration` no `duration_minutes`)
- Código en inglés para evitar problemas de codificación
- Sin delays artificiales, sin loading states innecesarios
- Sin código comentado - eliminar completamente

**3. Lecciones del Proyecto Anterior (Issue #102)**

- **Problemas críticos encontrados:**
  - Persistencia de estado entre reservas (cookies/estado)
  - Validaciones incompletas que permiten errores
  - Mensajes de error confusos
  - Inconsistencias entre frontend y backend
- **Aplicación al nuevo proyecto:**
  - Validaciones robustas desde el inicio
  - Estado limpio y aislado entre operaciones
  - Mensajes de error claros y específicos
  - Consistencia frontend-backend garantizada
  - Tests que prevengan estos problemas

**4. Estándares de Calidad Estrictos**

- TypeScript strict mode (sin `any`) → PHP strict types
- Cobertura de tests > 80% en código crítico
- Verificación de lints antes de completar
- Sin console.log() en producción → Sin dd(), dump() en producción
- PHPDoc para todos los métodos
- Manejo de errores completo

**5. Arquitectura Pensada para Perdurabilidad**

- Separación clara de responsabilidades (namespaces por directorios)
- Servicios reutilizables y testeables
- Validaciones en múltiples capas (Form Requests, Model Rules, DB Constraints)
- Enums para valores fijos (mejor rendimiento, más seguro)
- Tablas solo para datos editables por usuario

## Estándares de Calidad

Seguir las reglas en `.cursor/rules/quality.mdc` (adaptadas a Laravel):

- No delays artificiales
- Verificar lints antes de completar (`php artisan lint` o equivalente)
- Documentación PHPDoc para todos los métodos
- Manejo de errores completo con respuestas JSON estructuradas
- Tests para todas las funcionalidades (especialmente API)
- Sin `dd()`, `dump()`, o `console.log` en producción
- Validar con `php artisan test` antes de completar

## Prioridades de Implementación

## Filosofía de Desarrollo: Proyecto Perdurable y Minimalista

### Principios Fundamentales Identificados

**1. Calidad sobre Velocidad**

- No es un proyecto "abre fácil" - es un proyecto **perdurable**
- Código limpio, bien estructurado, mantenible a largo plazo
- SOLID principles estrictamente aplicados
- Testing TDD obligatorio (Red-Green-Refactor)
- Documentación completa y actualizada

**2. Minimalismo Intencional**

- Solo lo esencial: Recurso + Servicio + Reserva
- Eliminar complejidad innecesaria
- Una palabra descriptiva cuando sea posible (ej: `duration` no `duration_minutes`)
- Código en inglés para evitar problemas de codificación
- Sin delays artificiales, sin loading states innecesarios
- Sin código comentado - eliminar completamente

**3. Lecciones del Proyecto Anterior (Issue #102)**

- **Problemas críticos encontrados:**
  - Persistencia de estado entre reservas (cookies/estado)
  - Validaciones incompletas que permiten errores
  - Mensajes de error confusos
  - Inconsistencias entre frontend y backend
- **Aplicación al nuevo proyecto:**
  - Validaciones robustas desde el inicio
  - Estado limpio y aislado entre operaciones
  - Mensajes de error claros y específicos
  - Consistencia frontend-backend garantizada
  - Tests que prevengan estos problemas

**4. Estándares de Calidad Estrictos**

- TypeScript strict mode (sin `any`)
- Cobertura de tests > 80% en código crítico
- Verificación de lints antes de completar
- Sin console.log() en producción
- PHPDoc para todos los métodos
- Manejo de errores completo

**5. Arquitectura Pensada para Perdurabilidad**

- Separación clara de responsabilidades (namespaces por directorios)
- Servicios reutilizables y testeables
- Validaciones en múltiples capas (Form Requests, Model Rules, DB Constraints)
- Enums para valores fijos (mejor rendimiento, más seguro)
- Tablas solo para datos editables por usuario

## Características Faltantes Identificadas (Análisis de Sistemas Genéricos)

### Características Críticas para Multi-Caso de Uso

**1. Setup Rápido (PaaS - "Abre Fácil")**

- ✅ **Agregado**: Setup Wizard para configuración inicial
- ✅ **Agregado**: Sistema genérico sin dependencias de caso de uso específico
- **Implementación**: Wizard paso a paso que configura el sistema en < 5 minutos
- **Objetivo**: Cliente despliega en Heroku y en minutos tiene sistema funcional

**2. Múltiples Ubicaciones (Locations/Branches)**

- ✅ **Agregado**: Tabla `locations` con `timezone` por ubicación
- ✅ **Agregado**: `location_id` en `resources` y `reservations`
- **Casos de uso**: Peluquerías con varias sucursales, clínicas multi-sede, gimnasios con múltiples ubicaciones

**3. Horarios de Trabajo y Disponibilidad (Schedules)**

- ✅ **Agregado**: Tabla `schedules` para horarios regulares por día de semana
- ✅ **Agregado**: Tabla `schedule_exceptions` para vacaciones, breaks, cierres
- **Casos de uso**: Peluqueros con horarios diferentes por día, doctores con breaks para almuerzo

**4. Buffer Time (Tiempo de Preparación/Limpieza)**

- ✅ **Agregado**: `buffer_before` y `buffer_after` en tabla `services`
- **Casos de uso**: Peluquería necesita 5 min para limpiar entre clientes, consultorio médico necesita 10 min para preparar

**5. Capacidad y Reservas Grupales**

- ✅ **Agregado**: Campo `capacity` en `resources` y `services`
- ✅ **Agregado**: Campo `client_count` en `reservations`
- **Casos de uso**: Clases grupales (yoga, fitness), consultorios compartidos, salones de eventos

**6. Citas Recurrentes (Recurring Appointments)**

- ✅ **Agregado**: Tabla `recurring_rules` con frecuencia, intervalo, fin
- **Casos de uso**: Clases semanales, terapia mensual, entrenamiento personal recurrente

**7. Lista de Espera (Waitlist)**

- ✅ **Agregado**: Tabla `waitlist` con notificaciones automáticas
- **Casos de uso**: Cuando un slot está ocupado, cliente puede entrar en lista de espera

**8. Políticas de Cancelación Configurables**

- ✅ **Agregado**: Tabla `cancellation_policies` con anticipación mínima, reembolsos, penalizaciones
- **Casos de uso**: Diferentes políticas por servicio (consulta médica vs. corte de cabello)

**9. Recordatorios Automáticos (Reminders)**

- ✅ **Agregado**: Tabla `reminders` con configuración de email/SMS/push
- **Casos de uso**: Recordatorio 24h antes, 2h antes, confirmación inmediata

**10. Campos Personalizables (Metadata con KeyValue)**

- ✅ **Agregado**: Campo `metadata` (JSON) en `resources`, `services`, y `reservations`
- ✅ **Implementación**: Usar componente KeyValue de Filament para editar metadatos directamente en formularios
- **Casos de uso**: Peluquería necesita "Tipo de corte", médico necesita "Motivo de consulta", veterinario necesita "Tipo de mascota"
- **Ventaja**: Sin necesidad de tablas adicionales, más flexible y simple

**11. Manejo de Zonas Horarias**

- ✅ **Agregado**: Campo `timezone` en `locations` y `reservations`
- **Casos de uso**: Negocios con múltiples ubicaciones en diferentes zonas horarias

**12. Pagos y Depósitos (Opcional pero Importante)**

- ⚠️ **Considerar**: Tabla `payments` con depósitos, pagos parciales, reembolsos
- **Casos de uso**: Requerir depósito para reservar, pagos parciales, reembolsos por cancelación

### Características Secundarias (Fase 2)

**13. Rescheduling (Reprogramación)**

- ✅ **Agregado**: Campo `parent_reservation_id` para rastrear reprogramaciones
- **Implementación**: Permitir reprogramar sin cancelar (mantener historial)

**14. Reviews/Calificaciones**

- ⚠️ **Considerar**: Tabla `reviews` para feedback post-servicio
- **Casos de uso**: Clientes califican servicio, peluquero, doctor

**15. Integración con Calendarios Externos**

- ⚠️ **Considerar**: Sincronización con Google Calendar, Outlook
- **Casos de uso**: Evitar doble reserva, sincronizar disponibilidad

**16. Notificaciones en Tiempo Real**

- ✅ **Ya incluido**: Pusher para broadcasting
- **Implementación**: Notificar cuando se cancela un slot (para waitlist)

**17. Setup Wizard (Onboarding Rápido)**

- ⚠️ **CRÍTICO para PaaS**: Wizard de configuración inicial
- **Pasos sugeridos**:

  1. Información básica del negocio (nombre, tipo)
  2. Crear primera ubicación
  3. Crear tipos de recursos
  4. Crear recursos iniciales
  5. Crear servicios
  6. Configurar horarios
  7. Listo para usar

## Ideas Extraídas del Repositorio de Referencia

### Estructura de Datos y Validaciones

1. **Validación de solapamiento** (de `UniqueBookingRule`):

   - Validar que recurso no esté ocupado
   - Validar que cliente no tenga otra reserva en el mismo horario (opcional)
   - Usar `whereBetween` para detectar solapamientos en rangos de tiempo
   - **Aplicación**: Adaptar esta lógica a nuestro `AvailabilityService`

2. **Separación fecha/hora vs TIMESTAMP**:

   - Repositorio usa: `date` (DATE) + `start_time` (TIME) + `end_time` (TIME)
   - Nuestro plan usa: `start` (TIMESTAMP) + `end` (TIMESTAMP calculado)
   - **Decisión**: Mantener TIMESTAMP (más flexible, permite validaciones más simples)

### API y Swagger

1. **OpenAPI Attributes inline**: Usar `#[OA\Get]`, `#[OA\Post]` directamente en controladores

   - **Aplicación**: Usar el mismo patrón para documentación Swagger
   - **Ejemplo del repositorio**: `BookingController` con atributos OpenAPI completos

2. **Cargar relaciones en respuestas**: Siempre usar `->with(['client', 'user'])` para evitar N+1

   - **Aplicación**: Cargar `resource`, `service`, `user` en respuestas API

### Filament y UI

1. **FullCalendar Widget**: Usar `saade/filament-fullcalendar` con método `fetchEvents()`

   - Recibe `$fetchInfo['start']` y `$fetchInfo['end']` para filtrar por rango
   - Retorna array con `id`, `title`, `start`, `end`, `backgroundColor`
   - **Aplicación**: Implementar widget similar para calendario de reservas

2. **Enums con Filament Contracts**: Implementar `HasLabel`, `HasIcon`, `HasColor`

   - **Aplicación**: Agregar estos contracts a nuestro `ReservationStatus` enum
   - **Beneficio**: Integración automática con Filament (colores, iconos en selects)

3. **Lapso de tiempo para TimePicker**: Array estático de horarios para datalist

   - **Aplicación**: Generar slots dinámicamente basados en `service.duration` (más flexible)

### Roles y Permisos

1. **Roles como Enum**: `Roles::Administrator`, `Roles::Assistant`, `Roles::Professional`

   - **Aplicación**: Crear enum similar
   - **Mapeo**: Administrator → Admin, Assistant → Operator, Professional → Resource

2. **Métodos helper en User**: `isAdmin()`, `isOperator()`, `isProfessional()`

   - **Aplicación**: Agregar métodos similares en nuestro modelo User

### Estados de Reserva

1. **Estados más detallados en referencia**: Application, Reserved, Confirmed, Attend, NoShow, Reschedule, Cancelled

   - **Nuestro plan inicial**: PENDING, CONFIRMED, CANCELLED, COMPLETED
   - **Consideración**: Agregar estados adicionales si son necesarios (fase opcional)

### Notificaciones y Activity Log

1. **Notificaciones automáticas con Pusher**: Usar eventos Laravel Broadcasting en modelos

   - **Aplicación**: Emitir eventos broadcast cuando se crean/actualizan reservas
   - Usar `ShouldBroadcast` en eventos para notificaciones en tiempo real
   - Integrar con Livewire para actualizar UI automáticamente
   - Considerar notificaciones automáticas (fase opcional)

2. **Activity Log**: Usar Spatie Activity Log para auditoría

   - **Aplicación**: Considerar agregar activity log (fase opcional)

### Fase Crítica (MVP para IA)

1. Esquema de base de datos simplificado
2. Modelos core (Resource, Service, Reservation) con enums
3. API V1 con Swagger usando OpenAPI Attributes (como referencia)
4. Servicio de disponibilidad con lógica de solapamiento (adaptada de UniqueBookingRule)
5. Documentación Swagger completa

### Fase Secundaria

6. Panel Filament para operadores
7. FullCalendar widget para visualización de reservas (usando patrón del repositorio)
8. Autenticación web para usuarios finales
9. Validaciones de solapamiento robustas (adaptadas de UniqueBookingRule)
10. Enums con Filament Contracts (HasLabel, HasIcon, HasColor)

### Fase Opcional

11. Notificaciones automáticas con Pusher (usando eventos ShouldBroadcast)
12. Activity Log para auditoría (Spatie)
13. Permisos granulares (sistema Perm)
14. Estados adicionales (Attend, NoShow, Reschedule)
15. Frontend completo

## Análisis de Sistemas de Reservas Genéricos - Características Encontradas

### Resumen de Investigación

Se analizaron múltiples sistemas de reservas genéricos (Calendly, Acuity, Microsoft Bookings, sistemas open source) y modelos de datos de casos de uso específicos (médicos, dentales, salones, veterinarios, gimnasios). A continuación se listan las características críticas que deben incluirse para hacer el sistema verdaderamente genérico.

### Características Críticas Identificadas (Ya Agregadas al Plan)

**1. Múltiples Ubicaciones (Locations/Branches)**

- ✅ Tabla `locations` con `timezone` por ubicación
- ✅ `location_id` en `resources`, `services`, `reservations`
- **Casos de uso**: Peluquerías con varias sucursales, clínicas multi-sede, gimnasios con múltiples ubicaciones

**2. Horarios de Trabajo y Disponibilidad (Schedules)**

- ✅ Tabla `schedules` para horarios regulares por día de semana
- ✅ Tabla `schedule_exceptions` para vacaciones, breaks, cierres
- **Casos de uso**: Peluqueros con horarios diferentes por día, doctores con breaks para almuerzo

**3. Buffer Time (Tiempo de Preparación/Limpieza)**

- ✅ `buffer_before` y `buffer_after` en tabla `services`
- **Casos de uso**: Peluquería necesita 5 min para limpiar entre clientes, consultorio médico necesita 10 min para preparar

**4. Capacidad y Reservas Grupales**

- ✅ Campo `capacity` en `resources` y `services`
- ✅ Campo `client_count` en `reservations`
- **Casos de uso**: Clases grupales (yoga, fitness), consultorios compartidos, salones de eventos

**5. Citas Recurrentes (Recurring Appointments)**

- ✅ Tabla `recurring_rules` con frecuencia, intervalo, fin
- **Casos de uso**: Clases semanales, terapia mensual, entrenamiento personal recurrente

**6. Lista de Espera (Waitlist)**

- ✅ Tabla `waitlist` con notificaciones automáticas
- **Casos de uso**: Cuando un slot está ocupado, cliente puede entrar en lista de espera

**7. Políticas de Cancelación Configurables**

- ✅ Tabla `cancellation_policies` con anticipación mínima, reembolsos, penalizaciones
- **Casos de uso**: Diferentes políticas por servicio (consulta médica vs. corte de cabello)

**8. Recordatorios Automáticos (Reminders)**

- ✅ Tabla `reminders` con configuración de email/SMS/push
- **Casos de uso**: Recordatorio 24h antes, 2h antes, confirmación inmediata

**9. Campos Personalizables (Metadata con KeyValue)**

- ✅ Campo `metadata` (JSON) en `resources`, `services`, y `reservations`
- ✅ Componente KeyValue de Filament para edición directa
- **Casos de uso**: Peluquería necesita "Tipo de corte", médico necesita "Motivo de consulta", veterinario necesita "Tipo de mascota"
- **Ventaja**: Sin tablas adicionales, más flexible y simple

**10. Manejo de Zonas Horarias**

- ✅ Campo `timezone` en `locations` y `reservations`
- **Casos de uso**: Negocios con múltiples ubicaciones en diferentes zonas horarias

**11. Setup Wizard (Onboarding Rápido - "Abre Fácil")**

- ✅ Wizard paso a paso para configuración inicial
- **Pasos sugeridos**:

  1. Información básica del negocio (nombre, tipo de negocio)
  2. Crear primera ubicación
  3. Crear tipos de recursos
  4. Crear recursos iniciales
  5. Crear servicios
  6. Configurar horarios básicos
  7. Configurar políticas de cancelación (opcional)
  8. Listo para usar

- **Objetivo**: Sistema funcional en < 5 minutos después del despliegue

### Características Opcionales (Fase 2 o Futuro)

**12. Pagos y Depósitos**

- ⚠️ **Considerar**: Tabla `payments` con depósitos, pagos parciales, reembolsos
- **Casos de uso**: Requerir depósito para reservar, pagos parciales, reembolsos por cancelación

**13. Rescheduling (Reprogramación Mejorada)**

- ✅ Campo `parent_reservation_id` para rastrear reprogramaciones
- **Implementación**: Permitir reprogramar sin cancelar (mantener historial)

**14. Reviews/Calificaciones**

- ⚠️ **Considerar**: Tabla `reviews` para feedback post-servicio
- **Casos de uso**: Clientes califican servicio, peluquero, doctor

**15. Integración con Calendarios Externos**

- ⚠️ **Considerar**: Sincronización con Google Calendar, Outlook
- **Casos de uso**: Evitar doble reserva, sincronizar disponibilidad

**16. Notificaciones en Tiempo Real**

- ✅ Ya incluido: Pusher para broadcasting
- **Implementación**: Notificar cuando se cancela un slot (para waitlist)

### Lecciones de Sistemas Existentes

**De rinvex/laravel-bookings (abandonado pero útil):**

- Trait `Bookable` para recursos
- Trait `HasBookings` para usuarios/clientes
- Sistema de Rates (precios variables según duración)
- Custom Prices (precios por día/hora específica)
- **Aplicación**: Considerar traits similares para nuestro sistema

**De modelos de datos médicos/dentales:**

- Separación entre `service_booked` (lo que se reservó) y `service_provided` (lo que se dio)
- Precio esperado vs. precio final (puede cambiar)
- **Aplicación**: Considerar si necesitamos esta separación (fase opcional)

**De Calendly/Acuity:**

- Disponibilidad por tipo de servicio (in-person vs. virtual)
- Límites de anticipación configurables
- **Aplicación**: Ya incluido con `max_advance_days` y `min_advance_hours`

### Priorización para MVP

**Fase 1 - MVP Crítico (Para IA y Funcionalidad Básica):**

1. Esquema de base de datos genérico (sin tenant_id)
2. Modelos core (Resource, Service, Reservation, Location)
3. Horarios básicos (Schedule)
4. API V1 con Swagger
5. Servicio de disponibilidad
6. Setup Wizard básico

**Fase 2 - Características Genéricas Esenciales:**

7. Buffer time en servicios
8. Capacidad y reservas grupales
9. Schedule exceptions (vacaciones, breaks)
10. Políticas de cancelación básicas
11. Recordatorios automáticos (email)
12. Campos personalizables básicos

**Fase 3 - Características Avanzadas:**

13. Citas recurrentes
14. Lista de espera
15. Rescheduling mejorado
16. Integración con calendarios externos
17. Pagos y depósitos
18. Reviews/calificaciones