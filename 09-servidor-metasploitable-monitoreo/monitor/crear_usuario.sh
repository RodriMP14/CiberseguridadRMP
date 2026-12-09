#!/bin/bash
# crear_usuario.sh — script auxiliar que usa crear.php (panel SENTINEL).
#
# Ubicacion en el servidor:  /usr/local/sbin/crear_usuario.sh
# Para que el panel (usuario www-data de Apache) pueda ejecutarlo sin pedir
# contrasena, se agrega esta regla con  visudo :
#     www-data ALL=(root) NOPASSWD: /usr/local/sbin/crear_usuario.sh
#
# Uso:  sudo crear_usuario.sh <usuario>   (la contrasena se recibe por stdin)

set -e
USUARIO="$1"
if [ -z "$USUARIO" ]; then echo "Falta el nombre de usuario"; exit 1; fi

# Valida el nombre: minusculas, numeros, _ o -, empezando con letra o _
if ! echo "$USUARIO" | grep -qE '^[a-z_][a-z0-9_-]{0,30}$'; then
    echo "Nombre invalido"; exit 1
fi

if id "$USUARIO" >/dev/null 2>&1; then
    echo "El usuario ya existe"; exit 1
fi

# La contrasena llega por la entrada estandar
read -r PASS

# Crea el usuario con carpeta propia y shell bash, y le asigna la contrasena
useradd -m -s /bin/bash "$USUARIO" || { echo "No se pudo crear el usuario"; exit 1; }
echo "$USUARIO:$PASS" | chpasswd      || { echo "No se pudo asignar la contrasena"; exit 1; }

exit 0
