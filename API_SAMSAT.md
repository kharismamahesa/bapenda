# Dokumentasi API Samsat UPT

API untuk integrasi data website masing-masing UPT Samsat dari database utama Bapenda Provinsi Riau.

## Autentikasi (API Key)

Semua endpoint di bawah prefix `/api/samsat` dilindungi oleh middleware `samsat.api` (`VerifySamsatApiKey`) dan rate limit `60` request/menit.

Konfigurasi key di `.env`:
```env
SAMSAT_API_KEY="isi-api-key-anda"
```

Kirim API key pada setiap request menggunakan salah satu cara berikut:
- **Header (disarankan):** `X-API-Key: <SAMSAT_API_KEY>`
- **Bearer Token:** `Authorization: Bearer <SAMSAT_API_KEY>`
- **Query / Body Parameter:** `api_key=<SAMSAT_API_KEY>`

Header tambahan yang disarankan:
```http
Accept: application/json
Content-Type: application/json
```

Jika API key tidak valid atau tidak dikirim, server mengembalikan status `401 Unauthorized`.

---

## Daftar Endpoint

### 0. Berita Kantor Induk (`berita`)

Mengambil data berita resmi dari kantor induk Bapenda Provinsi Riau (model `App\Models\Berita`).

#### a. Daftar Berita Kantor Induk (Support Pagination)
```http
GET /api/samsat/berita-induk?page=1&per_page=10&status=1
```

**Query Parameters:**
| Parameter | Wajib | Default | Keterangan |
|-----------|-------|---------|------------|
| `page` | Tidak | `1` | Halaman pagination |
| `per_page` | Tidak | `10` | Jumlah data per halaman (maksimal `100`) |
| `status` | Tidak | `1` | `1` (publish), `0` (draft), `all` (semua status) |
| `kategori_id` | Tidak | - | Filter berdasarkan `id_berita_kategori` |
| `search` | Tidak | - | Pencarian pada judul atau isi berita |

#### b. Detail Berita Kantor Induk
```http
GET /api/samsat/berita-induk/{id}
```
*(Mendukung `id_berita` berupa angka maupun slug `url` berita).*

---

### 1. Berita Samsat (`samsat_berita`)

#### a. Daftar Berita (Support Pagination)
```http
GET /api/samsat/berita?kantor_id=1&page=1&per_page=10&status=1
```

**Query Parameters:**
| Parameter | Wajib | Default | Keterangan |
|-----------|-------|---------|------------|
| `kantor_id` | Ya | - | ID kantor UPT |
| `page` | Tidak | `1` | Halaman pagination |
| `per_page` | Tidak | `10` | Jumlah data per halaman (maksimal `100`) |
| `status` | Tidak | `1` | `1` (publish), `0` (draft), `all` (semua status) |

#### b. Detail Berita
```http
GET /api/samsat/berita/{id}?kantor_id=1
```
*(Parameter `kantor_id` opsional untuk membatasi kepemilikan kantor).*

#### c. Tambah Berita
```http
POST /api/samsat/berita
```

**Body JSON:**
```json
{
    "judul": "Pelayanan Samsat Keliling",
    "berita": "<p>Jadwal pelayanan Samsat keliling minggu ini.</p>",
    "cover": "cover.jpg",
    "author": "Admin UPT",
    "kantor_id": 1,
    "created_id": 1,
    "status": 1
}
```
*(Field `link` bersifat opsional; jika kosong akan di-generate otomatis dari `judul`).*

#### d. Update Berita
```http
PUT /api/samsat/berita/{id}
```

**Body JSON:**
```json
{
    "kantor_id": 1,
    "judul": "Judul Berita Diperbarui",
    "berita": "<p>Konten berita terbaru.</p>",
    "status": 1
}
```
*(Sertakan `kantor_id` untuk memastikan hanya berita milik kantor tersebut yang dapat diubah).*

#### e. Hapus Berita
```http
DELETE /api/samsat/berita/{id}?kantor_id=1
```

---

### 2. Kategori FAQ (`samsat_faq_kategori`)

Mengambil seluruh kategori FAQ tanpa parameter.

```http
GET /api/samsat/faq-kategori
```

---

### 3. FAQ (`samsat_faq`)

Mengambil daftar FAQ beserta relasi `kategori`.

```http
GET /api/samsat/faq
GET /api/samsat/faq?id_kategori_faq=1
```

**Query Parameters:**
| Parameter | Wajib | Keterangan |
|-----------|-------|------------|
| `id_kategori_faq` | Tidak | Filter berdasarkan ID kategori FAQ |

---

### 4. Layanan & Komponen (`samsat_layanan` & `samsat_layanan_komponen`)

Mengambil daftar layanan beserta relasi `komponen`.

#### a. Daftar Layanan
```http
GET /api/samsat/layanan
GET /api/samsat/layanan?kantor_id=1
```

#### b. Detail Layanan
```http
GET /api/samsat/layanan/{id}?kantor_id=1
```

---

## Contoh Penggunaan di Project Laravel UPT

```php
use Illuminate\Support\Facades\Http;

$response = Http::withHeaders([
    'X-API-Key' => config('services.bapenda.samsat_key'),
    'Accept' => 'application/json',
])->get('https://domain-utama.test/api/samsat/berita', [
    'kantor_id' => 1,
    'page' => 1,
    'per_page' => 10,
]);

$result = $response->json();
```

---

## Daftar Model Terkait
- `App\Models\SamsatBerita` (`samsat_berita`)
- `App\Models\SamsatFaqKategori` (`samsat_faq_kategori`)
- `App\Models\SamsatFaq` (`samsat_faq`)
- `App\Models\SamsatLayanan` (`samsat_layanan`)
- `App\Models\SamsatLayananKomponen` (`samsat_layanan_komponen`)
