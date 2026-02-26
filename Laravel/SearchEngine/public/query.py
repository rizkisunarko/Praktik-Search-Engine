import sys
import json
import pickle

# 1. Cek argumen terminal
if len(sys.argv) < 4:
    err = {'error': 'usage', 'message': 'Penggunaan: python query.py [index.pickle] [jumlah_hasil] [kata_kunci]'}
    sys.stdout.buffer.write(json.dumps(err, ensure_ascii=False).encode('utf-8'))
    sys.exit(0)

index_filename = sys.argv[1]
n_results = int(sys.argv[2])
search_query = " ".join(sys.argv[3:]).lower().split(" ")

# 2. Load file indeks (Pickle)
try:
    with open(index_filename, 'rb') as f:
        index_file = pickle.load(f)
except FileNotFoundError:
    err = {'error': 'file_not_found', 'message': f'File {index_filename} tidak ditemukan'}
    sys.stdout.buffer.write(json.dumps(err, ensure_ascii=False).encode('utf-8'))
    sys.exit(0)

# 3. Proses Pencarian Skor
list_doc = {}
for q in search_query:
    try:
        for doc in index_file[q]:
            url = doc['url']
            if url in list_doc:
                list_doc[url]['score'] += doc['score']
            else:
                list_doc[url] = doc
    except KeyError:
        continue

# 4. Sorting berdasarkan Skor Tertinggi (Similarity)
list_results = [list_doc[url] for url in list_doc]
sorted_results = sorted(list_results, key=lambda k: k['score'], reverse=True)

# 5. Kembalikan hasil sebagai JSON
results = []
for data in sorted_results[:n_results]:
    # Ambil path gambar mentah dari data (misal: ../media/cache/...)
    raw_image = data.get('image', '')
    
    # PERBAIKAN: Hapus "../" dan tambahkan domain asli
    # Path asli: ../media/cache/2c/...
    # Hasil baru: https://books.toscrape.com/media/cache/2c/...
    clean_image = "https://books.toscrape.com/" + raw_image.replace("../", "")
    
    # PERBAIKAN: Lengkapi URL detail buku
    raw_url = data.get('url', '')
    clean_url = "https://books.toscrape.com/catalogue/" + raw_url

    results.append({
        'title': data.get('title', ''),
        'score': round(data.get('score', 0), 4),
        'url': clean_url,
        'image': clean_image, # URL gambar sekarang sudah valid
        'price': data.get('price', '')
    })

# Tulis JSON ke stdout
sys.stdout.buffer.write(json.dumps(results, ensure_ascii=False).encode('utf-8'))

