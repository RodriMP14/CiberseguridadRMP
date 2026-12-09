# Práctica 07 — TLS y certificado X.509

## Introducción

Cuando dos computadoras se comunican por una red, cualquiera que esté "escuchando" en medio podría leer lo que se envían. Para evitarlo se usa **TLS**, que cifra los mensajes de modo que solo las dos computadoras que participan los entienden. Para que TLS funcione, el servidor necesita presentar un **certificado**, que es su identificación digital y sigue el estándar **X.509**.

En esta práctica se generó un certificado propio (autofirmado), se levantó una conexión segura punto a punto entre dos equipos y se comprobó con Wireshark que el mensaje viaja cifrado y no se puede leer.

El reporte completo con las capturas y la explicación está en **[Reporte-Certificado-TLS.pdf](Reporte-Certificado-TLS.pdf)** (en esta misma carpeta).

## Material y aplicaciones

- Python 3 y la librería `cryptography`
- Wireshark (para capturar y revisar el tráfico)
- Dos equipos en la misma red (uno como servidor, otro como cliente)

```bash
pip install cryptography
```

## Desarrollo

Esta carpeta guarda las dos versiones del ejercicio que se hicieron en clase:

**`Practica Creacion de certificado/`**
- **`GeneracióndeCertificado.py`**: genera la llave privada y la pública RSA de 2048 bits y construye un certificado X.509 autofirmado (`certificado.pem`), con sus datos de país, estado, organización y nombre común, y un año de vigencia.
- **`servidorTSL.py`**: levanta un servidor que espera una conexión segura usando el certificado y la llave.
- **`clienteTLS.py`**: se conecta al servidor por TLS y le envía un mensaje.
- Incluye los archivos generados: `certificado.pem`, `private.pem`, `public.pem`, `llave.key` y `archivo_prueba.txt`.

**`TLS/`** (otra versión del mismo ejercicio)
- **`servidor.py`** / **`servidorTSL.py`** y **`cliente.py`** / **`clienteTLS.py`**: servidor y cliente TLS.
- **`llave.py`**: genera la llave. Incluye `certificado.crt` y `llave.key`.

Los archivos `certificado.pem`, `private.pem` y `public.pem` de la raíz de esta carpeta son el certificado y las llaves generados.

> Antes de correr el servidor y el cliente hay que generar el certificado, y ajustar la dirección IP del servidor en ambos scripts.

## Cómo ejecutar

```bash
python GeneracióndeCertificado.py   # crea las llaves y el certificado
python servidorTSL.py               # en el equipo servidor
python clienteTLS.py                # en el equipo cliente
```

## Bibliografía

- IETF. *RFC 5280 — Internet X.509 Public Key Infrastructure Certificate*.
- Python Software Foundation. *ssl — TLS/SSL wrapper for socket objects*.
- Wireshark Foundation. *Wireshark User's Guide*.
