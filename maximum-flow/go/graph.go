package main

import (
	"fmt"
	"math"
)

type Color int

const (
	white Color = iota
	gray
	black
)

type Vertex struct {
	name        string
	color       Color
	predecessor *Vertex
}

func CreateVertex(name string) *Vertex {
	return &Vertex{name: name, color: white, predecessor: nil}
}

type Edge struct {
	start            string
	finish           string
	capacity         int
	flow             int
	residualCapacity int
}

func createEdge(start, finish string, capacity int) *Edge {
	return &Edge{start: start, finish: finish, capacity: capacity, flow: 0, residualCapacity: capacity}
}

type Graph struct {
	vertices      map[string]*Vertex
	edges         []*Edge
	edgesMap      map[string]*Edge
	adjacencyList map[string][]*Edge
}

func (graph *Graph) InitializeGraph() {
	graph.adjacencyList = make(map[string][]*Edge)
	graph.edgesMap = make(map[string]*Edge)

	for name := range graph.vertices {
		graph.adjacencyList[name] = make([]*Edge, 0)
	}

	for _, edge := range graph.edges {
		graph.adjacencyList[edge.start] = append(graph.adjacencyList[edge.start], edge)
		graph.edgesMap[fmt.Sprintf("%s-%s", edge.start, edge.finish)] = edge
		reversedEdge := createEdge(edge.finish, edge.start, edge.capacity)
		graph.edgesMap[fmt.Sprintf("%s-%s", edge.finish, edge.start)] = reversedEdge
	}
}

func (graph *Graph) ConstructResidualNetwork() map[string][]*Edge {
	residualNetwork := make(map[string][]*Edge)

	for v := range graph.vertices {
		residualNetwork[v] = make([]*Edge, 0)
	}

	for _, edge := range graph.edges {
		if edge.residualCapacity > 0 {
			residualNetwork[edge.start] = append(residualNetwork[edge.start], edge)
		}
	}

	return residualNetwork
}

func (graph *Graph) BreadthFirstSearch(residualNetwork map[string][]*Edge) {
	for name := range graph.vertices {
		graph.vertices[name].color = white
		graph.vertices[name].predecessor = nil
	}

	graph.vertices["s"].color = gray
	fmt.Println("s is discoverd.")

	queue := make([]*Vertex, 0)
	queue = append(queue, graph.vertices["s"])

	for len(queue) > 0 {
		u := queue[0]
		queue = queue[1:]

		adjacencyList := residualNetwork[u.name]
		for _, adjacency := range adjacencyList {
			v := graph.vertices[adjacency.finish]
			if v.color == white {
				fmt.Printf("%s is discovered.\n", v.name)

				v.color = gray
				v.predecessor = u

				queue = append(queue, v)
			}
		}

		fmt.Printf("%s is finished.\n", u.name)

		u.color = black
	}
}

func (graph *Graph) ExistsAugmentingPath(s, t *Vertex) (bool, []*Edge, int) {
	augmentingPath := make([]*Edge, 0)
	newFlow := math.MaxInt64
	p := t
	for ; p.predecessor != nil; p = p.predecessor {
		edge := graph.edgesMap[fmt.Sprintf("%s-%s", p.predecessor.name, p.name)]
		augmentingPath = append(augmentingPath, edge)
		newFlow = min(newFlow, edge.residualCapacity)
	}

	return p == s, augmentingPath, newFlow
}

func (graph *Graph) PushFlow(augmentingPath []*Edge, newFlow int) {
	for _, edge := range augmentingPath {
		fmt.Printf("%s -> %s: now flow = %d -> new flow = %d\n", edge.start, edge.finish, edge.flow, edge.flow+newFlow)
		edge.flow = edge.flow + newFlow
		edge.residualCapacity = edge.capacity - edge.flow
		fmt.Printf("%s -> %s: now flow = %d -> new flow = %d\n", edge.finish, edge.start, edge.flow, edge.flow-newFlow)
		reversedEdge := graph.edgesMap[fmt.Sprintf("%s-%s", edge.finish, edge.start)]
		reversedEdge.flow = reversedEdge.flow - newFlow
	}
}

func (graph *Graph) PrintGraph() {
	for name := range graph.vertices {
		fmt.Printf("%s: ", name)

		adjacency_list := graph.adjacencyList[name]
		for i, edge := range adjacency_list {
			fmt.Printf("%s (%d / %d / %d)", edge.finish, edge.capacity, edge.flow, edge.residualCapacity)
			if i < len(adjacency_list)-1 {
				fmt.Print(" -> ")
			}
		}

		fmt.Println()
	}
}

func PrintResidualNetwork(residualNetwork map[string][]*Edge) {
	for name := range residualNetwork {
		fmt.Printf("%s: ", name)

		edges := residualNetwork[name]
		for i, edge := range edges {
			fmt.Printf("%s (%d / %d / %d)", edge.finish, edge.capacity, edge.flow, edge.residualCapacity)
			if i < len(edges)-1 {
				fmt.Print(" -> ")
			}
		}

		fmt.Println()
	}
}
