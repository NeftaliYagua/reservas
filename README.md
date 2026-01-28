# Sistema de Reservas Genérico PaaS

Sistema de reservas genérico construido con Laravel 11, Filament 5 y Livewire. Diseñado como PaaS (Platform as a Service) para múltiples casos de uso: peluquerías, consultorios médicos, veterinarios, entrenadores, canchas deportivas y cualquier negocio basado en reservas de tiempo.

## 🚀 Características Principales

- **Arquitectura PaaS**: Cada cliente despliega su propia instancia independiente
- **Setup Rápido**: Instalador tipo WordPress que configura el sistema en minutos
- **4 Paneles de Control**:
  - **Cliente**: Panel para usuarios finales (Laravel + Livewire)
  - **Recurso**: Panel para recursos humanos (barberos, médicos, entrenadores) - Filament
  - **Operador**: Panel para operadores y administradores - Filament
  - **Superusuario**: Panel de control total del sistema - Filament
- **Sistema Genérico**: Funciona para múltiples casos de uso sin modificaciones
- **API con Swagger**: Integración completa para IA y sistemas externos
- **Tiempo Real**: Broadcasting con Pusher y componentes reactivos con Livewire

## 🏗️ Arquitectura

### Tecnologías

- **Backend**: Laravel 11+
- **Admin Panels**: Filament 5.x
- **Frontend Cliente**: Livewire
- **Base de Datos**: PostgreSQL
- **Broadcasting**: Pusher
- **API Documentation**: Swagger/OpenAPI 3.0

### Concepto del Sistema

El sistema se basa en tres entidades principales:

1. **Recurso** (Resource): Limitado por disponibilidad
   - Puede ser físico (cancha, sala) o humano (entrenador, médico, peluquero)
   
2. **Servicio** (Service): Limitado por duración y precio
   - Unifica clases, reservas estándar, servicios de peluquería, consultas médicas
   
3. **Reserva** (Reservation): Conecta recurso + servicio + tiempo

## 📋 Requisitos

- PHP 8.2+
- PostgreSQL 14+
- Composer
- Node.js y NPM (para assets)

## 🔧 Instalación

1. Clonar el repositorio:
```bash
git clone https://github.com/cortex-ia-com-co/reservas.git
cd reservas
```

2. Instalar dependencias:
```bash
composer install
npm install
```

3. Configurar entorno:
```bash
cp .env.example .env
php artisan key:generate
```

4. Configurar base de datos en `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=reservas
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

5. Ejecutar migraciones:
```bash
php artisan migrate
```

6. Acceder al instalador:
```
http://tu-dominio.com/setup
```

El instalador guiará la configuración inicial del sistema (similar a WordPress).

## 📚 Documentación

La documentación completa del plan de desarrollo y arquitectura está disponible en:

- **[PLAN.md](PLAN.md)**: Plan completo de desarrollo en la raíz del repositorio
- **[Issue #1](https://github.com/cortex-ia-com-co/reservas/issues/1)**: Referencia al plan
- **[Discusiones de GitHub](https://github.com/cortex-ia-com-co/reservas/discussions)**: Para discusiones detalladas

## 🎯 Casos de Uso

Este sistema está diseñado para funcionar con:

- 🏋️ Gimnasios y entrenadores personales
- 💇 Peluquerías y salones de belleza
- 🏥 Consultorios médicos y odontológicos
- 🐾 Veterinarios
- ⚽ Canchas deportivas
- 📅 Cualquier negocio basado en reservas de tiempo

## 🔐 Roles y Permisos

- **CLIENT**: Cliente final que hace reservas
- **STAFF**: Recurso humano (barbero, médico, entrenador)
- **OPERATOR**: Operador que gestiona operaciones del día a día
- **ADMIN**: Administrador con permisos de parametrización (precios, horarios, etc.)
- **SUPERUSER**: Superusuario con control total del sistema

## 🛠️ Desarrollo

### Estructura del Proyecto

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/V1/          # API para IA y sistemas externos
│   │   ├── Client/          # Panel Cliente
│   │   └── ...
│   └── Middleware/
├── Models/
├── Enums/                   # Enums con HasLabel, HasIcon, HasColor
├── Services/                # Lógica de negocio
├── Livewire/                # Componentes Livewire
└── Filament/
    ├── ResourcePanel.php    # Panel Recurso
    ├── OperatorPanel.php    # Panel Operador
    └── SudoPanel.php        # Panel Superusuario
```

### Testing

```bash
php artisan test
```

## 📝 Licencia

Este proyecto es propiedad de Cortex IA.

## 🤝 Contribuir

Para contribuir, por favor abre un issue o pull request.

## 📧 Contacto

Para soporte, contacta a: soporte@cortex-ia.com.co

---

Desarrollado con ❤️ por Cortex IA
