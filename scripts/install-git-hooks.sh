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

# Pre-commit hook: Verificar código con Laravel Pint antes de commit
# Si pint --test falla, el commit se aborta

echo "🔍 Ejecutando Laravel Pint (--test)..."

if [ ! -f "vendor/bin/pint" ]; then
    echo "⚠️  WARNING: vendor/bin/pint no encontrado. Ejecuta 'composer install' primero."
    exit 0  # No bloquear si pint no está instalado
fi

# Ejecutar pint --test
vendor/bin/pint --test

# Si pint retorna código de error, abortar commit
if [ $? -ne 0 ]; then
    echo ""
    echo "❌ ERROR: Laravel Pint encontró problemas de formato."
    echo "   Ejecuta 'vendor/bin/pint' para corregir automáticamente."
    echo "   Luego intenta el commit nuevamente."
    exit 1
fi

echo "✅ Laravel Pint: OK"
exit 0
EOF

chmod +x "$PRE_COMMIT_HOOK"

echo "✅ Pre-commit hook instalado en $PRE_COMMIT_HOOK"
echo ""
echo "El hook ejecutará 'vendor/bin/pint --test' antes de cada commit."
echo "Si hay problemas de formato, el commit será abortado."
