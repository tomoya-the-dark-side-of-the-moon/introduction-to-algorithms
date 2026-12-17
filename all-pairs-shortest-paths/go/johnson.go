package main

import (
	"container/heap"
	"fmt"
	"strconv"
)

type VertexHeap []*Vertex

func (h VertexHeap) Len() int {
	return len(h)
}

func (h VertexHeap) Less(i, j int) bool {
	return h[i].distance < h[j].distance
}

func (h VertexHeap) Swap(i, j int) {
	h[i], h[j] = h[j], h[i]
}

func (h *VertexHeap) Push(x any) {
	item := x.(*Vertex)
	*h = append(*h, item)
}

func (h *VertexHeap) Pop() any {
	old := *h
	n := len(old)
	x := old[n-1]
	*h = old[0 : n-1]

	return x
}

func createExtendedGraph(original *Graph) *Graph {
	verticesForExtendedGraph := make(map[string]*Vertex)
	for _, v := range original.vertices {
		verticesForExtendedGraph[v.name] = &Vertex{name: v.name, distance: v.distance}
	}
	verticesForExtendedGraph["0"] = &Vertex{name: "0", distance: 0}

	edgesForExtendedGraph := make([]*Edge, 0)
	for _, edge := range original.edges {
		edgesForExtendedGraph = append(edgesForExtendedGraph, &Edge{start: edge.start, finish: edge.finish, weight: edge.weight})
	}
	for k := range original.vertices {
		edgesForExtendedGraph = append(edgesForExtendedGraph, &Edge{start: "0", finish: k, weight: 0})
	}

	return &Graph{vertices: verticesForExtendedGraph, edges: edgesForExtendedGraph}
}

func bellmanFord(graph *Graph) bool {
	n := len(graph.edges)
	for i := 1; i < n-1; i++ {
		for _, edge := range graph.edges {
			u := graph.vertices[edge.start]
			v := graph.vertices[edge.finish]
			weight := edge.weight

			Relax(u, v, weight)
		}
	}

	for _, edge := range graph.edges {
		u := graph.vertices[edge.start]
		v := graph.vertices[edge.finish]
		weight := edge.weight

		if v.distance > u.distance+weight {
			return false
		}
	}

	return true
}

func dijkstra(graph *Graph, s *Vertex) {
	InitializeSingleSource(graph, s)

	vertexHeap := &VertexHeap{}
	for _, v := range graph.vertices {
		vertexHeap.Push(v)
	}

	heap.Init(vertexHeap)

	for vertexHeap.Len() != 0 {
		u := heap.Pop(vertexHeap).(*Vertex)
		if u.name == "0" {
			continue
		}

		adjacencyList := graph.adjacencyLists[u.name]
		for _, direction := range adjacencyList {
			v := graph.vertices[direction.direction]
			if v.name == "0" {
				continue
			}

			weight := direction.weight
			Relax(u, v, weight)

			heap.Init(vertexHeap)
		}
	}
}

func johnson(graph *Graph) [][]int {
	extendedGraph := createExtendedGraph(graph)
	extendedGraph.InitializeGraph()

	fmt.Println("--- extended graph ---")
	extendedGraph.PrintGraph()

	fmt.Println("--- Bellman-Ford algorithm ---")
	hasNoNegativeCycle := bellmanFord(extendedGraph)
	if !hasNoNegativeCycle {
		fmt.Println("Extended graph has negative cycle.")

		return nil
	}

	h := make(map[string]int)
	for _, v := range extendedGraph.vertices {
		h[v.name] = v.distance
	}

	for _, edge := range extendedGraph.edges {
		edge.weight = edge.weight + h[edge.start] - h[edge.finish]
	}
	clear(extendedGraph.adjacencyLists)
	extendedGraph.InitializeGraph()

	fmt.Println("--- graph after updating weight ---")
	extendedGraph.PrintGraph()

	n := len(graph.vertices)
	D := make([][]int, n)
	for i := range n {
		D[i] = make([]int, n)
	}

	fmt.Println("--- Dijkstra's algorithm ---")
	for k, v := range extendedGraph.vertices {
		if k == "0" {
			continue
		}

		fmt.Printf("start = %s\n", k)

		dijkstra(extendedGraph, v)

		for _, u := range extendedGraph.vertices {
			if u.name == "0" {
				continue
			}

			i, err := strconv.Atoi(k)
			if err != nil {
				return nil
			}
			j, err2 := strconv.Atoi(u.name)
			if err2 != nil {
				return nil
			}
			D[i-1][j-1] = u.distance + h[u.name] - h[k]
		}
	}

	return D
}

func main() {
	vertices := make(map[string]*Vertex)
	for i := range 5 {
		vertices[strconv.Itoa(i+1)] = &Vertex{name: string(strconv.Itoa(i + 1))}
	}

	edges := make([]*Edge, 0)
	edges = append(edges, &Edge{start: "1", finish: "2", weight: 3})
	edges = append(edges, &Edge{start: "1", finish: "3", weight: 8})
	edges = append(edges, &Edge{start: "1", finish: "5", weight: -4})
	edges = append(edges, &Edge{start: "2", finish: "4", weight: 1})
	edges = append(edges, &Edge{start: "2", finish: "5", weight: 7})
	edges = append(edges, &Edge{start: "3", finish: "2", weight: 4})
	edges = append(edges, &Edge{start: "4", finish: "1", weight: 2})
	edges = append(edges, &Edge{start: "4", finish: "3", weight: -5})
	edges = append(edges, &Edge{start: "5", finish: "4", weight: 6})

	graph := &Graph{vertices: vertices, edges: edges}
	graph.InitializeGraph()

	fmt.Println("-- graph ---")
	graph.PrintGraph()

	fmt.Println("--- Johnson's algorithm ---")
	D := johnson(graph)

	fmt.Println("--- result ---")
	for i := range D {
		for j := range D[i] {
			fmt.Printf("%3d ", D[i][j])
		}
		fmt.Println()
	}
}
