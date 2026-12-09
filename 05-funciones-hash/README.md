# Práctica 05 — Funciones hash

## Introducción

Una función hash toma cualquier dato (un texto, una imagen, un archivo) y genera una "huella digital" de tamaño fijo. Siempre que el dato sea el mismo, la huella es la misma; pero si se cambia aunque sea un solo carácter, la huella cambia por completo. Además, no se puede regresar del hash al dato original. Por eso las funciones hash sirven para comprobar que un archivo no fue alterado y para guardar contraseñas de forma segura.

En esta práctica se calculan hashes con **SHA-1** y **SHA-256**, tanto de un texto como de un archivo.

## Material y aplicaciones

- Python 3 (la librería `hashlib` ya viene incluida)
- Una imagen de prueba (por ejemplo `carro.jpg`) para sacarle el hash

## Desarrollo

El programa `Funciones_hash.py`:

1. Calcula el hash **SHA-1** y **SHA-256** de un texto de prueba y los muestra en hexadecimal.
2. Abre una imagen (`carro.jpg`), la lee en modo binario y calcula su hash **SHA-256**, para mostrar que también se le puede sacar la huella a un archivo completo.

## Cómo ejecutar

Coloca una imagen llamada `carro.jpg` en la misma carpeta y ejecuta:

```bash
python Funciones_hash.py
```
