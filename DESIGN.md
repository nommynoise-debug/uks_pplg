# DESIGN.md — UKATEL (UKS Lulu Sehat)

## 1. Identity & Character
- **Product**: Sistem Informasi Usaha Kesehatan Sekolah (UKATEL — Unit Kesehatan Telkom).
- **Mood**: Tenang, klinis-botanical, tertib seperti buku rekam medis modern, hangat tanpa terasa kaku atau seperti template SaaS generik.
- **Mode**: Operate (aplikasi operasional harian petugas UKS: keputusan cepat tentang siswa yang sedang istirahat, alergi, dan stok obat).

## 2. Color System (2 Core Neutrals + 1 Brand Green + 1 Clinical Alert)
- **Canvas (Warm Linen-Sage)**: `#f5f7f4` — dasar halaman yang tenang di mata, bukan putih polos steril dan bukan pastel hijau menyilaukan.
- **Surface (Pure Paper)**: `#ffffff` — panel data dan formulir dengan batas hairline `#dce5de` (tanpa shadow mengambang di setiap kotak).
- **Subtle Surface**: `#eef3ef` — filter bar, header tabel, dan panel sekunder.
- **Ink Primary**: `#172620` — teks utama kontras tinggi (> 12:1 terhadap putih).
- **Ink Secondary**: `#4f635a` — teks pendukung dan label.
- **Primary Brand (Botanical Forest)**: `#1b5e43` (hover `#144833`) — warna solid untuk aksi utama dan indikator navigasi aktif (tanpa gradient).
- **Soft Sage Tint**: `#e6f2ec` — latar halus status aktif dan highlight ringan.
- **Clinical Cross Red (dari logo UKATEL)**: `#c93335` — khusus untuk peringatan kritis (stok habis, tombol hapus, golongan darah / alergi penting).
- **Warning Amber**: `#b45309` (bg `#fef3c7`) — stok obat menipis dan catatan alergi.

## 3. Typography
- **Display / Headings / KPI Numbers**: `Newsreader` (serif editorial dengan `font-variant-numeric: tabular-nums`) — memberi karakter rekam medis yang berwibawa dan membedakan dari font sans generik.
- **UI / Body / Tables**: `IBM Plex Sans` — sangat jernih untuk data tabel, formulir, dan angka medis.
- **Clinical Codes (NIS, Kode Obat, Kode Kunjungan)**: `IBM Plex Mono` — rapi dan mudah dipindai.

## 4. Shape, Elevation & Motion Rules (Anti-Slop + Impeccable)
- **Border Radius**: Terukur dan konsisten — `6px` untuk input & badge, `8px` untuk tombol & nav-link, `12px` untuk panel utama. Tidak ada pill-shape seragam di semua elemen.
- **Elevation**: Datar (flat with crisp `1px` border `#dce5de`) untuk hampir semua panel. Shadow ringan hanya digunakan pada elemen yang benar-benar melayang (sidebar mobile drawer / dropdown).
- **No Decoration Without Purpose**:
  - Tidak ada gradient tombol atau gradient banner.
  - Tidak ada glassmorphism/blur massal.
  - Tidak ada titik status (dot) dekoratif tanpa status live nyata.
  - Tidak ada eyebrow pill badge di atas headline.
  - Tidak ada 4 kartu statistik identik yang sama besar di Dashboard; tata letak mengikuti prioritas kerja petugas UKS.
- **Motion**: Hanya transisi hover/focus cepat (`140ms ease`) tanpa animasi mengambang atau loop.
