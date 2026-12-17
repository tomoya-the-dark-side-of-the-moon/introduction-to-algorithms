from copy import deepcopy
from graph import Edge, Graph, Vertex, initialize_single_source, relax

import heapq, sys


def bellman_ford(graph, s):
    initialize_single_source(graph, s)

    n = len(graph.vertices)
    i = 0
    while i < n - 1:
        for edge in graph.edges:
            u = graph.vertices[edge.start]
            v = graph.vertices[edge.finish]
            weight = edge.weight

            relax(u, v, weight)

        i += 1

    for edge in graph.edges:
        u = graph.vertices[edge.start]
        v = graph.vertices[edge.finish]
        weight = edge.weight
        if v.distance > u.distance + weight:
            return False

    return True


def dijkstra(graph, s):
    initialize_single_source(graph, s)

    vertices_list = list(graph.vertices.values())
    heapq.heapify(vertices_list)

    while vertices_list:
        u = heapq.heappop(vertices_list)

        adjacency_list = graph.adjacency_lists[u.name]
        for finish, weight in adjacency_list:
            v = graph.vertices[finish]

            relax(u, v, weight)

            heapq.heapify(vertices_list)


def johnson(graph):
    new_vertices = deepcopy(graph.vertices)
    new_edges = deepcopy(graph.edges)

    new_vertices[str(0)] = Vertex(str(0))
    for v in graph.vertices:
        new_edges.append(Edge("0", v, weight=0))

    extended_graph = Graph(new_vertices, new_edges)

    print("--- extended graph ---")
    extended_graph.print_graph()

    print("--- Bellman-Ford algorithm ---")
    has_no_negative_cycle = bellman_ford(extended_graph, new_vertices["0"])
    if not has_no_negative_cycle:
        print("Extended graph has a negative weight cycle.")

        return

    h = {}
    for v in extended_graph.vertices.values():
        h[v.name] = v.distance

    print("--- Update weight ---")
    updated_edges = []
    for edge in extended_graph.edges:
        u_name = edge.start
        v_name = edge.finish
        new_weight = edge.weight + h[u_name] - h[v_name]
        print(
            f"u = {u_name}, v = {v_name} / before = {edge.weight}, after = {new_weight}"
        )

        updated_edges.append(Edge(u_name, v_name, new_weight))

    extended_graph.edges.clear()
    extended_graph.edges.extend(updated_edges)
    extended_graph.update_adjacency_list()

    print("--- extended graph after updating weight ---")
    extended_graph.print_graph()

    print("--- Dijkstra's algorithm ---")
    n = len(graph.vertices)
    D = [[0 for _ in range(n)] for _ in range(n)]
    for s in extended_graph.vertices.values():
        if s.name == "0":
            continue

        print(f"start vertex = {s.name}")

        dijkstra(extended_graph, s)

        for u in extended_graph.vertices.values():
            if u.name == "0":
                continue

            print(f"end = {u.name} / distance = {u.distance}")

            D[int(s.name) - 1][int(u.name) - 1] = u.distance + h[u.name] - h[s.name]

    return D


if __name__ == "__main__":
    vertices = {str(i): Vertex(str(i)) for i in range(1, 6)}

    edges = []
    edges.append(Edge("1", "2", weight=3))
    edges.append(Edge("1", "3", weight=8))
    edges.append(Edge("1", "5", weight=-4))
    edges.append(Edge("2", "4", weight=1))
    edges.append(Edge("2", "5", weight=7))
    edges.append(Edge("3", "2", weight=4))
    edges.append(Edge("4", "1", weight=2))
    edges.append(Edge("4", "3", weight=-5))
    edges.append(Edge("5", "4", weight=6))

    graph = Graph(vertices, edges)

    print("--- graph ---")
    graph.print_graph()

    print("--- Johnson's algorithm ---")
    D = johnson(graph)

    print("--- result ---")
    for row in D:
        for i, d in enumerate(row):
            print(f"{d:>3}", end=", " if i < len(row) - 1 else "")
        print()
