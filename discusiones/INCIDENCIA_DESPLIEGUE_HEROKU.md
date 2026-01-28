# 🚀 Despliegue a Heroku - Configuración de Entornos

## Descripción

Configurar y desplegar la aplicación Reservas a Heroku con soporte para múltiples entornos (development, staging, production).

## Objetivos

- ✅ Configurar despliegue automático a Heroku
- ✅ Establecer 3 entornos: development, staging, production
- ✅ Configurar variables de entorno por entorno
- ✅ Añadir botón de despliegue rápido en README
- ✅ Documentar proceso de despliegue

## Entornos Requeridos

### 1. Development (Local)
- Base de datos: PostgreSQL local
- Variables: `.env` local
- Propósito: Desarrollo local

### 2. Staging
- Plataforma: Heroku
- Base de datos: JawsDB (MySQL) - plan básico
- Redis: Upstash Redis - plan free
- Propósito: Testing y QA antes de producción

### 3. Production
- Plataforma: Heroku
- Base de datos: JawsDB (MySQL) - plan kitefin
- Redis: Upstash Redis - plan free
- Propósito: Entorno de producción

## Tareas

### Fase 1: Configuración de Entornos
- [ ] Crear aplicación Heroku para staging
- [ ] Crear aplicación Heroku para production
- [ ] Configurar buildpacks (PHP + Node.js) en ambas apps
- [ ] Configurar addons (JawsDB, Upstash Redis) en ambas apps

### Fase 2: Variables de Entorno
- [ ] Configurar variables de entorno para staging
- [ ] Configurar variables de entorno para production
- [ ] Documentar diferencias entre entornos
- [ ] Configurar APP_ENV, APP_DEBUG por entorno

### Fase 3: Despliegue
- [ ] Configurar GitHub Actions para despliegue automático (opcional)
- [ ] Configurar despliegue manual desde CLI
- [ ] Probar despliegue en staging
- [ ] Probar despliegue en production

### Fase 4: Verificación
- [ ] Verificar que las migraciones se ejecutan correctamente
- [ ] Verificar que los seeders funcionan
- [ ] Verificar que los assets se construyen correctamente
- [ ] Verificar acceso a `/setup` en ambos entornos

### Fase 5: Documentación
- [ ] Añadir botón de despliegue rápido en README
- [ ] Documentar proceso de despliegue manual
- [ ] Documentar configuración de entornos
- [ ] Crear guía de troubleshooting

## Variables de Entorno por Entorno

### Staging
- `APP_ENV=staging`
- `APP_DEBUG=true`
- `APP_URL=https://reservas-staging.herokuapp.com`
- `LOG_LEVEL=debug`

### Production
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://reservas-paas.herokuapp.com`
- `LOG_LEVEL=error`

## Notas

- El build de assets debe ejecutarse durante el build phase (heroku-postbuild)
- Las migraciones se ejecutan en postdeploy
- El sistema debe permitir acceso a `/setup` si las migraciones no se han ejecutado
