import hashlib

texto = "prueba de hash"
hash_fijo = hashlib.sha1(texto.encode("utf-8")).hexdigest()
print("Texto a encriptar: ", texto)
print("Hash SHA1: ", hash_fijo)
hash_fijo2 = hashlib.sha256(texto.encode("utf-8")).hexdigest()
print("Hash SHA256: ", hash_fijo2)

with open("carro.jpg", "rb") as file:
    carro = file.read()
    hash_carro = hashlib.sha256(carro).hexdigest()
    file.close()
print("Hash SHA256 de carro.jpg: ", hash_carro)