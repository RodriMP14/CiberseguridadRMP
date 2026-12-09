import os 
from cryptography.hazmat.primitives.ciphers import Cipher, algorithms, modes
from cryptography.hazmat.primitives import padding

key_chaca = os.urandom(32)
nonce_chaca = os.urandom(16)
data = "Mensaje a encriptar"
data2 = data.encode('utf-8')


chiper_chaca = Cipher(algorithms.ChaCha20(key_chaca, nonce_chaca),None)
encriptador_chaca = chiper_chaca.encryptor()
cifrado__chaca = encriptador_chaca.update(data2) + encriptador_chaca.finalize()

descifrador_chacha = chiper_chaca.decryptor()
descifrado_chacha = descifrador_chacha.update(cifrado__chaca) + descifrador_chacha.finalize()

print("LLave")
print(key_chaca)
print("Cifrado")
print(cifrado__chaca)


print("Descifrado")
print(descifrado_chacha.decode("UTF-8"))
