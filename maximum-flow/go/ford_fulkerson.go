package main

import "fmt"

func fordFulkerson(graph *Graph) {
	for {
		residualNetwork := graph.ConstructResidualNetwork()

		fmt.Println("--- residual network ---")
		PrintResidualNetwork(residualNetwork)

		fmt.Println("--- breadth first search ---")
		graph.BreadthFirstSearch(residualNetwork)

		existsAugmentingPath, augmentingPath, newFlow := graph.ExistsAugmentingPath(graph.vertices["s"], graph.vertices["t"])
		if !existsAugmentingPath {
			break
		}

		fmt.Println("--- augmenting path ---")
		for _, edge := range augmentingPath {
			fmt.Printf("%s -> %s / %d -> %d\n", edge.start, edge.finish, edge.flow, newFlow)
		}

		fmt.Println("--- push flow ---")
		graph.PushFlow(augmentingPath, newFlow)
	}
}

func main() {
	vertices := make(map[string]*Vertex)
	vertices["s"] = CreateVertex("s")
	vertices["v1"] = CreateVertex("v1")
	vertices["v2"] = CreateVertex("v2")
	vertices["v3"] = CreateVertex("v3")
	vertices["v4"] = CreateVertex("v4")
	vertices["t"] = CreateVertex("t")

	edges := make([]*Edge, 0)
	edges = append(edges, createEdge("s", "v1", 16))
	edges = append(edges, createEdge("s", "v2", 13))
	edges = append(edges, createEdge("v1", "v2", 10))
	edges = append(edges, createEdge("v1", "v3", 12))
	edges = append(edges, createEdge("v2", "v1", 4))
	edges = append(edges, createEdge("v2", "v4", 14))
	edges = append(edges, createEdge("v3", "v2", 9))
	edges = append(edges, createEdge("v3", "t", 20))
	edges = append(edges, createEdge("v4", "v3", 7))
	edges = append(edges, createEdge("v4", "t", 4))

	graph := &Graph{vertices: vertices, edges: edges}
	graph.InitializeGraph()

	fmt.Println("--- graph ---")
	graph.PrintGraph()

	fmt.Println("--- Ford-Fulkerson method ---")
	fordFulkerson(graph)

	fmt.Println("--- result ---")
	totalFlow := 0
	for _, edge := range graph.edges {
		fmt.Printf("%s -> %s flow = %d residual capacity = %d\n", edge.start, edge.finish, edge.flow, edge.residualCapacity)

		if edge.finish == "t" {
			totalFlow += edge.flow
		}
	}
	fmt.Printf("total flow = %d\n", totalFlow)
}
