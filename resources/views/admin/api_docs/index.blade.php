@extends('layouts.admin')

@section('title', 'Dokumentasi API')
@section('page_title', 'Dokumentasi & Cara Pemakaian API')
@section('page_subtitle', 'Referensi lengkap endpoint API Bapenda Riau & Samsat UPT beserta contoh penggunaan')

@push('styles')
<style>
    .api-code-box {
        background: #0f172a;
        color: #e2e8f0;
        border-radius: 10px;
        padding: 1rem 1.25rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.82rem;
        line-height: 1.55;
        overflow-x: auto;
        position: relative;
        margin-bottom: 0;
    }
    .api-method-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.75rem;
        font-weight: 700;
        min-width: 64px;
        text-align: center;
    }
    .api-endpoint-url {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.88rem;
        word-break: break-all;
    }
</style>
@endpush

@section('content')
<!-- Informasi Autentikasi & Base URL -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
        <div>
            <h5 class="fw-bold mb-1 text-dark"><i class="bi bi-shield-lock text-success me-2"></i>Konfigurasi & Autentikasi API</h5>
            <p class="text-muted small mb-0">Seluruh endpoint di bawah prefix <code>/api/samsat/*</code> dilindungi middleware <code>samsat.api</code> (<code>VerifySamsatApiKey</code>) dan rate limit <strong>60 request/menit</strong>.</p>
        </div>
        @if ($samsatApiKeyConfigured)
            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-3 py-2">
                <i class="bi bi-check-circle-fill me-1"></i> SAMSAT_API_KEY Aktif
            </span>
        @else
            <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle px-3 py-2">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> SAMSAT_API_KEY Belum Diisi di .env
            </span>
        @endif
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-6">
            <label class="form-label small fw-semibold text-muted text-uppercase mb-1">Base URL Server</label>
            <div class="input-group">
                <input type="text" class="form-control font-monospace bg-light" id="doc-base-url" value="{{ $baseUrl }}" readonly>
                <button class="btn btn-outline-custom btn-copy" type="button" data-copy-target="#doc-base-url">
                    <i class="bi bi-clipboard"></i> Salin
                </button>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <label class="form-label small fw-semibold text-muted text-uppercase mb-1">SAMSAT_API_KEY (Header: X-API-Key)</label>
            <div class="input-group">
                <input type="password" class="form-control font-monospace bg-light" id="doc-api-key" value="{{ $samsatApiKey ?: '-' }}" readonly>
                <button class="btn btn-outline-custom" type="button" id="btn-toggle-key" title="Tampilkan / Sembunyikan">
                    <i class="bi bi-eye"></i>
                </button>
                <button class="btn btn-outline-custom btn-copy" type="button" data-copy-target="#doc-api-key">
                    <i class="bi bi-clipboard"></i> Salin
                </button>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <div class="p-3 rounded-3 bg-light border h-100">
                <div class="fw-semibold text-dark small mb-2">Cara Mengirim API Key (Pilih Salah Satu):</div>
                <ul class="small text-muted mb-0 ps-3">
                    <li><strong>Header (Disarankan):</strong> <code>X-API-Key: &lt;SAMSAT_API_KEY&gt;</code></li>
                    <li><strong>Bearer Token:</strong> <code>Authorization: Bearer &lt;SAMSAT_API_KEY&gt;</code></li>
                    <li><strong>Query / Body Parameter:</strong> <code>api_key=&lt;SAMSAT_API_KEY&gt;</code></li>
                </ul>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="p-3 rounded-3 bg-light border h-100">
                <div class="fw-semibold text-dark small mb-2">Header Tambahan & Error Autentikasi:</div>
                <ul class="small text-muted mb-0 ps-3">
                    <li>Sertakan <code>Accept: application/json</code> pada setiap request.</li>
                    <li>Endpoint saat ini bersifat read-only (GET).</li>
                    <li>Jika API key salah / kosong, server mengembalikan status <code>401 Unauthorized</code>.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- 1. Berita Kantor Induk -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1 text-dark">1. Berita Kantor Induk (Model <code>Berita</code>)</h5>
            <p class="text-muted small mb-0">Mengambil berita resmi dari website utama Bapenda Provinsi Riau (tabel <code>berita</code>).</p>
        </div>
        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle px-2.5 py-1">Wajib X-API-Key</span>
    </div>

    <!-- GET /api/samsat/berita-induk -->
    <div class="border rounded-3 p-3 mb-3">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="badge bg-success api-method-badge">GET</span>
            <span class="api-endpoint-url fw-semibold text-dark">{{ $baseUrl }}/api/samsat/berita-induk</span>
        </div>
        <p class="small text-muted mb-2">Menampilkan daftar berita kantor induk dengan pagination, relasi kategori, dan URL gambar (<code>gambar_url</code>).</p>

        <div class="table-responsive mb-3">
            <table class="table table-sm table-bordered mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Query Parameter</th>
                        <th>Wajib</th>
                        <th>Default</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><code>page</code></td><td>Tidak</td><td><code>1</code></td><td>Halaman pagination</td></tr>
                    <tr><td><code>per_page</code></td><td>Tidak</td><td><code>10</code></td><td>Jumlah data per halaman (1–100)</td></tr>
                    <tr><td><code>status</code></td><td>Tidak</td><td><code>1</code></td><td><code>1</code> (publish), <code>0</code> (draft), <code>all</code> (semua)</td></tr>
                    <tr><td><code>kategori_id</code></td><td>Tidak</td><td>-</td><td>Filter berdasarkan <code>id_berita_kategori</code></td></tr>
                    <tr><td><code>search</code></td><td>Tidak</td><td>-</td><td>Pencarian kata kunci pada judul atau isi berita</td></tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="small fw-semibold text-muted">Contoh Request (cURL):</span>
            <button type="button" class="btn btn-sm btn-outline-custom btn-copy-code">Salin</button>
        </div>
        <pre class="api-code-box">curl -X GET "{{ $baseUrl }}/api/samsat/berita-induk?page=1&per_page=10&status=1" \
  -H "X-API-Key: {{ $samsatApiKey ?: 'ISI_SAMSAT_API_KEY' }}" \
  -H "Accept: application/json"</pre>
    </div>

    <!-- GET /api/samsat/berita-induk/{id} -->
    <div class="border rounded-3 p-3">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="badge bg-success api-method-badge">GET</span>
            <span class="api-endpoint-url fw-semibold text-dark">{{ $baseUrl }}/api/samsat/berita-induk/{id}</span>
        </div>
        <p class="small text-muted mb-2">Menampilkan detail 1 berita kantor induk berdasarkan <code>id_berita</code> (angka) atau slug <code>url</code>. Opsional query <code>?status=all</code> untuk melihat draft.</p>
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="small fw-semibold text-muted">Contoh Request (cURL):</span>
            <button type="button" class="btn btn-sm btn-outline-custom btn-copy-code">Salin</button>
        </div>
        <pre class="api-code-box">curl -X GET "{{ $baseUrl }}/api/samsat/berita-induk/1" \
  -H "X-API-Key: {{ $samsatApiKey ?: 'ISI_SAMSAT_API_KEY' }}" \
  -H "Accept: application/json"</pre>
    </div>
</div>

<!-- 2. Berita Samsat UPT -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1 text-dark">2. Berita Samsat UPT (Model <code>SamsatBerita</code>)</h5>
            <p class="text-muted small mb-0">Mengakses data berita khusus masing-masing kantor UPT berdasarkan <code>kantor_id</code>.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle px-2.5 py-1">Wajib X-API-Key</span>
    </div>

    <div class="table-responsive mb-3">
        <table class="table table-bordered align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 90px;">Method</th>
                    <th>Endpoint</th>
                    <th>Parameter / Body</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge bg-success api-method-badge">GET</span></td>
                    <td><code>/api/samsat/berita</code></td>
                    <td><code>kantor_id</code> (wajib), <code>page</code>, <code>per_page</code>, <code>status</code> (<code>1</code>/<code>0</code>/<code>all</code>)</td>
                    <td>Daftar berita UPT dengan pagination</td>
                </tr>
                <tr>
                    <td><span class="badge bg-success api-method-badge">GET</span></td>
                    <td><code>/api/samsat/berita/{id}</code></td>
                    <td><code>kantor_id</code> (opsional)</td>
                    <td>Detail 1 berita UPT</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-1">
        <span class="small fw-semibold text-muted">Contoh Request Daftar Berita UPT:</span>
        <button type="button" class="btn btn-sm btn-outline-custom btn-copy-code">Salin</button>
    </div>
    <pre class="api-code-box">curl -X GET "{{ $baseUrl }}/api/samsat/berita?kantor_id=1&page=1&per_page=10&status=1" \
  -H "X-API-Key: {{ $samsatApiKey ?: 'ISI_SAMSAT_API_KEY' }}" \
  -H "Accept: application/json"</pre>
</div>

<!-- 3. FAQ & Layanan Samsat -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1 text-dark">3. FAQ & Standar Layanan Samsat</h5>
            <p class="text-muted small mb-0">Mengakses data kategori FAQ, daftar FAQ, serta daftar layanan beserta komponennya.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle px-2.5 py-1">Wajib X-API-Key</span>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 90px;">Method</th>
                    <th>Endpoint</th>
                    <th>Parameter</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge bg-success api-method-badge">GET</span></td>
                    <td><code>/api/samsat/faq-kategori</code></td>
                    <td>-</td>
                    <td>Seluruh kategori FAQ Samsat</td>
                </tr>
                <tr>
                    <td><span class="badge bg-success api-method-badge">GET</span></td>
                    <td><code>/api/samsat/faq</code></td>
                    <td><code>id_kategori_faq</code> (opsional)</td>
                    <td>Daftar FAQ beserta relasi <code>kategori</code></td>
                </tr>
                <tr>
                    <td><span class="badge bg-success api-method-badge">GET</span></td>
                    <td><code>/api/samsat/layanan</code></td>
                    <td><code>kantor_id</code> (opsional)</td>
                    <td>Daftar layanan beserta relasi <code>komponen</code></td>
                </tr>
                <tr>
                    <td><span class="badge bg-success api-method-badge">GET</span></td>
                    <td><code>/api/samsat/layanan/{id}</code></td>
                    <td><code>kantor_id</code> (opsional)</td>
                    <td>Detail 1 layanan beserta relasi <code>komponen</code></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- 3B. Profil Samsat -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1 text-dark">4. Profil Samsat (Konten Website)</h5>
            <p class="text-muted small mb-0">Mengambil profil kantor SAMSAT (sambutan, kontak, jam layanan, hero website, media sosial) berdasarkan <code>kantor_id</code>.</p>
        </div>
        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle px-2.5 py-1">Wajib X-API-Key</span>
    </div>

    <div class="border rounded-3 p-3 mb-3">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <span class="badge bg-success api-method-badge">GET</span>
            <span class="api-endpoint-url fw-semibold text-dark">{{ $baseUrl }}/api/samsat/profil</span>
        </div>
        <p class="small text-muted mb-2">Mengembalikan profil SAMSAT untuk 1 kantor. Field gambar URL: <code>foto_pimpinan_url</code> dan <code>hero_website_url</code>. Field <code>jam_layanan</code> berisi HTML dasar yang sudah disanitasi.</p>

        <div class="table-responsive mb-3">
            <table class="table table-sm table-bordered align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Parameter</th>
                        <th>Tipe</th>
                        <th>Wajib</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>kantor_id</code></td>
                        <td>integer</td>
                        <td><span class="badge bg-danger-subtle text-danger-emphasis">Ya</span></td>
                        <td>ID kantor SAMSAT / UPT.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="small fw-semibold text-muted">Contoh Request:</span>
            <button type="button" class="btn btn-sm btn-outline-custom btn-copy-code">Salin</button>
        </div>
        <pre class="api-code-box">curl -X GET "{{ $baseUrl }}/api/samsat/profil?kantor_id=1" \
  -H "X-API-Key: {{ $samsatApiKey ?: 'ISI_SAMSAT_API_KEY' }}" \
  -H "Accept: application/json"</pre>
    </div>
</div>

<!-- 5. Contoh Implementasi di Project Laravel UPT -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1 text-dark">5. Contoh Pemakaian di Project Laravel UPT</h5>
            <p class="text-muted small mb-0">Mengambil berita kantor induk dan berita UPT menggunakan Laravel <code>Http</code> client.</p>
        </div>
        <button type="button" class="btn btn-sm btn-outline-custom btn-copy-code">Salin</button>
    </div>

    <pre class="api-code-box">use Illuminate\Support\Facades\Http;

// 1. Ambil Berita Kantor Induk
$beritaInduk = Http::withHeaders([
    'X-API-Key' => config('services.bapenda.samsat_key'),
    'Accept' => 'application/json',
])->get('{{ $baseUrl }}/api/samsat/berita-induk', [
    'page' => 1,
    'per_page' => 10,
    'status' => 1,
])->json();

// 2. Ambil Berita Khusus Kantor UPT
$beritaUpt = Http::withHeaders([
    'X-API-Key' => config('services.bapenda.samsat_key'),
    'Accept' => 'application/json',
])->get('{{ $baseUrl }}/api/samsat/berita', [
    'kantor_id' => 1,
    'page' => 1,
    'per_page' => 10,
])->json();</pre>
</div>

<!-- 5. API Publik Internal Website -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1 text-dark">5. API Publik Website (Tanpa <code>X-API-Key</code>)</h5>
            <p class="text-muted small mb-0">Endpoint JSON publik yang digunakan oleh halaman depan website Bapenda Riau.</p>
        </div>
        <span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle px-2.5 py-1">Publik (Throttled)</span>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 90px;">Method</th>
                    <th>Endpoint</th>
                    <th>Parameter</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge bg-success api-method-badge">GET</span></td>
                    <td><code>/api/survei/nilai</code></td>
                    <td><code>start_date</code>, <code>end_date</code>, <code>id_uptup</code> (opsional)</td>
                    <td>Nilai IKM (SKM) &amp; SAK beserta detail demografi (<code>jenis_kelamin</code>, <code>usia</code>, <code>pendidikan</code>, <code>pekerjaan</code>)</td>
                </tr>
                <tr>
                    <td><span class="badge bg-success api-method-badge">GET</span></td>
                    <td><code>/api/informasi-pajak-kendaraan</code></td>
                    <td><code>nopol</code>, <code>no_rangka</code></td>
                    <td>Proxy pengecekan informasi pajak kendaraan</td>
                </tr>
                <tr>
                    <td><span class="badge bg-success api-method-badge">GET</span></td>
                    <td><code>/api/realisasi-mata-pajak</code></td>
                    <td><code>tahun</code> (opsional)</td>
                    <td>Data realisasi 6 mata pajak daerah</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#btn-toggle-key').on('click', function () {
        const input = $('#doc-api-key');
        const icon = $(this).find('i');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });

    function copyText(text, btn) {
        navigator.clipboard.writeText(text).then(function () {
            const original = btn.html();
            btn.html('<i class="bi bi-check2"></i> Tersalin');
            setTimeout(() => btn.html(original), 1500);
        });
    }

    $('.btn-copy').on('click', function () {
        const target = $($(this).data('copy-target'));
        copyText(target.val(), $(this));
    });

    $('.btn-copy-code').on('click', function () {
        const codeBox = $(this).closest('div').next('pre.api-code-box');
        if (codeBox.length) {
            copyText(codeBox.text(), $(this));
        }
    });
});
</script>
@endpush
