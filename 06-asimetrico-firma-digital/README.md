# Práctica 06 — Cifrado asimétrico y firma digital

## Introducción

En el cifrado asimétrico se usan dos llaves distintas: una **pública**, que se puede repartir a todo el mundo, y una **privada**, que se guarda en secreto. Lo que se cifra con una solo se puede descifrar con la otra. Esto permite hacer **firmas digitales**: se saca el hash de un documento y se "firma" con una llave; después cualquiera puede comprobar con la otra llave que el documento no fue alterado.

En esta práctica se generan llaves RSA y se usa el hash SHA-256 de un documento para firmarlo y verificarlo, primero por consola y luego con una pequeña página web en Flask.

## Material y aplicaciones

- Python 3
- Librerías `rsa`, `cryptography` y `flask`

```bash
pip install rsa cryptography flask
```

## Desarrollo

- **`llave.py`**: genera un par de llaves RSA de 2048 bits con la librería `rsa` y las guarda como `public_key1.pem` y `private_key1.pem`.
- **`llavesAsimestricas.py`**: genera llaves RSA de 1024 bits usando la librería `cryptography` y las guarda en formato PEM.
- **`encryptamientoAsimetrico.py`**: programa de consola con un menú para **firmar** un documento (saca su hash SHA-256 y lo cifra con la llave pública, guardando la firma en `firma_documento.bin`) y para **verificar** la firma (descifra con la llave privada y compara los hashes). Si coinciden, el documento es válido; si no, fue alterado.
- **`app.py`** + **`templates/index.html`**: la misma idea de firmar y verificar, pero desde una página web hecha con Flask. Se escribe el nombre del archivo y se elige firmar o verificar.
- **`archivo.pdf`**, **`hola.txt`**: documentos de prueba que se firmaron. **`firma_documento.bin`**: la firma generada.
- **`*.pem`**: las llaves pública y privada que se generaron durante la práctica.

## Cómo ejecutar

Primero generar las llaves:

```bash
python llave.py
```

Versión de consola:

```bash
python encryptamientoAsimetrico.py
```

Versión web (luego abrir http://127.0.0.1:5000 en el navegador):

```bash
python app.py
```

> **Nota:** las llaves (`*.pem`) y la firma (`firma_documento.bin`) incluidas en esta carpeta son las que se generaron en clase. Son de ejercicio y no protegen ningún sistema real.
