#!/bin/bash
# 🧹 Limpieza automática de archivos PHP en modules/produccion/

PROD_DIR="modules/produccion"
BLOQUE='<?php
require_once __DIR__ . "/../usuarios/auth.php";
require_login();
require_role(["Administrador","Estilista","Oficina"]);
?>'

echo "🧰 Iniciando limpieza de carpeta: $PROD_DIR"

for file in "$PROD_DIR"/*.php; do
    if [ -f "$file" ]; then
        echo "🔧 Procesando: $(basename "$file")"

        # Eliminar dobles aperturas de PHP
        sed -i 's/<?php\s*<?php/<?php/g' "$file"

        # Eliminar repeticiones de variables POST duplicadas ($cuenta, etc.)
        awk '!seen[$0]++' "$file" > "$file.tmp" && mv "$file.tmp" "$file"

        # Verificar si ya tiene bloque de seguridad
        if ! grep -q "require_role" "$file"; then
            # Insertar bloque de seguridad al inicio
            tmpfile=$(mktemp)
            echo "$BLOQUE" > "$tmpfile"
            echo "" >> "$tmpfile"
            cat "$file" >> "$tmpfile"
            mv "$tmpfile" "$file"
            echo "✅ Agregado bloque de seguridad."
        else
            echo "🔒 Bloque de seguridad ya presente."
        fi
    fi
done

echo "🧹 Limpieza completada correctamente en $PROD_DIR."
