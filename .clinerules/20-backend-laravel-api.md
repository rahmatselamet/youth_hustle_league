---
paths:
  - "api.ukiworkshop.com/app/**"
  - "api.ukiworkshop.com/routes/**"
  - "api.ukiworkshop.com/config/**"
---

# 20 - Backend Laravel API

Fakta stack, helper, dan konvensi dasar ada di `10-identitas-project.md`.

## Sebelum menulis kode

Baca satu modul sejenis sebagai acuan: route -> controller -> model (+ scope) -> migration.
Jangan mengarang pola baru bila pola existing sudah ada.

## Response dan validasi

- Selalu `successResp(...)` / `errorResp(...)`. Jangan mengubah struktur `{status, message, data, total}`
  karena frontend membaca field `status`.
- Validasi inline (`$request->validate()` / `Validator::make()`), pesan error Bahasa Indonesia.
- Field opsional dicek dengan `isValidReq($request, 'field')`.

## Pola method (ikuti gaya existing)

```php
public function index(Request $request){
    try {
        $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
        $query = NamaModel::query()->order($request)->filter($request);

        $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);

        return successResp("",$result);
    } catch (\Exception $e) {
        return errorResp($e->getMessage(),422);
    }
}

public function store(Request $request){
    try {
        $validator = Validator::make($request->all(), [
            'name'   => 'required',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return errorResp($validator->errors()->first(), 422);
        }

        $data = NamaModel::create($request->only(['name','status']));

        return successResp("Data berhasil disimpan",$data);
    } catch (\Exception $e) {
        return errorResp($e->getMessage(),422);
    }
}
```

## Model baru

Wajib menyertakan `$fillable` dan dua scope berikut:

```php
public function scopeOrder($query,$request){
    if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
        return $query->orderby($request->orderby,$request->sort);
    }
}

public function scopeFilter($query,$request){
    if(isValidReq($request,'key')){
        $query->where(function($sub) use($request) {
            $sub->where("name","ilike",'%'.$request->key.'%');
        });
    }
}
```

## Route dan hak akses

- Tambah route di `routes/api.php` dalam group `v1`, dan di dalam group `middleware => jwt.auth`
  bila butuh login.
- Jika membuat modul/menu baru: sebutkan kebutuhan entri di `MenuSeeder.php`
  (`name`, `desc`, `sequence`, `parent_id`, `link`, `icon`, `actions`).
  Seeding dijalankan user secara manual, jangan dijalankan sendiri.

## Dilarang

- Menambah Form Request atau API Resource baru kecuali diminta.
- Mengubah nama method/route existing atau mengubah response shape modul lain.
- Menjalankan `route:cache` / `config:cache` / migration secara otomatis.
