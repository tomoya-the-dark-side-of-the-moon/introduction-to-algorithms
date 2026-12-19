import math
from copy import deepcopy


def extend_shortest_paths(L, W):
    n = len(L)
    new_L = [[math.inf for _ in range(n)] for _ in range(n)]

    for i in range(n):
        for j in range(n):
            l = math.inf
            for k in range(n):
                l = min(l, L[i][k] + W[k][j])

            new_L[i][j] = l

    return new_L


def slow_all_shortest_paths(W):
    n = len(W)
    L = deepcopy(W)

    print("--- i = 0 ---")
    print_matrix(L)

    for i in range(1, n - 1):
        L = extend_shortest_paths(L, W)

        print(f"--- i = {i} ---")
        print_matrix(L)

    return L

def print_matrix(A):
    n = len(A)

    for i in range(n):
        for j in range(n):
            if A[i][j] == math.inf:
                print("inf", end=' ')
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

    result = slow_all_shortest_paths(W)

    print("--- result ---")
    print_matrix(result)
