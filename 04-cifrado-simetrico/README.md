# Práctica 04 — Cifrado simétrico (AES y ChaCha20)

## Introducción

En el cifrado simétrico se usa la misma llave para cifrar y para descifrar. Es rápido y sirve para proteger grandes cantidades de datos. En esta práctica se usan dos algoritmos simétricos muy conocidos: **AES**, que trabaja por bloques, y **ChaCha20**, que trabaja como flujo. A diferencia de los cifrados clásicos de las prácticas anteriores, estos son los que se usan de verdad hoy en día.

## Material y aplicaciones

- Python 3
- Librería `cryptography`

```bash
pip install cryptography
```

## Desarrollo

- **`SimetricoAES2.py`**: cifra un mensaje con **AES** en modo **CBC**. Genera una llave aleatoria de 32 bytes (256 bits) y un vector de inicialización (IV) de 16 bytes. Como AES trabaja por bloques, se le aplica relleno (padding ANSI X9.23) para completar el último bloque. Después descifra el texto y quita el relleno para recuperar el mensaje original.
- **`Simetrico_chacha.py`**: cifra el mismo mensaje con **ChaCha20**, que usa una llave de 32 bytes y un nonce de 16 bytes. Al ser un cifrado de flujo no necesita relleno. Muestra la llave, el texto cifrado y el texto descifrado.

## Cómo ejecutar

```bash
python SimetricoAES2.py
python Simetrico_chacha.py
```
