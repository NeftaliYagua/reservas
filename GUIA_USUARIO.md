# 📖 Guía de Usuario - Sistema de Reservas

## 🎯 Bienvenido

Esta guía te ayudará a usar el Sistema de Reservas por primera vez. Te guiará paso a paso desde la instalación inicial hasta crear tu primera reserva.

---

## 🚀 Primera Instalación

### Paso 1: Acceder a la Instalación

1. Abre tu navegador y ve a: `http://localhost:8000/setup`
2. Verás la página de **"Configuración Inicial del Sistema"**

### Paso 2: Completar el Wizard de Instalación

El proceso de instalación tiene **4 pasos**:

#### **Paso 1: Crear Superusuario** 👤
- **Nombre completo**: Tu nombre completo
- **Correo electrónico**: El email que usarás para iniciar sesión (ej: `admin@tudominio.com`)
- **Contraseña**: Mínimo 8 caracteres
- **Confirmar contraseña**: Repite la contraseña

> ⚠️ **Importante**: Esta cuenta tendrá acceso completo al sistema. Guárdala en un lugar seguro.

#### **Paso 2: Información Jurídica** 📄
- **Nombre comercial**: Nombre de tu negocio
- **Registro de comercio**: (Opcional) Número de registro comercial
- **Dirección legal**: Dirección completa de tu negocio
- **Teléfono principal**: Número de contacto
- **Email de contacto**: Email para comunicación con clientes
- **NIT/RUT**: (Opcional) Número de identificación tributaria

#### **Paso 3: Primera Ubicación** 📍
- **Nombre de la ubicación**: (Opcional) Nombre de tu primera sucursal o ubicación
- **Dirección**: (Opcional) Dirección de la ubicación

> 💡 **Nota**: Puedes agregar más ubicaciones después de la instalación.

#### **Paso 4: Resumen** ✅
- Revisa toda la información ingresada
- Haz clic en **"Finalizar Instalación"**

### Paso 3: Iniciar Sesión

Después de completar la instalación, serás redirigido a la página de inicio de sesión:

1. Ingresa el **correo electrónico** que creaste en el Paso 1
2. Ingresa tu **contraseña**
3. Haz clic en **"Iniciar sesión"**

---

## 👥 Roles de Usuario

El sistema tiene **5 tipos de usuarios** con diferentes niveles de acceso:

| Rol | Descripción | Acceso |
|-----|-------------|--------|
| **Cliente** | Usuarios que hacen reservas | Panel de cliente, ver disponibilidad, crear reservas |
| **Recurso** | Personal que presta servicios | Panel de recursos, ver sus reservas asignadas |
| **Operador** | Personal administrativo | Panel de operador, gestionar reservas, usuarios, recursos |
| **Administrador** | Gestión avanzada | Panel de operador + configuraciones avanzadas |
| **Superusuario** | Acceso total | Todos los paneles, configuración del sistema |

---

## 🎨 Paneles Disponibles

### 🔵 Panel de Cliente (`/client/dashboard`)

**Acceso**: Usuarios con rol **Cliente**

**Funcionalidades**:
- **Dashboard**: Vista general de tus reservas
- **Mis Reservas**: Ver, crear y gestionar tus reservas
- **Disponibilidad**: Calendario con horarios disponibles
- **Crear Reserva**: Formulario para hacer nuevas reservas

**Cómo usar**:
1. Inicia sesión con una cuenta de cliente
2. Ve a `/client/dashboard` o haz clic en "Panel de Cliente" en el menú
3. Explora las opciones del menú lateral

### ⚙️ Panel de Operador (`/operator`)

**Acceso**: Usuarios con rol **Operador**, **Administrador** o **Superusuario**

**Funcionalidades principales**:
- **Reservas**: Gestionar todas las reservas del sistema
- **Usuarios**: Crear y administrar usuarios (clientes, operadores, recursos)
- **Recursos**: Gestionar recursos disponibles para reservar
- **Servicios**: Configurar servicios ofrecidos
- **Ubicaciones**: Administrar ubicaciones/sucursales
- **Calendario**: Vista de calendario de todas las reservas

**Cómo usar**:
1. Inicia sesión con una cuenta de operador o superior
2. Ve a `/operator` o haz clic en "Panel de Operador" en el menú
3. Usa el menú lateral para navegar entre secciones

### 🔴 Panel Sudo (`/sudo`)

**Acceso**: Solo **Superusuario**

**Funcionalidades**:
- **Configuración del Sistema**: Ajustes generales
- **Configuración Legal**: Editar información jurídica
- **Usuarios**: Gestión completa de usuarios
- **Configuración Avanzada**: Opciones del sistema

**Cómo usar**:
1. Inicia sesión con la cuenta de superusuario creada durante la instalación
2. Ve a `/sudo` o haz clic en "Panel Sudo" en el menú
3. Accede a configuraciones avanzadas del sistema

---

## 📅 Crear tu Primera Reserva

### Como Cliente:

1. **Inicia sesión** con una cuenta de cliente
2. Ve a **"Crear Reserva"** (`/client/reservations/create`)
3. Completa el formulario:
   - Selecciona la **ubicación**
   - Elige el **recurso** (ej: sala de reuniones, cancha, etc.)
   - Selecciona el **servicio**
   - Elige **fecha y hora de inicio**
   - Elige **fecha y hora de fin**
   - Ingresa **cantidad de personas** (si aplica)
   - Agrega **notas** (opcional)
4. Haz clic en **"Crear Reserva"**

### Como Operador (crear reserva para un cliente):

1. Inicia sesión en el **Panel de Operador**
2. Ve a **"Reservas"** → **"Crear"**
3. Selecciona el **cliente** para quien haces la reserva
4. Completa el resto del formulario igual que arriba
5. Haz clic en **"Crear"**

---

## 🔧 Configuración Inicial Recomendada

Después de la instalación, te recomendamos configurar:

### 1. Crear Recursos
- Ve al **Panel de Operador** → **"Recursos"**
- Haz clic en **"Crear"**
- Completa la información del recurso (nombre, descripción, ubicación)
- Guarda

### 2. Crear Servicios
- Ve al **Panel de Operador** → **"Servicios"**
- Haz clic en **"Crear"**
- Define el servicio (nombre, duración, precio si aplica)
- Guarda

### 3. Crear Usuarios
- Ve al **Panel de Operador** → **"Usuarios"**
- Haz clic en **"Crear"**
- Completa los datos del usuario
- Selecciona el **rol** apropiado
- Guarda

### 4. Configurar Horarios
- Ve al **Panel de Operador** → **"Horarios"** (si está disponible)
- Configura los horarios de disponibilidad para cada recurso

---

## 🆘 Solución de Problemas Comunes

### No puedo acceder a `/setup`
- **Problema**: El sistema ya está instalado
- **Solución**: Inicia sesión con tu cuenta de superusuario y ve a `/sudo/setup` para editar la configuración

### Olvidé mi contraseña
- Haz clic en **"¿Olvidaste tu contraseña?"** en la página de login
- Ingresa tu correo electrónico
- Revisa tu email para el enlace de restablecimiento

### No veo el panel que necesito
- Verifica que tu usuario tenga el **rol correcto**
- Solo los superusuarios pueden cambiar roles (Panel Sudo → Usuarios)

### Los estilos no se ven bien
- Asegúrate de que los assets estén compilados: `npm run build`
- Limpia la caché: `php artisan optimize:clear`

---

## 📚 Recursos Adicionales

### URLs Importantes:
- **Instalación**: `/setup`
- **Login**: `/login`
- **Registro**: `/register`
- **Panel Cliente**: `/client/dashboard`
- **Panel Operador**: `/operator`
- **Panel Sudo**: `/sudo`

### Comandos Útiles (para desarrolladores):
```bash
# Compilar assets
npm run build

# Limpiar caché
php artisan optimize:clear

# Ejecutar migraciones
php artisan migrate

# Ver rutas disponibles
php artisan route:list
```

---

## ✅ Checklist Post-Instalación

- [ ] Completar wizard de instalación
- [ ] Iniciar sesión con cuenta de superusuario
- [ ] Crear al menos un recurso
- [ ] Crear al menos un servicio
- [ ] Crear usuarios de prueba (cliente, operador)
- [ ] Probar crear una reserva como cliente
- [ ] Verificar que los operadores puedan gestionar reservas

---

## 💡 Consejos

1. **Empieza simple**: Crea primero un recurso y un servicio básico para probar
2. **Usa datos reales**: En el paso de información jurídica, usa datos reales si planeas usar esto en producción
3. **Guarda tus credenciales**: La cuenta de superusuario es importante, guárdala en un lugar seguro
4. **Explora los paneles**: Cada rol tiene acceso diferente, explora para entender las capacidades

---

## 🎉 ¡Listo!

Ya estás listo para usar el Sistema de Reservas. Si tienes dudas o problemas, consulta la documentación técnica o contacta al equipo de desarrollo.

**¡Feliz uso!** 🚀
