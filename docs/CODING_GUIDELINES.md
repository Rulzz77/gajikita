# Coding Guidelines

- Gunakan PSR-12 dan autoload PSR-4 namespace `App\\`.
- Nama class PascalCase; method dan variabel camelCase; tabel snake_case plural.
- Controller menangani HTTP; service menyimpan aturan bisnis; model mendefinisikan relasi dan casts.
- Gunakan Form Request atau `$request->validate()` untuk input pengguna.
- Hindari query raw apabila Eloquent/Query Builder memadai.
- Pakai transaksi untuk proses multi-tabel yang harus atomik.
- Escape output di Blade dengan `{{ }}`; hindari `{!! !!}` untuk input pengguna.
- Jangan commit `.env`, `vendor/`, log, atau kredensial.
- Tambahkan unit test untuk algoritma dan feature test untuk alur HTTP/database.
