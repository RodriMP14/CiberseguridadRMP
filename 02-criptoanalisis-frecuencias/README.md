# Práctica 02 — Criptoanálisis por frecuencias

## Introducción

Un cifrado César se puede romper sin conocer la llave si se analiza qué tan seguido aparece cada letra. En español la letra más común suele ser la "e" (y luego la "a"). Si en un texto cifrado contamos las letras y vemos cuál es la que más se repite, podemos suponer que esa corresponde a la "e" o la "a" y, a partir de ahí, deducir la llave que se usó.

Esta práctica cuenta la frecuencia de letras de un texto, la grafica y usa esa información para intentar descifrar un mensaje cifrado con César.

## Material y aplicaciones

- Python 3
- Librería `matplotlib` (para las gráficas de frecuencia)

```bash
pip install matplotlib
```

## Desarrollo

- **`Analisis.py`**: lee un archivo de texto, lo limpia (quita espacios, saltos de línea y acentos), cuenta cuántas veces aparece cada letra, muestra una gráfica de barras con las frecuencias e indica la letra más repetida (la moda).
- **`decifrar_analisis.py`**: recibe un texto cifrado, cuenta sus frecuencias, encuentra la letra más común y, suponiendo que esa letra era una "a" o una "e", calcula la llave probable y muestra los intentos de descifrado.
- **`texto_encriptado.txt`**: archivo de ejemplo para analizar.

## Cómo ejecutar

Analizar las frecuencias de un archivo:

```bash
python Analisis.py
# luego escribe: texto_encriptado.txt
```

Intentar descifrar un texto cifrado:

```bash
python decifrar_analisis.py
# luego pega el texto cifrado
```
