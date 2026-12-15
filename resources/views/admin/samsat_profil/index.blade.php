@extends('layouts.admin')

@section('title', 'Profil SAMSAT')
@section('page_title', 'Profil SAMSAT')
@section('page_subtitle', 'Kelola profil kantor SAMSAT yang tampil di website')

@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="alert alert-info border-0 shadow-sm mb-0">
            <i class="bi bi-info-circle me-1"></i>
            Profil ini untuk kantor: <strong>{{ $kantorLabel }}</strong> (ID: {{ $kantorId }})
        </div>
    </div>

    <div class="col-12">
        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="fw-semibold mb-1">Periksa inputan Anda:</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.samsat-profil.update') }}" method="POST" enctype="multipart/form-data" class="table-custom p-4">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <div class="col-12">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-0">Sambutan Pimpinan</h6>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small text-muted" for="nama_pimpinan">Nama Pimpinan</label>
                    <input type="text" class="form-control" id="nama_pimpinan" name="nama_pimpinan" value="{{ old('nama_pimpinan', $profil->nama_pimpinan) }}" placeholder="Nama Kepala UPT/UP">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small text-muted" for="jabatan_pimpinan">Jabatan</label>
                    <input type="text" class="form-control" id="jabatan_pimpinan" name="jabatan_pimpinan" value="{{ old('jabatan_pimpinan', $profil->jabatan_pimpinan) }}" placeholder="Contoh: Kepala UPT Bapenda">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small text-muted" for="foto_pimpinan">Foto Pimpinan</label>
                    <input type="file" class="form-control" id="foto_pimpinan" name="foto_pimpinan" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">JPG/PNG/WEBP, maks 2MB.</small>
                    @if ($profil->foto_pimpinan)
                        <div class="mt-2 d-flex align-items-center gap-3">
                            <img src="{{ $profil->foto_pimpinan_url }}" alt="Foto pimpinan" class="rounded border" style="width:72px;height:72px;object-fit:cover;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="hapus_foto_pimpinan" name="hapus_foto_pimpinan">
                                <label class="form-check-label small" for="hapus_foto_pimpinan">Hapus foto</label>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small text-muted" for="sambutan">Sambutan</label>
                    <textarea class="form-control" id="sambutan" name="sambutan" rows="6" placeholder="Tulis sambutan kepala UPT/UP...">{{ old('sambutan', $profil->sambutan) }}</textarea>
                </div>

                <div class="col-12">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-0">Hero Website</h6>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-muted" for="hero_website">Gambar Hero Website</label>
                    <input type="file" class="form-control" id="hero_website" name="hero_website" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">JPG/PNG/WEBP, maks 4MB. Digunakan sebagai gambar hero di website SAMSAT.</small>
                    @if ($profil->hero_website)
                        <div class="mt-2">
                            <img src="{{ $profil->hero_website_url }}" alt="Hero website" class="rounded border" style="width:100%;max-width:320px;height:140px;object-fit:cover;">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="hapus_hero_website" name="hapus_hero_website">
                                <label class="form-check-label small" for="hapus_hero_website">Hapus gambar hero</label>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-12">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-0">Kontak & Alamat</h6>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small text-muted" for="telepon">Telepon</label>
                    <input type="text" class="form-control" id="telepon" name="telepon" value="{{ old('telepon', $profil->telepon) }}" placeholder="(0761) xxxxxx">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small text-muted" for="whatsapp">WhatsApp</label>
                    <input type="text" class="form-control" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $profil->whatsapp) }}" placeholder="08xxxxxxxxxx">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small text-muted" for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $profil->email) }}" placeholder="samsat@example.com">
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold small text-muted" for="alamat">Alamat Lengkap</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap kantor...">{{ old('alamat', $profil->alamat) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold small text-muted" for="jam_layanan">Jam Layanan</label>
                    <textarea class="form-control" id="jam_layanan" name="jam_layanan" rows="4" placeholder="Contoh: Senin - Jumat 08.00 - 15.00">{{ old('jam_layanan', $profil->jam_layanan) }}</textarea>
                    <div class="form-text">Editor dibatasi hanya untuk teks, daftar, dan format dasar: <code>&lt;b&gt;</code>, <code>&lt;i&gt;</code>, <code>&lt;u&gt;</code>, <code>&lt;ul&gt;</code>, <code>&lt;ol&gt;</code>, <code>&lt;li&gt;</code>, <code>&lt;br&gt;</code>.</div>
                </div>

                <div class="col-12">
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-0">Lokasi & Media Sosial</h6>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small text-muted" for="latitude">Latitude (opsional)</label>
                    <input type="text" class="form-control" id="latitude" name="latitude" value="{{ old('latitude', $profil->latitude) }}" placeholder="0.507067">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small text-muted" for="longitude">Longitude (opsional)</label>
                    <input type="text" class="form-control" id="longitude" name="longitude" value="{{ old('longitude', $profil->longitude) }}" placeholder="101.447779">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-muted" for="maps_url">Link Google Maps</label>
                    <input type="url" class="form-control" id="maps_url" name="maps_url" value="{{ old('maps_url', $profil->maps_url) }}" placeholder="https://maps.google.com/...">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-muted" for="facebook_url">Facebook</label>
                    <input type="url" class="form-control" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $profil->facebook_url) }}" placeholder="https://facebook.com/...">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-muted" for="instagram_url">Instagram</label>
                    <input type="url" class="form-control" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $profil->instagram_url) }}" placeholder="https://instagram.com/...">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-muted" for="tiktok_url">TikTok</label>
                    <input type="url" class="form-control" id="tiktok_url" name="tiktok_url" value="{{ old('tiktok_url', $profil->tiktok_url) }}" placeholder="https://tiktok.com/@...">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-muted" for="youtube_url">YouTube</label>
                    <input type="url" class="form-control" id="youtube_url" name="youtube_url" value="{{ old('youtube_url', $profil->youtube_url) }}" placeholder="https://youtube.com/...">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-green">
                    <i class="bi bi-save"></i> Simpan Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#jam_layanan').summernote({
            placeholder: 'Tulis jam pelayanan, misalnya: Senin - Jumat 08.00 - 15.00',
            height: 160,
            styleTags: ['p'],
            toolbar: [
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol']]
            ],
            callbacks: {
                onInit: function (layoutInfo) {
                    if (typeof window.handleSummernotePaste === 'function') {
                        layoutInfo.editable.on('paste', window.handleSummernotePaste);
                    }
                }
            }
        });
    });
</script>
@endpush
