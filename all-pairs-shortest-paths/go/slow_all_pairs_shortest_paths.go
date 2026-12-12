package main

import (
	"fmt"
)

func extendShortestPaths(L, W [][]int) [][]int {
	n := len(W)

	newL := make([][]int, n)
	for i := range n {
		newL[i] = make([]int, n)
	}

	for i := range n {
		for j := range n {
			l := 10000
			for k := range n {
				l = min(l, L[i][k]+W[k][j])
			}

			newL[i][j] = l
		}
	}

	return newL
}

func slowAllPairsShortestPaths(W [][]int) [][]int {
	n := len(W)

	L := make([][]int, n)
	for i := range n {
		L[i] = make([]int, n)
	}

	for i := range W {
		copy(L[i], W[i])
	}

	fmt.Println("--- i = 0 ---")
	printMatrix(L)

	for i := 1; i < n-1; i++ {
		L = extendShortestPaths(L, W)

		fmt.Printf("--- i = %d ---\n", i)
		printMatrix(L)
	}

	return L
}

func printMatrix(W [][]int) {
	n := len(W)

	for i := range n {
		for j := range n {
			if W[i][j] == 10000 {
				fmt.Print("inf  ")
			} else {
				fmt.Printf("%3d  ", W[i][j])
			}
		}

		fmt.Println()
	}
}

func main() {
	W := [][]int{
		{0, 3, 8, 10000, -4},
		{10000, 0, 10000, 1, 7},
		{10000, 4, 0, 10000, 10000},
		{2, 10000, -5, 0, 10000},
		{10000, 10000, 10000, 6, 0},
	}

	fmt.Println("--- graph ---")
	printMatrix(W)

	fmt.Println("--- slow all pairs shortest paths ---")
	L := slowAllPairsShortestPaths(W)

	fmt.Println("--- result ---")
	printMatrix(L)
}
