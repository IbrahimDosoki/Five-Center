import json
from pathlib import Path

# Load the extraction data
extract_path = Path(r"C:\Users\hima\Desktop\laravel\five-center\graphify-out\.graphify_extract.json")
extract = json.loads(extract_path.read_text(encoding="utf-8"))

# Load the semantic data
semantic_path = Path(r"C:\Users\hima\Desktop\laravel\five-center\graphify-out\.graphify_semantic.json")
semantic = json.loads(semantic_path.read_text(encoding="utf-8"))

# Try to create a basic graph.json structure
nodes = extract["nodes"]
edges = extract["edges"]

# Build a simple graph structure
graph = {
    "nodes": [],
    "edges": []
}

# Add nodes
for n in nodes:
    graph["nodes"].append({
        "id": n["id"],
        "label": n["label"],
        "type": n.get("type", "code"),
        "source_file": n.get("source_file", "")
    })

# Add edges
for e in edges:
    graph["edges"].append({
        "source": e["source"],
        "target": e["target"],
        "relation": e.get("relation", "connects"),
        "context": e.get("context", ""),
        "confidence": e.get("confidence", "EXTRACTED"),
        "source_file": e.get("source_file", ""),
        "weight": e.get("weight", 1.0)
    })

# Write graph.json
output_path = Path(r"C:\Users\hima\Desktop\laravel\five-center\graphify-out\graph.json")
output_path.write_text(json.dumps(graph, indent=2), encoding="utf-8")
print(f"Created graph.json with {len(graph['nodes'])} nodes and {len(graph['edges'])} edges")
