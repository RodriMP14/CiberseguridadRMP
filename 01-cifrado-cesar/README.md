# Práctica 01 — Cifrado César

## Introducción

El cifrado César es uno de los métodos de cifrado más antiguos que existen. Consiste en recorrer cada letra del mensaje un número fijo de posiciones, que es la llave. Por ejemplo, con una llave de 3, la "a" se convierte en "d", la "b" en "e", y así con todo el texto. Para descifrar se hace lo contrario: se recorren las letras hacia atrás la misma cantidad.

En esta práctica se programa el cifrado y el descifrado en Python, trabajando directamente sobre el código de cada carácter (`ord` y `chr`).

## Material y aplicaciones

- Python 3
- Editor de código (VS Code)

## Desarrollo

El programa `cesar2.py` tiene dos funciones:

- `encriptar_cesar(mensaje, llave)`: toma cada letra, obtiene su código con `ord`, le suma la llave y arma el texto cifrado con `chr`.
- `desencripatado_cesar(mensaje, llave)`: hace lo mismo pero restando la llave, para recuperar el mensaje original.

Al final el programa pide un mensaje y una llave, muestra el mensaje cifrado y luego el descifrado para comprobar que coinciden.

## Cómo ejecutar

```bash
python cesar2.py
```

Luego se escribe el mensaje y la llave (un número) cuando el programa los pida.
