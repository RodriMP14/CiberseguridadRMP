# Práctica 08 — Herramientas criptográficas

## Introducción

Esta práctica es de investigación. Se analizaron varias herramientas de cifrado y almacenamiento seguro en la nube, revisando sus características, el algoritmo de cifrado que usan, cómo generan sus llaves y una opinión con dos métricas de cada una. La idea es entender que proteger los datos ya no depende solo de confiar en el proveedor de la nube, sino de la arquitectura de cifrado que se elija.

El reporte completo está en el archivo **`Herramientas criptográficas.pdf`** de esta misma carpeta (también se incluye el `.docx` editable).

## Herramientas analizadas

| Herramienta | Enfoque | Algoritmo |
|-------------|---------|-----------|
| Cryptomator | Cifrado del lado del cliente, gratuito y de código abierto | AES-256 |
| SpiderOakONE | Respaldo con conocimiento cero (Zero-Knowledge) | AES-256 (CFB) + RSA-2048 |
| Tresorit | Cifrado de extremo a extremo de nivel empresarial | AES-256 + RSA-4096 |
| Nextcloud | Nube autoalojada (self-hosted) de código abierto | AES-256 / AES-128-GCM |
| ownCloud | Nube autoalojada, predecesor de Nextcloud | AES-256 |

## Conclusión

Herramientas como Tresorit y SpiderOakONE destacan por ofrecer entornos de cero conocimiento listos para usarse, ideales para empresas con normativas estrictas. Cryptomator acerca esa seguridad a cualquier usuario de forma gratuita. Para administrar servidores y proyectos propios, las opciones autoalojadas como Nextcloud y ownCloud dan el mayor control sobre los datos, a cambio de más trabajo de mantenimiento. La elección correcta depende del equilibrio entre usabilidad, presupuesto y capacidad técnica.
