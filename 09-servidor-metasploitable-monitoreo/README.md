# Práctica 09 — Servidor Metasploitable 2 con monitoreo web

## Introducción

En esta práctica se montó un servidor Ubuntu virtualizado con **Metasploitable 2**, una máquina pensada a propósito para aprender seguridad porque trae servicios viejos y contraseñas débiles. Se le configuró la red con tres adaptadores (uno por DHCP y dos con IP fija), se le instaló una aplicación web (**SENTINEL**) que muestra en tiempo real quién intenta conectarse y con qué resultado, y después se usó como objetivo de un ataque de fuerza bruta por SSH desde Kali Linux.

El reporte completo con todas las capturas está en:

**[Reporte-Servidor-Metasploitable.pdf](Reporte-Servidor-Metasploitable.pdf)**

## Material y aplicaciones

- Oracle VirtualBox
- Metasploitable 2 (servidor objetivo, con Apache + PHP + SSH ya incluidos)
- Kali Linux (máquina atacante: nmap, enum4linux, Hydra / Medusa)
- Windows (host que corre VirtualBox y abre el panel)
- Aplicación de monitoreo SENTINEL (PHP), en `/var/www/monitor`

## Desarrollo (resumen)

1. Configurar los tres adaptadores en VirtualBox (eth0 por DHCP, eth1 `.50`, eth2 `.51`).
2. Asignar las IP dentro de Ubuntu editando `/etc/network/interfaces`.
3. Dejar el sistema **sin actualizar** para conservar sus vulnerabilidades.
4. Instalar el panel SENTINEL, que lee `/var/log/auth.log` y el log de Apache.
5. Crear usuarios con contraseñas débiles para que el ataque los descubra.
6. Desde Kali: escanear con `nmap`, enumerar usuarios y lanzar fuerza bruta a SSH con Hydra/Medusa.
7. Observar en tiempo real los intentos en el panel de monitoreo.

Acceso por SSH (con compatibilidad para los algoritmos antiguos de Metasploitable):

```bash
ssh -oHostKeyAlgorithms=+ssh-rsa -oKexAlgorithms=+diffie-hellman-group1-sha1 msfadmin@192.168.100.50
```

## Código del panel (SENTINEL)

El código de la aplicación de monitoreo está en la carpeta [`monitor/`](monitor). Es una aplicación en PHP pensada para correr con el Apache y el PHP que ya trae Metasploitable 2, sin instalar nada extra. Va colocada en `/var/www/monitor/` y se abre en `http://192.168.100.50/monitor/`.

| Archivo | Qué hace |
|---------|----------|
| `index.html` | La interfaz del panel (el frontend de la imagen): resumen, IPs, actividad en tiempo real, topología y usuarios. Consulta los datos a `api.php`. |
| `api.php` | El backend. Lee los registros de autenticación (`/var/log/auth.log`) y el de Apache, saca las interfaces de red con `ifconfig`, cuenta intentos por IP, sesiones, etc., y lo devuelve en JSON. |
| `crear.php` | Recibe la petición para crear un usuario de Ubuntu desde el panel. Valida la clave del panel y llama al script auxiliar. |
| `config.php` | Configuración: la clave del panel, las rutas de los logs y los nombres amigables de cada interfaz. |
| `crear_usuario.sh` | Script auxiliar (va en `/usr/local/sbin/`) que crea el usuario en el sistema. Lo invoca `crear.php` por medio de `sudo`. |

### Cómo se instala en el servidor

1. Copiar `index.html`, `api.php`, `crear.php` y `config.php` a `/var/www/monitor/`.
2. En `config.php`, cambiar `__CLAVE__` por la clave real del panel (es la que pide el formulario para crear usuarios).
3. Dar permiso a Apache (`www-data`) para leer los logs de autenticación:
   ```bash
   sudo adduser www-data adm      # o dar lectura a /var/log/auth.log
   ```
4. Copiar `crear_usuario.sh` a `/usr/local/sbin/`, hacerlo ejecutable y permitir que Apache lo use con sudo:
   ```bash
   sudo cp crear_usuario.sh /usr/local/sbin/
   sudo chmod +x /usr/local/sbin/crear_usuario.sh
   sudo visudo    # agregar:
   # www-data ALL=(root) NOPASSWD: /usr/local/sbin/crear_usuario.sh
   ```

> **Nota:** la clave del panel no se incluye en el repositorio (viene como `__CLAVE__`); se pone directamente en el servidor.

## Evidencias

Las capturas de pantalla de la práctica están en la carpeta [`img/`](img).

## Aviso

Práctica con fines **educativos**, en un laboratorio controlado. Las contraseñas débiles se usan solo para demostrar el riesgo; nunca deben usarse en un servidor real.

## Bibliografía

- Rapid7. *Metasploitable 2 Exploitability Guide*.
- THC. *THC-Hydra*.
- Offensive Security. *Kali Linux Tools (nmap, enum4linux, medusa)*.
- The Apache Software Foundation. *Apache HTTP Server Documentation*.
- The PHP Group. *PHP Manual*.
