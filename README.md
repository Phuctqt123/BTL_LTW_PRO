# GreenNest Landscape - About And FAQ/QA

Project PHP thuan cho trang gioi thieu, FAQ/QA, chatbot RAG va khu vuc quan tri noi dung. Code da duoc chuyen sang cau truc gan MVC voi front controller trong `public/`.

## Cau Truc Thu Muc

```text
BTL_LTW/
+-- app/
|   +-- Controllers/
|   |   +-- Api/
|   |   |   +-- pages.php
|   |   |   +-- rag_llm.py
|   |   |   +-- upload-video.php
|   +-- Core/
|   |   +-- BaseController.php
|   |   +-- Database.php
|   |   +-- Env.php
|   |   +-- bootstrap.php
|   |   +-- helpers.php
|   +-- Models/
|   |   +-- data.php
|   +-- Views/
|       +-- admin/
|       +-- pages/
|       +-- partials/
+-- config/
|   +-- database.php
|   +-- rag-requirements.txt
+-- database/
|   +-- migrations/
|       +-- schema.sql
+-- public/
|   +-- assets/
|   +-- .htaccess
|   +-- app.php
|   +-- index.php/        # Thu muc bi Windows khoa tren may hien tai
+-- storage/
|   +-- cache/
|   +-- logs/
|   +-- rag/
|   +-- uploads/
|   +-- video_raw/
|   +-- videos/
+-- .env.example
+-- .htaccess
+-- composer.json
+-- console.php
+-- README.md
```

## URL Chinh

- Public: `http://localhost/BTL_LTW/zabout.php`
- FAQ: `http://localhost/BTL_LTW/faq.php`
- Admin: `http://localhost/BTL_LTW/admin/index.php`
- API page: `http://localhost/BTL_LTW/api/pages.php?slug=about`

`public/` la thu muc nen public ra Internet. Neu XAMPP van tro vao thu muc project goc, file `.htaccess` o root se rewrite request vao `public/app.php` va chan truy cap truc tiep `app`, `config`, `database`, `.env`, `storage` noi bo.

Luu y: tren may hien tai, Windows dang khoa ten `public/index.php` o dang thu muc rong nen front controller tam nam tai `public/app.php`. Khi co quyen xoa thu muc bi khoa do, co the doi `app.php` thanh dung dang chuan `index.php` va sua `.htaccess` tu `app.php` thanh `index.php`.

## Cai Dat

1. Copy `.env.example` thanh `.env`, sau do cap nhat thong tin DB va `GOOGLE_API_KEY` neu dung chatbot.

2. Import database:

```text
database/migrations/schema.sql
```

Hoac chay:

```powershell
C:\xampp\php\php.exe console.php migrate
```

3. Cai dependency RAG neu dung chatbot:

```powershell
pip install -r config/rag-requirements.txt
python app/Controllers/Api/rag_llm.py
```

## Runtime Data

- Anh upload: `storage/uploads/pages/`
- Video goc: `storage/video_raw/`
- Video HLS upload moi: `storage/videos/about/`
- Log FFmpeg: `storage/logs/ffmpeg-upload.log`
- Du lieu chatbot: `storage/rag/RAG.txt`
- Asset public: `public/assets/`

`storage/bin/ffmpeg.exe` la file runtime local va dang duoc ignore khi push. Neu clone project sang may khac, can dat `ffmpeg.exe` vao `storage/bin/` hoac cau hinh `FFMPEG_PATH` trong `.env`.

## Ghi Chu

- Admin hien van giu URL cu (`/admin/pages.php`, `/admin/faqs.php`, `/admin/rag.php`) de de chay tren project hien tai.
- `public/assets/vendor/srtdash` chi giu asset SRTDash can cho admin, khong con template demo.
- Nen cau hinh web server tro document root vao `public/` khi deploy that.
