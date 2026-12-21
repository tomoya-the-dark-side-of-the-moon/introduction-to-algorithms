from graph import Edge, Graph, Vertex


def ford_fulkerson(graph):
    while True:
        residual_network = graph.construct_residual_network()

        print("--- residual network ---")
        graph.print_residual_network(residual_network)

        print("--- breadth first search ---")
        graph.breadth_first_search(graph.vertices["s"], residual_network)

        exists_augmenting_path, augmenting_paths, flow = graph.exists_augmenting_path(
            graph.vertices["s"], graph.vertices["t"]
        )
        if not exists_augmenting_path:
            break

        print("--- find augmenting path ---")
        for edge in augmenting_paths:
            print(f"{edge.start} -> {edge.finish} / {edge.flow} -> {edge.flow + flow}")

        graph.push_flow(augmenting_paths, flow)


if __name__ == "__main__":
    vertices = {}
    for name in ["s", "v1", "v2", "v3", "v4", "t"]:
        vertices[name] = Vertex(name)

    edges = []
    edges.append(Edge("s", "v1", 16))
    edges.append(Edge("s", "v2", 13))
    edges.append(Edge("v1", "v2", 10))
    edges.append(Edge("v1", "v3", 12))
    edges.append(Edge("v2", "v1", 4))
    edges.append(Edge("v2", "v4", 14))
    edges.append(Edge("v3", "v2", 9))
    edges.append(Edge("v3", "t", 20))
    edges.append(Edge("v4", "v3", 7))
    edges.append(Edge("v4", "t", 4))

    graph = Graph(vertices, edges)

    print("--- graph ---")
    graph.print_graph()

    print("--- Ford-Fulkerson method ---")
    ford_fulkerson(graph)

    print("--- result ---")
    total_flow = 0
    for edge in graph.edges:
        print(
            f"{edge.start} -> {edge.finish} flow = {edge.flow} / residual flow = {edge.residual_capacity}"
        )

        if edge.finish == "t":
            total_flow += edge.flow
    print(f"total flow = {total_flow}")
