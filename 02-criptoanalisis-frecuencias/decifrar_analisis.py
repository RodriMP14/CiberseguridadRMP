import matplotlib.pyplot as plt

def desencriptar_cesar(mensaje, llave):
    texto_desencriptado = ""
    for letra in mensaje:
        codigo_letra = ord(letra)
        nuevo_codigo = codigo_letra - int(llave)
        texto_desencriptado += chr(nuevo_codigo)
    return texto_desencriptado

def contarLetras(texto):
    diccionario = {}
    if texto is None:
        return None
    for letra in texto:

        if letra.isalpha(): 
            if letra in diccionario:
                diccionario[letra] += 1
            else:
                diccionario[letra] = 1
    return diccionario

def identificaModa(frecuencias):
    if not frecuencias:
        return []
    maxFrecuencia = max(frecuencias.values())
    moda = [letra for letra, frecuencia in frecuencias.items() if frecuencia == maxFrecuencia]
    return moda

def predecir_llaves(moda_encriptada):
    llaves_a = []
    llaves_e = []
    
    for letra in moda_encriptada:
        llave_si_era_a = ord(letra) - ord('a')
        llave_si_era_e = ord(letra) - ord('e')
        
        llaves_a.append(llave_si_era_a)
        llaves_e.append(llave_si_era_e)
        
    return llaves_a, llaves_e

def graficarFrecuencias(frecuencias):
    if frecuencias is None or not frecuencias:
        return
    caracteres = list(frecuencias.keys())
    valores = list(frecuencias.values())
    plt.bar(caracteres, valores)
    plt.xlabel('Caracteres Encriptados')
    plt.ylabel('Frecuencia')
    plt.title('Frecuencia de caracteres en el Texto')
    plt.show()

if __name__ == "__main__":
    texto_encriptado = input("Ingrese el texto encriptado: ")
    
    frecuencias = contarLetras(texto_encriptado)
    print("\nFrecuencias de caracteres: ", frecuencias)
    
    moda = identificaModa(frecuencias)
    print(f"El/los caracter(es) con mayor frecuencia (moda) es/son: {moda}")
    
    if moda:
        llaves_a, llaves_e = predecir_llaves(moda)
        
        print("\n--- INTENTOS DE DESCIFRADO ---")
        for i in range(len(moda)):
            letra_moda = moda[i]
            llave_a = llaves_a[i]
            llave_e = llaves_e[i]
            
            print(f"\n>> Analizando con la moda '{letra_moda}':")
            
            # Intento asumiendo que era la 'a'
            texto_a = desencriptar_cesar(texto_encriptado, llave_a)
            print(f"  -> Si la llave es {llave_a} (Asumiendo 'a'):")
            print(f"     Resultado: {texto_a}")
            
            # Intento asumiendo que era la 'e'
            texto_e = desencriptar_cesar(texto_encriptado, llave_e)
            print(f"  -> Si la llave es {llave_e} (Asumiendo 'e'):")
            print(f"     Resultado: {texto_e}")
            
    # Mostrar la gráfica 
    print("\nCierra la ventana de la gráfica para terminar el programa.")
    graficarFrecuencias(frecuencias)