package main

import (
	"fmt"
)

func floydWarshall(W [][]int) [][]int {
	n := len(W)

	D := make([][]int, n)
	for i := range n {
		D[i] = make([]int, n)
	}

	copy(D, W)

	for k := range n {
		fmt.Printf("--- n = %d ---\n", k)

		new_W := make([][]int, n)
		for i := range n {
			new_W[i] = make([]int, n)
		}

		for i := range n {
			for j := range n {
				new_W[i][j] = min(D[i][j], D[i][k]+D[k][j])
			}
		}

		copy(D, new_W)

		printMatrix(D)
	}

	return D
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

	fmt.Println("--- Floyd-Warshall alrogithm ---")
	D := floydWarshall(W)

	fmt.Println("--- result ---")
	printMatrix(D)
}
