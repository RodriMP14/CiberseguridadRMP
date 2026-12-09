# Práctica 03 — Cifrado polialfabético (Vigenère)

## Introducción

El cifrado polialfabético mejora al César porque no usa un solo desplazamiento, sino una clave formada por varias letras que se va repitiendo a lo largo del mensaje. Cada letra del texto se desplaza según la letra de la clave que le toca, así que la misma letra puede cifrarse de forma distinta dependiendo de su posición. Esto lo hace mucho más difícil de romper con el simple conteo de frecuencias de la práctica anterior. Este método se conoce como cifrado de Vigenère.

## Material y aplicaciones

- Python 3

## Desarrollo

El programa `Polialfabetico.py` repite la clave hasta cubrir todo el texto y, para cada letra, calcula el desplazamiento según la letra de la clave correspondiente. Trabaja solo con letras (respeta mayúsculas y minúsculas) y deja igual los espacios y signos. Tiene un menú con tres opciones:

1. Encriptar un mensaje con una clave.
2. Desencriptar un mensaje con la misma clave.
3. Salir.

## Cómo ejecutar

```bash
python Polialfabetico.py
```

Se elige la opción del menú y se escribe el mensaje y la clave.
