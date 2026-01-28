# Visual Testing con Laravel Dusk

Este directorio contiene tests visuales usando Laravel Dusk y `laravel-dusk-visual-assert`.

## Configuración

1. **Instalar dependencias:**
   ```bash
   composer require --dev laravel/dusk rossjcooper/laravel-dusk-visual-assert
   php artisan dusk:install
   ```

2. **Ejecutar tests visuales:**
   ```bash
   php artisan dusk
   ```

3. **Ver screenshots:**
   Los screenshots se guardan en `tests/Browser/screenshots/`

## Tests Disponibles

- `ReservationsCalendarVisualTest`: Tests visuales del calendario de reservas en el panel de operador y dashboard del cliente

## Notas

- Los screenshots de referencia se generan automáticamente en la primera ejecución
- Si un screenshot difiere, se guarda un diff en `tests/Browser/screenshots/diffs/`
- Para ejecutar en modo no-headless (ver el navegador), usa: `php artisan dusk --no-headless`
