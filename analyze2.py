import json
from pathlib import Path

extract_path = Path(r"C:\Users\hima\Desktop\laravel\five-center\graphify-out\.graphify_extract.json")
extract = json.loads(extract_path.read_text(encoding="utf-8"))

nodes = extract["nodes"]
edges = extract["edges"]

# Check node structure - print keys of first node
print("Node keys:", list(nodes[0].keys()) if nodes else "no nodes")
print("First node:", nodes[0] if nodes else "no nodes")

# Check edge structure - print keys of first edge
print("Edge keys:", list(edges[0].keys()) if edges else "no edges")
print("First edge:", edges[0] if edges else "no edges")

# Print a few nodes with their full data
print("\nFirst 3 nodes:")
for n in nodes[:3]:
    print(json.dumps(n, indent=2)[:500])

# Print a few edges with their full data
print("\nFirst 3 edges:")
for e in edges[:3]:
    print(json.dumps(e, indent=2)[:500])

# Count nodes that have source_file
with_source = sum(1 for n in nodes if n.get("source_file"))
print(f"\nNodes with source_file: {with_source}/{len(nodes)}")

# Count edges
print(f"Total edges: {len(edges)}")

# Look at unique source files
source_files = set(n.get("source_file", "") for n in nodes)
print(f"\nUnique source files: {len(source_files)}")
print("Sample source files:", list(source_files)[:10])

# Check edge source/target
edge_sources = set(e.get("source") for e in edges)
edge_targets = set(e.get("target") for e in edges)
print(f"\nUnique edge sources: {len(edge_sources)}")
print(f"Unique edge targets: {len(edge_targets)}")
print("Sample edge sources:", list(edge_sources)[:5])
print("Sample edge targets:", list(edge_targets)[:5])
