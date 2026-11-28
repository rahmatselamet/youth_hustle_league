# 10 - Identitas Project (FAKTA)

Sistem manajemen **bengkel mobil** (mayoritas mobil; motor juga dipakai).
"Workshop" di sini berarti **bengkel**, BUKAN pelatihan. Nama internal: `uki-motor`.

## Workspace

Root: `d:\web_sistem\sistem_ukiworkshop`, berisi DUA aplikasi terpisah:

- `api.ukiworkshop.com/` -> backend Laravel (API saja)
- `ukiworkshop.com/` -> frontend Vue (SPA admin)

Selalu pakai path relatif dari root, contoh:
`api.ukiworkshop.com/app/Http/Controllers/API/v1/BrandController.php`

## Stack (jangan dilanggar)

- Laravel **8.75**, PHP **^7.3|^8.0**. Jangan pakai fitur Laravel 9+/PHP 8.1+
  (enum, readonly, `Route::controller`, attribute PHP 8, `casts()` sebagai method).
- Auth: **tymon/jwt-auth**, middleware `jwt.auth`.
- Database: **PostgreSQL** (`pgsql`).
- Frontend: **Vue 2** + vue-cli + CoreUI + bootstrap-vue (bukan Vue 3).
- Sudah tersedia: maatwebsite/excel, laravel-dompdf, intervention/image v3, spatie/pdf-to-image,
  pusher, doctrine/dbal. Jangan usulkan library baru untuk kebutuhan yang sudah tercakup.

## Konvensi inti backend

- Response WAJIB lewat helper global, bukan `response()->json()` manual:
  `successResp($message,$data,$total)` -> `{status:true,message,data,total}`
  `errorResp($message,$code)` -> `{status:false,message,data:{}}` (default code 200; lazim dipakai 422)
- Field opsional dicek dengan `isValidReq($request,'field')`, bukan `$request->has()`.
- Nama method controller: `index`, `show`, `store`, `update`, `delete` (**bukan `destroy`**).
- **Tidak ada `app/Http/Requests`**: validasi inline di controller.
- Model baru wajib punya `scopeOrder` + `scopeFilter` (pola lengkap di `20-backend-laravel-api.md`).
- Route di `routes/api.php` dalam group `v1` (sintaks `['uses' => 'XController@method']`);
  jika butuh login, di dalam group `middleware => jwt.auth`.
- Menu & izin diatur `database/seeders/MenuSeeder.php` (`link`, `icon`, `parent_id`, `actions`).

## Konvensi inti frontend

- Endpoint terpusat di `src/utils/api.js` (peta nama -> URI). Modul baru WAJIB menambah entri di sini.
- Struktur: `src/views`, `src/components`, `src/containers`, `src/store`, `src/routers`.
- Response API dicek lewat field `status`, bukan `success`.

## Testing

Test suite praktis kosong (hanya `ExampleTest`). Verifikasi utama = langkah manual di localhost:
halaman yang dibuka, aksi, data uji, hasil yang diharapkan.

## Navigasi

Grup menu + prefix route API: `50-peta-modul.md`.
Sumber kebenaran: `routes/api.php` dan `database/seeders/MenuSeeder.php`.
