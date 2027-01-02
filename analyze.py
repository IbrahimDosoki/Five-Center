import json
from pathlib import Path
from collections import Counter

extract_path = Path(r"C:\Users\hima\Desktop\laravel\five-center\graphify-out\.graphify_extract.json")
extract = json.loads(extract_path.read_text(encoding="utf-8"))

nodes = extract["nodes"]
edges = extract["edges"]

# Get unique node types
types = set(n.get("type", "unknown") for n in nodes)
print(f"Node types: {types}")

# Get edge labels
relations = set()
for e in edges:
    relations.add(e.get("label", "unknown"))
print(f"Edge labels: {relations}")

# Count nodes by type
type_counts = Counter(n.get("type", "unknown") for n in nodes)
print(f"Node counts by type: {dict(type_counts)}")

# Count edges by label
edge_counts = Counter(e.get("label", "unknown") for e in edges)
print(f"Edge counts by label: {dict(edge_counts)}")

# Print first few nodes
print(f"\nFirst 5 nodes:")
for n in nodes[:5]:
    print(f"  id: {n.get('id')}, label: {n.get('label')}, type: {n.get('type')}, file: {n.get('source_file')}")

# Print first few edges
print(f"\nFirst 5 edges:")
for e in edges[:5]:
    print(f"  source: {e.get('source')}, target: {e.get('target')}, label: {e.get('label')}")
