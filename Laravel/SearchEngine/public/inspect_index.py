import sys
import json
import pickle

if len(sys.argv) < 2:
    print('\nUsage: python inspect_index.py index_buku.pickle [count]\n')
    sys.exit(1)

index_filename = sys.argv[1]
count = int(sys.argv[2]) if len(sys.argv) > 2 else 10

try:
    with open(index_filename, 'rb') as f:
        index_file = pickle.load(f)
except FileNotFoundError:
    print(json.dumps({'error': 'file_not_found', 'message': f'File {index_filename} not found'}))
    sys.exit(0)

# Collect unique docs by url
seen = {}
for key, docs in index_file.items():
    for doc in docs:
        url = doc.get('url', '')
        if url and url not in seen:
            seen[url] = doc
        if len(seen) >= count:
            break
    if len(seen) >= count:
        break

results = list(seen.values())[:count]
# output JSON utf-8
sys.stdout.buffer.write(json.dumps(results, ensure_ascii=False, indent=2).encode('utf-8'))
