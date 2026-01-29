# 🔍 Análisis: Prevención de Overlap de Reservaciones

## Descripción

Análisis de cómo se previene el solapamiento (overlap) de reservaciones en los proyectos legacy y comparación con la implementación actual.

## Objetivo

Mejorar la lógica de prevención de overlap en el sistema actual basándose en las mejores prácticas encontradas en los proyectos legacy.

---

## 📊 Comparación de Implementaciones

### 1. **reservas-legacy** (`UniqueCalendarRule.php` y `UniqueBookingRule.php`)

**Enfoque**: Validación a nivel de aplicación usando reglas de Laravel

**Lógica de Overlap**:
```php
$bookings->where(function (Builder $query) use ($start_time, $end_time) {
    $query->whereBetween('start_time', [$start_time, $end_time])
        ->orWhereBetween('end_time', [$start_time, $end_time]);
});
```

**Problema**: ❌ **Incompleto** - No detecta cuando una reserva nueva está completamente contenida dentro de una existente.

**Ejemplo de fallo**:
- Reserva existente: 10:00 - 12:00
- Reserva nueva: 10:30 - 11:30
- ❌ No se detecta el overlap porque ni el inicio ni el fin están "between" los extremos

---

### 2. **unosportclub** (`functions/db/migrations/`)

**Enfoque**: Validación a nivel de base de datos usando triggers y constraints

#### A. Trigger `check_reservation_overlap()`

**Lógica de Overlap**:
```sql
IF EXISTS (
  SELECT 1 FROM reservation
  WHERE court_id = NEW.court_id
    AND id != COALESCE(NEW.id, 0)
    AND checking IS NOT NULL
    AND checkout IS NOT NULL
    AND checking < NEW.checkout      -- ✅ Condición correcta
    AND checkout > NEW.checking      -- ✅ Condición correcta
) THEN
  RAISE EXCEPTION 'La cancha ya está reservada...';
END IF;
```

**Ventajas**: ✅ **Correcto** - Detecta todos los casos de overlap

#### B. Constraint EXCLUDE de PostgreSQL

**Lógica de Overlap**:
```sql
ALTER TABLE reservation
  ADD CONSTRAINT reservation_no_overlap
  EXCLUDE USING gist (
    court_id WITH =,
    tsrange(checking, checkout) WITH &&
  )
  WHERE (checking IS NOT NULL AND checkout IS NOT NULL);
```

**Ventajas**: ✅✅ **Óptimo** - Previene overlap a nivel de base de datos, incluso en operaciones concurrentes

#### C. Función `check_court_availability()`

**Lógica de Overlap**:
```sql
WHERE r.court_id = p_court_id
  AND r.checking IS NOT NULL
  AND r.checkout IS NOT NULL
  AND r.checking < v_checkout_ts    -- ✅ Condición correcta
  AND r.checkout > v_checking_ts    -- ✅ Condición correcta
  AND (p_reservation_id IS NULL OR r.id != p_reservation_id)
  AND (rs.name IS NULL OR LOWER(rs.name) != 'cancelada');
```

**Ventajas**: ✅ **Correcto** - También excluye reservas canceladas

---

### 3. **reservas (actual)** (`AvailabilityService.php`)

**Enfoque**: Validación a nivel de aplicación usando Eloquent

**Lógica de Overlap** (`hasOverlappingReservations()`):
```php
return Reservation::where('resource_id', $resource->id)
    ->where('status', '!=', ReservationStatus::CANCELLED)
    ->where(function ($query) use ($start, $end) {
        $query->whereBetween('start', [$start, $end])      // Caso 1: inicio dentro
            ->orWhereBetween('end', [$start, $end])         // Caso 2: fin dentro
            ->orWhere(function ($q) use ($start, $end) {    // Caso 3: contiene completamente
                $q->where('start', '<=', $start)
                    ->where('end', '>=', $end);
            });
    })
    ->exists();
```

**Problema**: ⚠️ **Funcional pero complejo** - La lógica es correcta pero más verbosa que la condición simple.

**Mejora propuesta**: Usar la condición simple y correcta:
```php
->where('start', '<', $end)
->where('end', '>', $start)
```

---

## ✅ Condición Correcta para Detectar Overlap

Dos rangos de tiempo se solapan si y solo si:

```
start_nueva < end_existente AND end_nueva > start_existente
```

O en SQL/Eloquent:
```php
->where('start', '<', $newEnd)
->where('end', '>', $newStart)
```

**Casos que cubre**:
1. ✅ Reserva nueva empieza antes y termina durante la existente
2. ✅ Reserva nueva empieza durante y termina después de la existente
3. ✅ Reserva nueva está completamente contenida en la existente
4. ✅ Reserva nueva contiene completamente la existente
5. ✅ Reserva nueva empieza exactamente cuando termina la existente (no overlap)
6. ✅ Reserva nueva termina exactamente cuando empieza la existente (no overlap)

---

## 🔧 Mejoras Propuestas

### 1. Simplificar `hasOverlappingReservations()` en `AvailabilityService`

**Actual**:
```php
protected function hasOverlappingReservations(
    Resource $resource,
    Carbon $start,
    Carbon $end
): bool {
    return Reservation::where('resource_id', $resource->id)
        ->where('status', '!=', ReservationStatus::CANCELLED)
        ->where(function ($query) use ($start, $end) {
            $query->whereBetween('start', [$start, $end])
                ->orWhereBetween('end', [$start, $end])
                ->orWhere(function ($q) use ($start, $end) {
                    $q->where('start', '<=', $start)
                        ->where('end', '>=', $end);
                });
        })
        ->exists();
}
```

**Propuesta**:
```php
protected function hasOverlappingReservations(
    Resource $resource,
    Carbon $start,
    Carbon $end,
    ?int $excludeReservationId = null
): bool {
    return Reservation::where('resource_id', $resource->id)
        ->where('status', '!=', ReservationStatus::CANCELLED)
        ->when($excludeReservationId, fn($q) => $q->where('id', '!=', $excludeReservationId))
        ->where('start', '<', $end)
        ->where('end', '>', $start)
        ->exists();
}
```

**Ventajas**:
- ✅ Más simple y legible
- ✅ Más eficiente (menos condiciones)
- ✅ Más fácil de entender
- ✅ Incluye parámetro para excluir una reserva (útil en updates)

### 2. Corregir `rescheduleReservation()` en `ReservationService`

**Actual**:
```php
$hasOverlap = \App\Models\Reservation::where('resource_id', $resource->id)
    ->where('id', '!=', $reservation->id)
    ->where('status', '!=', \App\Enums\ReservationStatus::CANCELLED)
    ->where(function ($query) use ($bufferStart, $newEnd) {
        $query->whereBetween('start', [$bufferStart, $newEnd])
            ->orWhereBetween('end', [$bufferStart, $newEnd])
            ->orWhere(function ($q) use ($bufferStart, $newEnd) {
                $q->where('start', '<=', $bufferStart)
                    ->where('end', '>=', $newEnd);
            });
    })
    ->exists();
```

**Propuesta**:
```php
$hasOverlap = Reservation::where('resource_id', $resource->id)
    ->where('id', '!=', $reservation->id)
    ->where('status', '!=', ReservationStatus::CANCELLED)
    ->where('start', '<', $newEnd)
    ->where('end', '>', $bufferStart)
    ->exists();
```

### 3. ✅ Implementado: Triggers de Base de Datos (MySQL)

Para máxima seguridad, especialmente en operaciones concurrentes, se implementaron triggers a nivel de base de datos:

**Migración**: `2026_01_29_105150_add_overlap_prevention_to_reservations_table.php`

**Triggers creados**:
- `check_reservation_overlap_before_insert`: Valida overlap antes de INSERT
- `check_reservation_overlap_before_update`: Valida overlap antes de UPDATE

**Características**:
- ✅ Previene overlap a nivel de base de datos
- ✅ Excluye reservas canceladas de la validación
- ✅ Valida que `start < end`
- ✅ Funciona con operaciones concurrentes
- ✅ Compatible con MySQL (usado en producción con JawsDB)

**Nota**: Para PostgreSQL, se podría usar constraints EXCLUDE que son más eficientes, pero MySQL requiere triggers.

---

## 📝 Resumen de Cambios Implementados

1. ✅ Simplificar `hasOverlappingReservations()` en `AvailabilityService`
2. ✅ Corregir `rescheduleReservation()` en `ReservationService`
3. ✅ Agregar parámetro `$excludeReservationId` para casos de actualización
4. ✅ **Implementar triggers de base de datos para prevenir overlap** (NUEVO)

---

## 🧪 Casos de Prueba Sugeridos

1. Reserva nueva empieza antes y termina durante existente
2. Reserva nueva empieza durante y termina después de existente
3. Reserva nueva completamente contenida en existente
4. Reserva nueva contiene completamente existente
5. Reserva nueva empieza exactamente cuando termina existente (no overlap)
6. Reserva nueva termina exactamente cuando empieza existente (no overlap)
7. Reserva cancelada no debe bloquear nueva reserva
8. Actualizar reserva no debe detectar overlap consigo misma

---

## 📚 Referencias

- **reservas-legacy**: `/home/neftaliyagua/dev/reservas-legacy/app/Rules/UniqueCalendarRule.php`
- **reservas-legacy**: `/home/neftaliyagua/dev/reservas-legacy/app/Rules/UniqueBookingRule.php`
- **unosportclub**: `/home/neftaliyagua/dev/unosportclub/functions/db/migrations/001_create_schema.sql`
- **unosportclub**: `/home/neftaliyagua/dev/unosportclub/functions/db/migrations/021_prevent_past_reservations.sql`
- **unosportclub**: `/home/neftaliyagua/dev/unosportclub/functions/db/migrations/018_update_check_court_availability_exclude_cancelled.sql`

---

**Fecha de análisis**: 2026-01-29
**Autor**: Análisis automático basado en código legacy
