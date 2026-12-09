from flask import Flask, request, render_template
import rsa
import hashlib
import os

app = Flask(__name__)

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

def llave_publica():
    key_path = os.path.normpath(os.path.join(BASE_DIR, "..", "public_key1.pem"))
    with open(key_path, "rb") as file:
        public_key = rsa.PublicKey.load_pkcs1(file.read())
    return public_key   

def llave_privada():
    key_path = os.path.normpath(os.path.join(BASE_DIR, "..", "private_key1.pem"))
    with open(key_path, "rb") as file:
        private_key = rsa.PrivateKey.load_pkcs1(file.read())
    return private_key  

def hash_documento(documento_path):
    sha = hashlib.sha256()
    with open(documento_path, "rb") as file:
        for blokes in iter(lambda: file.read(2048), b""):
            sha.update(blokes)
    return sha.digest()  

@app.route("/", methods=["GET", "POST"])
def index():
    mensaje = ""
    if request.method == "POST":
        nombre_archivo = request.form.get("nombre_archivo")
        accion = request.form.get("accion")

        documento_path = os.path.join(BASE_DIR, nombre_archivo)
        firma_path = os.path.join(BASE_DIR, "firma_documento.bin")

        if not os.path.exists(documento_path):
            return render_template("index.html", mensaje=f"Error: El archivo '{nombre_archivo}' no existe.")

        if accion == "firmar":
            try:
                llave_pub = llave_publica()
                hash_doc = hash_documento(documento_path)
                firma = rsa.encrypt(hash_doc, llave_pub) 
                
                with open(firma_path, "wb") as file:
                    file.write(firma)
                mensaje = "Documento firmado exitosamente."
            except Exception as e:
                mensaje = f"Error al firmar: {e}"

        elif accion == "verificar":
            try:
                if not os.path.exists(firma_path):
                    return render_template("index.html", mensaje="Error: No hay documento firmado previamente.")

                llave_priv = llave_privada()
                hash_doc = hash_documento(documento_path)
                with open(firma_path, "rb") as file:
                    firma_documento = file.read()
                    hash_firma_verificada = rsa.decrypt(firma_documento, llave_priv)
                    
                    if hash_doc == hash_firma_verificada:
                        mensaje = "Documento válido."
                    else:
                        mensaje = "Documento alterado."
            except Exception:
                mensaje = "Documento alterado (Firma no válida)."

    return render_template("index.html", mensaje=mensaje)

if __name__ == "__main__":
    app.run(debug=True)