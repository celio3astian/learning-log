# Exercícios simples de lógica

def eh_par(numero: int) -> bool:
    return numero % 2 == 0

def fatorial(n: int) -> int:
    if n < 0:
        raise ValueError("n deve ser não negativo")
    if n in (0, 1):
        return 1
    return n * fatorial(n - 1)

if __name__ == "__main__":
    numeros = [0, 1, 2, 3, 4, 5]

    pares = [n for n in numeros if eh_par(n)]
    print("Números:", numeros)
    print("Pares:", pares)

    print("Fatorial de 5:", fatorial(5))
