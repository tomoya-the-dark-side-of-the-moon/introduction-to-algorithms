import math
from copy import deepcopy


def floyd_warshall(W):
    n = len(W)

    D = deepcopy(W)
    PI = [[None for _ in range(n)] for _ in range(n)]

    for i in range(n):
        for j in range(n):
            if i == j or W[i][j] == math.inf:
                PI[i][j] = None
            else:
                PI[i][j] = i

    for k in range(n):
        print(f"--- n = {k} ---")

        new_D = [[0 for _ in range(n)] for _ in range(n)]
        new_PI = [[None for _ in range(n)] for _ in range(n)]

        for i in range(n):
            for j in range(n):
                if D[i][j] <= D[i][k] + D[k][j]:
                    new_D[i][j] = D[i][j]
                    new_PI[i][j] = PI[i][j]
                else:
                    new_D[i][j] = D[i][k] + D[k][j]
                    new_PI[i][j] = PI[k][j]

        D = deepcopy(new_D)
        PI = deepcopy(new_PI)

        print_matrix(D)
        print("---")
        print_matrix(PI)

    return D, PI


def print_matrix(A):
    n = len(A)

    for i in range(n):
        for j in range(n):
            if A[i][j] == math.inf:
                print("inf", end=' ')
            elif A[i][j] is None:
                print("NIL", end= ' ')
            else:
                print(f"{A[i][j]:>3}", end=" ")

        print()


if __name__ == "__main__":
    W = [
        [0, 3, 8, math.inf, -4],
        [math.inf, 0, math.inf, 1, 7],
        [math.inf, 4, 0, math.inf, math.inf],
        [2, math.inf, -5, 0, math.inf],
        [math.inf, math.inf, math.inf, 6, 0]
    ]

    result, pi = floyd_warshall(W)

    print("--- result ---")
    print_matrix(result)
    print("---")
    print_matrix(pi)
