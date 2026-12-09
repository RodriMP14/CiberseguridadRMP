import socket
import ssl
import os

HOST = '10.154.152.209'
PORTO = 4001
BUFFER_SIZE = 4096

contexto = ssl.SSLContext(ssl.PROTOCOL_TLS_SERVER)
contexto.load_cert_chain('certificado.pem', 'private.pem')

with socket.socket(socket.AF_INET, socket.SOCK_STREAM) as servidor:
    servidor.setsockopt(socket.SOL_SOCKET, socket.SO_REUSEADDR, 1)
    servidor.bind((HOST, PORTO))
    servidor.listen(1)
    print("Esperando conexión segura del cliente TLS...")

    conexion, direccion = servidor.accept()

    with conexion:
        with contexto.wrap_socket(conexion, server_side=True) as cliente:
            print('Conexión segura establecida. Versión:', cliente.version())

            with cliente.makefile('rb') as entrada:
                nombre_original = entrada.readline().decode('utf-8').strip()
                nombre_seguro = "recibido_" + os.path.basename(nombre_original)

                with open(nombre_seguro, 'wb') as archivo_salida:
                    while True:
                        bloque = entrada.read(BUFFER_SIZE)
                        if not bloque:
                            break
                        archivo_salida.write(bloque)

                print("Archivo recibido y guardado como:", nombre_seguro)