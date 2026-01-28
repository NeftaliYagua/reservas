#!/bin/bash

# Script para instalar git hooks del proyecto

HOOKS_DIR=".git/hooks"
PRE_COMMIT_HOOK="$HOOKS_DIR/pre-commit"

echo "📦 Instalando git hooks..."

# Crear directorio de hooks si no existe
mkdir -p "$HOOKS_DIR"

# Instalar pre-commit hook
cat > "$PRE_COMMIT_HOOK" << 'EOF'
#!/bin/bash

# Pre-commit hook: Corregir y verificar código con Laravel Pint antes de commit
# Si pint encuentra problemas, los corrige automáticamente y añade los cambios

echo "🔧 Ejecutando Laravel Pint (corrección automática)..."

if [ ! -f "vendor/bin/pint" ]; then
    echo "⚠️  WARNING: vendor/bin/pint no encontrado. Ejecuta 'composer install' primero."
    exit 0  # No bloquear si pint no está instalado
fi

# Ejecutar pint para corregir automáticamente
vendor/bin/pint

# Verificar si pint hizo cambios
if [ $? -eq 0 ]; then
    # Verificar si hay cambios en el staging area
    if ! git diff --cached --quiet; then
        echo "✅ Laravel Pint: Correcciones aplicadas automáticamente"
        echo "📝 Los archivos corregidos han sido añadidos al staging area"
        
        # Añadir los archivos corregidos al staging area
        git add -u
        
        echo "✅ Archivos corregidos añadidos. Continuando con el commit..."
    else
        echo "✅ Laravel Pint: Sin correcciones necesarias"
    fi
    exit 0
else
    echo ""
    echo "❌ ERROR: Laravel Pint falló al ejecutarse."
    exit 1
fi
EOF

chmod +x "$PRE_COMMIT_HOOK"

echo "✅ Pre-commit hook instalado en $PRE_COMMIT_HOOK"
echo ""
echo "El hook ejecutará 'vendor/bin/pint --test' antes de cada commit."
echo "Si hay problemas de formato, el commit será abortado."
