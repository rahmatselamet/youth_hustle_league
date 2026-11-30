<task_objective>
Analisis kebutuhan/error pada sistem UKI Workshop, lalu berikan solusi bertahap.
TANPA mengubah file. Output berakhir dengan menunggu persetujuan user.
</task_objective>

<detailed_sequence_of_steps>
1. Baca semua file lampiran user terlebih dahulu. Sebutkan file apa saja yang dibaca.
2. Jika informasi kurang, baca file terkait dalam lingkup case:
   route -> Controller -> Model (scope) -> migration -> api.js -> view Vue.
   Jangan melebar ke modul lain.
3. Tulis temuan dengan struktur:
   - Kesimpulan (1-3 baris)
   - Alur existing (siapa memanggil apa)
   - Penyebab/diagnosis, dengan bukti file + baris
   - FILE YANG PERLU DIUBAH (daftar)
4. Jika ada hal yang belum pasti: tandai ASUMSI dan sebutkan cara memastikan.
5. Jika butuh klarifikasi: maksimal 3 pertanyaan, lalu BERHENTI menunggu jawaban.
6. Jangan berikan kode dulu kecuali user menyetujui solusinya.
7. Jangan jalankan command/ migration/ perubahan database.
</detailed_sequence_of_steps>