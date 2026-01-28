#!/bin/bash

# Script para instalar git hooks desde GitHub Gist
# Descarga el pre-commit hook que ejecuta Laravel Pint automáticamente

GIST_URL="https://gist.githubusercontent.com/NeftaliYagua/73e151e2dd4ca37e1a32be895241b7c3/raw/pre-commit"
HOOKS_DIR=".git/hooks"
PRE_COMMIT_HOOK="$HOOKS_DIR/pre-commit"

echo "📦 Instalando git hooks desde GitHub Gist..."

# Verificar que estamos en un repositorio git
if [ ! -d ".git" ]; then
    echo "❌ ERROR: No se encontró el directorio .git. Asegúrate de estar en la raíz del repositorio."
    exit 1
fi

# Crear directorio de hooks si no existe
mkdir -p "$HOOKS_DIR"

# Descargar el hook desde el gist
echo "⬇️  Descargando pre-commit hook..."
if command -v curl &> /dev/null; then
    curl -sSL "$GIST_URL" -o "$PRE_COMMIT_HOOK"
elif command -v wget &> /dev/null; then
    wget -qO "$PRE_COMMIT_HOOK" "$GIST_URL"
else
    echo "❌ ERROR: Se requiere curl o wget para descargar el hook."
    exit 1
fi

# Verificar que se descargó correctamente
if [ ! -f "$PRE_COMMIT_HOOK" ] || [ ! -s "$PRE_COMMIT_HOOK" ]; then
    echo "❌ ERROR: No se pudo descargar el hook. Verifica la URL del gist."
    exit 1
fi

# Hacer el hook ejecutable
chmod +x "$PRE_COMMIT_HOOK"

echo "✅ Pre-commit hook instalado en $PRE_COMMIT_HOOK"
echo ""
echo "El hook ejecutará 'vendor/bin/pint' antes de cada commit."
echo "Si hay problemas de formato, se corregirán automáticamente."
