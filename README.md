# Ciberseguridad — Prácticas

Repositorio con las prácticas de la materia de **Ciberseguridad** de la carrera de Ingeniería Informática del Instituto Tecnológico Superior de Zacapoaxtla.

- **Alumno:** Rodrigo Martinez Parra
- **Número de control:** 23ZP0064
- **Grado y grupo:** 7.º Semestre "A"
- **Docente:** Luis Alberto Espejo Ponce

Cada carpeta es una práctica e incluye su propio `README.md` con la explicación, el código y, cuando aplica, el reporte en PDF. Además, la carpeta [`material-de-clase/`](material-de-clase) contiene **todo lo que se hizo en el curso** tal cual (archivos sueltos, llaves generadas, pruebas y ejercicios), como respaldo completo.

## Índice de prácticas

| # | Práctica | Tema | Reporte |
|---|----------|------|---------|
| 01 | [Cifrado César](01-cifrado-cesar) | Cifrado por sustitución (clásico) | — |
| 02 | [Criptoanálisis por frecuencias](02-criptoanalisis-frecuencias) | Romper el César analizando frecuencias de letras | — |
| 03 | [Cifrado polialfabético (Vigenère)](03-cifrado-polialfabetico) | Cifrado con clave repetida | — |
| 04 | [Cifrado simétrico](04-cifrado-simetrico) | AES (CBC) y ChaCha20 | — |
| 05 | [Funciones hash](05-funciones-hash) | SHA-1 y SHA-256 | — |
| 06 | [Asimétrico y firma digital](06-asimetrico-firma-digital) | Llaves RSA, firma y verificación de documentos | — |
| 07 | [TLS y certificado X.509](07-tls-certificado-x509) | Conexión segura punto a punto con certificado propio | [PDF](07-tls-certificado-x509/Reporte-Certificado-TLS.pdf) |
| 08 | [Herramientas criptográficas](08-herramientas-criptograficas) | Investigación de herramientas de cifrado en la nube | [PDF](08-herramientas-criptograficas/Herramientas-criptograficas.pdf) |
| 09 | [Servidor Metasploitable + monitoreo](09-servidor-metasploitable-monitoreo) | Servidor vulnerable, panel de monitoreo y ataque SSH | [PDF](09-servidor-metasploitable-monitoreo/Reporte-Servidor-Metasploitable.pdf) |

## Requisitos generales

La mayoría de las prácticas están en **Python 3**. Algunas usan librerías externas:

```bash
pip install cryptography rsa flask matplotlib
```

## Estructura del repositorio

- Carpetas `01-...` a `09-...`: las prácticas ordenadas y explicadas, cada una con su README.
- [`material-de-clase/`](material-de-clase): copia fiel y completa de todo el trabajo del curso, sin reorganizar, para que no falte ninguna evidencia.

> Las llaves y certificados (`*.pem`, `*.key`, `*.crt`) incluidos son de los ejercicios de clase y no protegen ningún sistema real.

## Aviso

Todo el material es con fines **educativos**. Las contraseñas débiles y los sistemas vulnerables (como Metasploitable) se usan solo en un entorno de laboratorio controlado y nunca contra equipos de terceros.
