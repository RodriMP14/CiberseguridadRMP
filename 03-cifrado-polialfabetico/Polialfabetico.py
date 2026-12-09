def encriptar (texto,clave):
    resultado = ""
    clave_repetida = (clave * (len(texto) // len(clave) + 1))[:len(texto)]

    for i in range(len(texto)):
        if texto[i].isalpha():
            desplazamiento = ord(clave_repetida[i].lower()) - ord('a')
            if texto [i].isupper():
                resultado += chr((ord(texto[i]) - ord('A') + desplazamiento) % 26 + ord('A'))
            else:
                resultado += chr((ord(texto[i]) - ord('a') + desplazamiento) % 26 + ord('a'))
        else:
            resultado += texto[i]

    return resultado

#agregar la funcion de descriptamiento
def descriptamiento (texto,clave):
    resultado = ""
    clave_repetida = (clave * (len(texto) // len(clave) + 1))[:len(texto)]

    for i in range(len(texto)):
        if texto[i].isalpha():
            desplazamiento = ord(clave_repetida[i].lower()) - ord('a')
            if texto [i].isupper():
                resultado += chr((ord(texto[i]) - ord('A') - desplazamiento) % 26 + ord('A'))
            else:
                resultado += chr((ord(texto[i]) - ord('a') - desplazamiento) % 26 + ord('a'))
        else:
            resultado += texto[i]

    return resultado


def menu():
    while True:
        print("Seleccione una opción:")
        print("1.- Encriptar")
        print("2.- Desencriptar")
        print("3.- Salir")
        opcion = input("Ingrese el número de la opción deseada: ")

        if opcion == "1":
            mensaje = input("Dame el mensaje a encriptar: ")
            clave = input("Dame la clave para encriptar: ")
            mensaje_encriptado = encriptar(mensaje, clave)
            print("Mensaje encriptado:", mensaje_encriptado)
        elif opcion == "2":
            mensaje_descriptamiento = input("Dame el mensaje a desencriptar: ")
            clave_descriptamiento = input("Dame la clave para desencriptar: ")
            mensaje_desencriptado = descriptamiento(mensaje_descriptamiento, clave_descriptamiento)
            print("Mensaje desencriptado:", mensaje_desencriptado)
        elif opcion == "3":
            print("Saliendo del programa.")
            break
        else:
            print("Opción inválida. Por favor, intente nuevamente.")  

if __name__ == "__main__":
    menu()              
#1.-Encriptar
#2.-Desencriptar
#3.-Salir
#           