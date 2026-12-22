import sys
from collections import defaultdict
from enum import Enum


class Color(Enum):
    WHITE = "white"
    GRAY = "gray"
    BLACK = "black"


class Vertex:
    def __init__(self, name, color=Color.WHITE):
        self.name = name
        self.predecessor = None
        self.color = color


class Edge:
    def __init__(self, start, finish, capacity):
        self.start = start
        self.finish = finish
        self.capacity = capacity
        self.flow = 0

    @property
    def residual_capacity(self):
        return self.capacity - self.flow


class Graph:
    def __init__(self, vertices, edges):
        self.vertices = vertices
        self.edges = edges
        self.edges_dict = {}
        self.adjacency_lists = defaultdict(list)

        self.__initialize__adjacency_lists()
        self.__initialize_edges_dict()

    def construct_residual_network(self):
        residual_network = defaultdict(list)
        for edge in self.edges:
            if edge.residual_capacity > 0:
                residual_network[edge.start].append(edge)

        return residual_network

    def print_graph(self):
        for k in self.vertices:
            print(f"{k}: ", end="")

            adjacency_list = self.adjacency_lists[k]
            for i, edge in enumerate(adjacency_list):
                print(
                    f"{edge.finish} ({edge.capacity} / {edge.flow} / {edge.residual_capacity})",
                    end=" -> " if i < len(adjacency_list) - 1 else "",
                )

            print()

    def print_residual_network(self, residual_network):
        for k in residual_network:
            print(f"{k}: ", end="")
            for i, edge in enumerate(residual_network[k]):
                print(
                    f"{edge.finish} ({edge.capacity} / {edge.flow} / {edge.residual_capacity})",
                    end=" -> " if i < len(residual_network[k]) - 1 else "",
                )

            print()

    def breadth_first_search(self, s, residual_network):
        for v in self.vertices.values():
            v.color = Color.WHITE
            v.predecessor = None

        s.color = Color.GRAY

        vertices_list = [s]

        while vertices_list:
            u = vertices_list.pop(0)

            adjacency_list = residual_network[u.name]
            for adjacency in adjacency_list:
                v = self.vertices[adjacency.finish]
                if v.color == Color.WHITE:
                    print(f"{v.name} is discovered.")

                    v.color = Color.GRAY
                    v.predecessor = u

                    vertices_list.append(v)

            print(f"{u.name} finished.")

            u.color = Color.BLACK

    def exists_augmenting_path(self, s, t):
        augmenting_path = []
        p = t
        flow = sys.maxsize
        while p.predecessor:
            edge = self.edges_dict[f"{p.predecessor.name}-{p.name}"]
            augmenting_path.append(edge)
            flow = min(flow, edge.residual_capacity)

            p = p.predecessor

        return p == s, augmenting_path, flow

    def push_flow(self, augumenting_paths, flow):
        for edge in augumenting_paths:
            print(f"{edge.start} -> {edge.finish} / {edge.flow} -> {edge.flow + flow}")
            edge.flow = edge.flow + flow

            print(f"{edge.finish} -> {edge.start} / {edge.flow} -> {edge.flow - flow}")
            reversed_edge = self.edges_dict[f"{edge.finish}-{edge.start}"]
            reversed_edge.flow = reversed_edge.flow - flow

    def __initialize__adjacency_lists(self):
        for edge in self.edges:
            start = edge.start
            self.adjacency_lists[start].append(edge)

    def __initialize_edges_dict(self):
        for edge in self.edges:
            self.edges_dict[f"{edge.start}-{edge.finish}"] = edge
            reversed_edge = Edge(edge.finish, edge.start, edge.capacity)
            self.edges_dict[f"{edge.finish}-{edge.start}"] = reversed_edge
