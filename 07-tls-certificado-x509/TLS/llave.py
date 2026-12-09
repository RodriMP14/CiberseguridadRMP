import rsa
private_key, public_key = rsa.newkeys(1024)

with open('public.pem', 'wb') as file:
    file.write(public_key.save_pkcs1('PEM'))

with open('certificado.crt', 'wb') as file:
    file.write(public_key.save_pkcs1('PEM'))