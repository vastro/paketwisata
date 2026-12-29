# Deploy Sindu Wisata lewat GitHub

Repositori: https://github.com/vastro/paketwisata (branch `main`).

## Hostinger (otomatis)
1. hPanel → **Websites** → pilih domain → **Deployments** → **Connect repository** → pilih `vastro/paketwisata`,
   branch `main`, folder tujuan: `public_html` (atau subfolder tempat situs berada).
2. Setelah deploy pertama, buka File Manager di hPanel dan **isi kredensial database** di `config/config.php`
   (DB_NAME, DB_USER, DB_PASS). Jangan commit password ke GitHub.
3. Buka `https://domainanda/install.php` sekali, login `/admin/` (admin / sindu12345), ganti kata sandi, hapus `install.php`.
   Catatan: karena Hostinger menimpa file saat tiap deploy, jangan hapus `install.php` di repo sebelum siap;
   cukup kosongkan/hapus file itu di repo setelah instalasi selesai.
4. Setiap `git push` ke `main` otomatis dipasang ke hosting.

## Push manual dari komputer
```bash
git clone https://github.com/vastro/paketwisata.git
cd paketwisata
# (perubahan)
git add -A && git commit -m "Update"
git push origin main
```
