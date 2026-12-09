# Ciberseguridad — Prácticas

Repositorio con las prácticas de la materia de **Ciberseguridad** de la carrera de Ingeniería Informática del Instituto Tecnológico Superior de Zacapoaxtla.

- **Alumno:** Rodrigo Martinez Parra
- **Número de control:** 23ZP0064
- **Grado y grupo:** 7.º Semestre "A"
- **Docente:** Luis Alberto Espejo Ponce

Cada carpeta es una práctica e incluye su propio `README.md` con la explicación, el código, las capturas de evidencia y, cuando aplica, el reporte. Todas las prácticas están reunidas en el **[Manual de Prácticas de Ciberseguridad](Manual-Practicas-Ciberseguridad.docx)**.

## Índice de prácticas

| # | Práctica | Tema | Reporte |
|---|----------|------|---------|
| 01 | [Cifrado César](01-cifrado-cesar) | Cifrado por sustitución (clásico) | — |
| 02 | [Criptoanálisis por frecuencias](02-criptoanalisis-frecuencias) | Romper el César analizando la frecuencia de las letras | — |
| 03 | [Cifrado polialfabético (Vigenère)](03-cifrado-polialfabetico) | Cifrado con clave repetida | — |
| 04 | [Cifrado simétrico](04-cifrado-simetrico) | AES (CBC) y ChaCha20 | — |
| 05 | [Funciones hash](05-funciones-hash) | SHA-1 y SHA-256 de textos y archivos | — |
| 06 | [Asimétrico y firma digital](06-asimetrico-firma-digital) | Llaves RSA, firma y verificación de documentos (consola y Flask) | — |
| 07 | [TLS y certificado X.509](07-tls-certificado-x509) | Conexión segura punto a punto con certificado propio | [PDF](07-tls-certificado-x509/Reporte-Certificado-TLS.pdf) |
| 08 | [Herramientas criptográficas](08-herramientas-criptograficas) | Investigación de herramientas de cifrado en la nube | [PDF](08-herramientas-criptograficas/Herramientas%20criptogr%C3%A1ficas.pdf) · [DOCX](08-herramientas-criptograficas/Herramientas%20criptogr%C3%A1ficas.docx) |
| 09 | [Servidor Metasploitable + monitoreo](09-servidor-metasploitable-monitoreo) | Servidor vulnerable, panel de monitoreo SENTINEL y ataque SSH desde Kali | [DOCX](09-servidor-metasploitable-monitoreo/Reporte-Servidor-Metasploitable2222.docx) |
| 10 | [Certificado con DNS (No-IP)](10-certificado-dns-noip) | Dominio en No-IP, certificado autofirmado con OpenSSL y página HTTPS en Apache | [DOCX](10-certificado-dns-noip/Reporte-Certificado-DNS-NoIP.docx) |
| 11 y 12 | [Uso de git y control de versiones](11%20y%2012-Uso%20de%20git-control-de-versiones) | Repositorios, commits, ramas y trabajo colaborativo con GitHub | — |

## Estructura del repositorio

```
CiberseguridadRMP/
├── 01-cifrado-cesar/
├── 02-criptoanalisis-frecuencias/
├── 03-cifrado-polialfabetico/
├── 04-cifrado-simetrico/
├── 05-funciones-hash/
├── 06-asimetrico-firma-digital/
├── 07-tls-certificado-x509/
├── 08-herramientas-criptograficas/
├── 09-servidor-metasploitable-monitoreo/
├── 10-certificado-dns-noip/
├── 11 y 12-Uso de git-control-de-versiones/
├── Manual-Practicas-Ciberseguridad.docx
└── README.md
```

- Carpetas `01` a `10`: cada práctica con su código, su README y una carpeta de imágenes con las capturas de evidencia.
- Carpeta `11 y 12`: ejercicios de git (`sistemas/`), el proyecto inicial del repositorio (`proyCiberseguridad/`) y el proyecto del compañero Agustín (`proyAgustinPM_A/`) usado para practicar el trabajo colaborativo.
- `Manual-Practicas-Ciberseguridad.docx`: el manual completo con todas las prácticas.

## Requisitos generales

Las prácticas de programación están en **Python 3**. Algunas usan librerías externas:

```bash
pip install cryptography rsa flask matplotlib
```

Las prácticas 09 y 10 se hicieron con máquinas virtuales en **VirtualBox** (Metasploitable 2, Kali Linux y Ubuntu Server) con **Apache**, **PHP** y **OpenSSL**.

> Las llaves y certificados (`*.pem`, `*.key`, `*.crt`) incluidos son de los ejercicios de clase y no protegen ningún sistema real.

## Aviso

Todo el material es con fines **educativos**. Las contraseñas débiles y los sistemas vulnerables (como Metasploitable) se usan solo en un entorno de laboratorio controlado y nunca contra equipos de terceros.
