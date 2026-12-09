# Práctica 10 — Certificado en Ubuntu con DNS (No-IP) y página web HTTPS

## Introducción

En esta práctica se configuró un servidor Ubuntu para entregar una página web de forma segura (por HTTPS). Para eso hacen falta tres piezas: un nombre de dominio que apunte al servidor, un certificado que lo identifique y el servidor web (Apache) configurado para usar ese certificado.

El dominio `practicas-ing.online` se dio de alta en **No-IP**. Se intentó obtener un certificado confiable con **Let's Encrypt**, pero al estar el servidor en una red local no se pudo validar el dominio, así que se creó un **certificado autofirmado con OpenSSL**. Con el certificado listo se configuró Apache para servir por HTTPS una página web institucional y se revisó el certificado desde el navegador.

El reporte completo con las capturas está en:

**[Reporte-Certificado-DNS-NoIP.pdf](Reporte-Certificado-DNS-NoIP.pdf)**

## Material y aplicaciones

- Ubuntu Server (en VirtualBox)
- No-IP (DNS para el dominio `practicas-ing.online`)
- Apache 2
- Certbot / Let's Encrypt (intento inicial)
- OpenSSL (certificado autofirmado)
- Navegador web

## Desarrollo (resumen)

1. Alta del dominio `practicas-ing.online` en No-IP.
2. VirtualHost de Apache en el puerto 80 para el dominio (`a2ensite` + reload).
3. Intento de certificado con Let's Encrypt → falla por DNS (NXDOMAIN): el servidor está en red local y no se puede validar desde internet.
4. Certificado autofirmado con OpenSSL:
   ```bash
   sudo openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
        -keyout /etc/ssl/private/apache.key \
        -out /etc/ssl/certs/apache.crt
   ```
5. Habilitar SSL (`a2enmod ssl`) y crear el VirtualHost en el puerto 443 con el certificado y la llave.
6. Abrir la página por HTTPS (`https://192.168.137.5`) y revisar el certificado en el navegador.

## Evidencias

Las capturas de pantalla están en la carpeta [`img/`](img).

## Conclusión

El certificado autofirmado cifra la conexión igual que cualquier otro, pero como ningún navegador lo reconoce de antemano muestra la advertencia de "no seguro". Sirve para pruebas y entornos internos, no para un sitio público. La práctica deja clara la diferencia entre un certificado emitido por una autoridad reconocida (Let's Encrypt) y uno autofirmado.

## Bibliografía

- No-IP. *How to Configure a Hostname with No-IP*.
- Let's Encrypt. *How It Works*.
- OpenSSL Project. *openssl-req Documentation*.
- The Apache Software Foundation. *Apache SSL/TLS Encryption*.
