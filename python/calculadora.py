def somar(a, b):
    return a + b

def subtrair(a, b):
    return a - b

def multiplicar(a, b):
    return a * b

def dividir(a, b):
    if b == 0:
        raise ZeroDivisionError("Divisão por zero não permitida")
    return a / b

if __name__ == "__main__":
    print("Calculadora simples em Python")
    x = float(input("Digite o primeiro número: "))
    y = float(input("Digite o segundo número: "))

    print("Soma:", somar(x, y))
    print("Subtração:", subtrair(x, y))
    print("Multiplicação:", multiplicar(x, y))
    print("Divisão:", dividir(x, y))
