import re, json, pickle, math, sys

# 1. Cek argumen terminal agar tidak error saat dijalankan
if len(sys.argv) != 3:
    print("Penggunaan: python tf-idf.py [path/data.json] [nama_output.pickle]")
    sys.exit(1)

input_file = sys.argv[1]
output_file = sys.argv[2]

# 2. Membaca dataset JSON dan file Stopwords
# 'book.json' harus dibaca per baris karena format Scrapy
try:
    data = open(input_file).read().split("\n")
    sw = open("stopword.txt").read().split("\n")
except FileNotFoundError:
    print("Error: File book.json atau stopword.txt tidak ditemukan!")
    sys.exit(1)

content = []
for x in data:
    try:
        content.append(json.loads(x))
    except:
        continue

# 3. Fungsi pembersihan teks (Data Cleaning)
def clean_text(text):
    text = text.lower()
    text = re.sub(r"[^a-z0-9 ]", " ", text) # Menghapus simbol/tanda baca
    return text

# 4. Tahap perhitungan TF (Term Frequency) dan DF (Document Frequency)
df_data = {}
tf_data = {}

for item in content:
    # Menggunakan key 'book_title' sesuai hasil scraping kamu
    text = clean_text(item["book_title"]) 
    words = text.split()
    tf = {}

    for w in words:
        if w in sw or w == "": continue # Filter stopwords
        tf[w] = tf.get(w, 0) + 1
        df_data[w] = df_data.get(w, 0) + 1

    # Menggunakan 'url' sebagai ID unik untuk setiap buku
    tf_data[item["url"]] = tf

# 5. Tahap perhitungan IDF (Inverse Document Frequency)
idf_data = {}
total_docs = len(tf_data)
for word in df_data:
    # Rumus: 1 + log(Total Dokumen / Jumlah Dokumen dengan kata tersebut)
    idf_data[word] = 1 + math.log10(total_docs / df_data[word])

# 6. Pembuatan Inverted Index (Indeks Terbalik) berbasis TF-IDF
index = {}
for word in df_data:
    docs = []
    for item in content:
        tf_value = tf_data[item["url"]].get(word, 0)
        score = tf_value * idf_data[word] # Menghasilkan nilai Similarity/Skor
        if score > 0:
            docs.append({
                "url": item["url"], 
                "title": item["book_title"],
                "image": item["image-url"],
                "price": item["price"],
                "score": score
            })
    index[word] = docs

# 7. Menyimpan hasil indeks ke dalam file biner (Pickle)
with open(output_file, "wb") as f:
    pickle.dump(index, f)

print(f"Berhasil! Indeks telah dibuat: {output_file}")