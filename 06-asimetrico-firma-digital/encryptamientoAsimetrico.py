import rsa
import hashlib

def llave_publica():
    with open("public_key1.pem", "rb") as file:
        public_key = rsa.PublicKey.load_pkcs1(file.read())
    return public_key   
def llave_privada():
    with open("private_key1.pem", "rb") as file:
        private_key = rsa.PrivateKey.load_pkcs1(file.read())
    return private_key  

#obteniendo hash de documento

def hash_documento(documento_path):
    sha=hashlib.sha256()
    with open(documento_path, "rb") as file:
        for blokes in iter(lambda: file.read(2048),b""):
            sha.update(blokes)
    return sha.digest()  

def firmar_documento(documento_path, llave_publica):
    hash_doc=hash_documento(documento_path)
    firma=rsa.encrypt(hash_doc,llave_publica) 
    with open ("firma_documento.bin","wb") as file:
        file.write(firma)
    print("Documento firmado")  

def verificar_firma(documento_path,llave_privada):
    hash_doc = hash_documento(documento_path)
    try:
        with open("firma_documento.bin","rb") as file:
            firma_documento = file.read()
            hash_firma_verificada = rsa.decrypt(firma_documento, llave_privada)
            if hash_doc == hash_firma_verificada:
                print("La firma es valida. El documento no ha sido alterido.")
            else:
                print("La firma no es valida. El documento ha sido alterido.")
    except Exception as e:
        print(f"Error al verificar la firma: {e}")                
       



if __name__=="__main__":
    documento_path ="archivo.pdf"
    llave_publica = llave_publica()
    llave_privada = llave_privada()
    while True:
            print("\n--- MENÚ DE FIRMA DIGITAL ---")
            print("1. Firmar documento")
            print("2. Verificar documento")
            print("3. Salir")
            
            opcion = input("Selecciona una opción : ")
            
            if opcion == "1":
                # Llamamos a la función pasando la ruta y la llave pública
                firmar_documento(documento_path, llave_publica)
            elif opcion == "2":
                # Llamamos a la función pasando la ruta y la llave privada
                verificar_firma(documento_path, llave_privada)
            elif opcion == "3":
                print("Saliendo del programa...")
                break
            else:
                print("\n[!] Opción no válida. Intenta de nuevo.")
        #firmar_documento(documento_path, llave_publica)
        #verificar_firma(documento_path, llave_privada)