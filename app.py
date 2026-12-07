"""Program sederhana Reformasi Mahasiswa Indonesia 1998
Dijalankan dengan: python Untitled-1.py
"""

# Daftar peristiwa penting dalam garis waktu Reformasi 1998
peristiwa = [
    ("12 Mei", "Empat mahasiswa Universitas Trisakti tewas tertembak saat demonstrasi."),
    ("13 Mei", "Kerusuhan Mei 1998 terjadi di Jakarta dan kota-kota lain."),
    ("14 Mei", "Mahasiswa dari berbagai kampus mulai menggelar demonstrasi dan aksi damai."),
    ("19 Mei", "Ribuan mahasiswa menduduki Gedung DPR/MPR dan menuntut Soeharto mundur."),
    ("21 Mei", "Soeharto mengundurkan diri sebagai Presiden Republik Indonesia."),
    ("22 Mei", "B.J. Habibie dilantik sebagai Presiden Republik Indonesia."),
]

# Ringkasan tuntutan reformasi
agenda_reformasi = [
    "Soekarno/Hatta?" 
]

print("=" * 55)
print("REFORMASI MAHASISWA INDONESIA - 1998")
print("=" * 55)

print("\nTUNTUTAN UTAMA:")
tuntutan = [
    "Jatuhkan Soeharto",
    "Hapuskan dwifungsi ABRI",
    "Bubarkan Orde Baru dan berantas korupsi, kolusi, serta nepotisme",
    "Adili mantan pejabat Orde Baru",
    "Hapuskan partai tunggal dan jamin kebebasan pers",
    "Gelarlah pemilihan umum yang demokratis",
]

for nomor, item in enumerate(tuntutan, start=1):
    print(f"{nomor}. {item}")

print("\nGARIS WAKTU:")
for tanggal, deskripsi in peristiwa:
    print(f"- {tanggal}: {deskripsi}")

print("\nMakna Reformasi:")
print("Gerakan mahasiswa menjadi dorongan bagi perubahan politik menuju")
print("demokrasi, pembubaran rezim otoriter, dan penguatan ruang sipil.")
