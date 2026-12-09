import socket
import ssl

HOST = '10.154.152.209'
PORTO = 4001

contexto = ssl.SSLContext(ssl.PROTOCOL_TLS_SERVER)
contexto.load_cert_chain('certificado.crt', 'llave.key')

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
                mensaje = entrada.readline().decode('utf-8').strip()
                print("Mensaje del cliente:", mensaje)