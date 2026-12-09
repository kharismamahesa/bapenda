@extends('layouts.admin')

@section('title', 'Berita Samsat')
@section('page_title', 'Kelola Berita Samsat')
@section('page_subtitle')
    @if ($isUptup)
        Publikasi berita khusus kantor {{ $officeName ?: 'UPT ID ' . auth()->user()->id_uptup }}
    @else
        Pantau dan moderasi berita dari seluruh kantor UPT Samsat (akses lihat & hapus)
    @endif
@endsection

@if ($isUptup && $hasValidOffice)
    @section('page_actions')
        <button type="button" id="btn-tambah" class="btn btn-green">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Berita Samsat</span>
        </button>
    @endsection
@endif

@section('content')
@if ($isUptup && ! $hasValidOffice)
    <div class="alert alert-warning border-0 shadow-sm mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        Akun Anda belum terhubung dengan kantor UPT (`id_uptup`). Hubungi Superadmin untuk mengatur kantor sebelum mengelola berita.
    </div>
@endif

<div class="card card-custom p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="fw-bold mb-0 text-dark">Filter Berita Samsat</h6>
        <button type="button" id="btn-reset-filter" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
        </button>
    </div>
    <div class="row g-3">
        @if ($isSuperAdmin)
            <div class="col-12 col-md-6">
                <label class="form-label small fw-semibold text-muted text-uppercase mb-1" for="filter-kantor">Kantor Pelayanan</label>
                <select id="filter-kantor" class="form-select">
                    <option value="all">Semua Kantor Pelayanan</option>
                    @foreach ($kantorList as $kantor)
                        <option value="{{ $kantor->KodeWilayah }}">{{ $kantor->label }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="col-12 {{ $isSuperAdmin ? 'col-md-6' : 'col-md-12' }}">
            <label class="form-label small fw-semibold text-muted text-uppercase mb-1" for="filter-status">Status Publikasi</label>
            <select id="filter-status" class="form-select">
                <option value="all">Semua Status</option>
                <option value="1">Published</option>
                <option value="0">Draft</option>
            </select>
        </div>
    </div>
</div>

<div class="table-custom mb-4">
    <div class="p-3 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h6 class="fw-bold mb-0 text-dark">Daftar Berita Samsat</h6>
            <small class="text-muted">
                @if ($isUptup)
                    Menampilkan berita untuk kantor: <strong>{{ $officeName ?: 'UPT ID ' . auth()->user()->id_uptup }}</strong>
                @else
                    Mode Superadmin: dapat melihat detail dan menghapus berita dari seluruh kantor UPT.
                @endif
            </small>
        </div>
        <button type="button" id="btn-reload" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-arrow-clockwise"></i> Segarkan Tabel
        </button>
    </div>

    <div class="table-responsive p-3">
        <table id="table-samsat-berita" class="table table-hover align-middle mb-0 w-100">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th>Berita</th>
                    <th>Kantor Pelayanan</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</div>

@if ($isUptup)
    <!-- Modal Tambah / Edit Berita Samsat -->
    <div class="modal fade" id="modal-samsat-berita" tabindex="-1" aria-labelledby="modalSamsatBeritaTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalSamsatBeritaTitle">Tambah Berita Samsat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="form-samsat-berita" enctype="multipart/form-data" novalidate>
                    <input type="hidden" id="berita-id" name="id">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted" for="judul">
                                Judul Berita <span class="text-danger">*</span> <small class="fw-normal">(Maks. 100 karakter)</small>
                            </label>
                            <input type="text" id="judul" name="judul" maxlength="100" class="form-control" placeholder="Masukkan judul berita lengkap" required>
                            <div class="invalid-feedback d-block" id="err-judul"></div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold small text-muted" for="author">
                                    Penulis <span class="text-danger">*</span> <small class="fw-normal">(Maks. 20 karakter)</small>
                                </label>
                                <input type="text" id="author" name="author" maxlength="20" class="form-control" value="{{ $defaultAuthor }}" placeholder="Nama penulis" required>
                                <div class="invalid-feedback d-block" id="err-author"></div>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold small text-muted" for="status">
                                    Status Publikasi <span class="text-danger">*</span>
                                </label>
                                <select id="status" name="status" class="form-select">
                                    <option value="1">Publish (Tampilkan)</option>
                                    <option value="0">Draft (Simpan Sementara)</option>
                                </select>
                                <div class="invalid-feedback d-block" id="err-status"></div>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label fw-semibold small text-muted" for="created_date">
                                    Tanggal Berita
                                </label>
                                <input type="datetime-local" id="created_date" name="created_date" class="form-control">
                                <div class="invalid-feedback d-block" id="err-created_date"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted" for="cover">
                                Gambar Sampul <small class="text-muted fw-normal">(Maks. 2MB, JPG/PNG/WebP)</small>
                            </label>
                            <input type="file" id="cover" name="cover" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp">
                            <div class="invalid-feedback d-block" id="err-cover"></div>

                            <div id="preview-container" class="d-none mt-2 d-flex align-items-center gap-3 p-2 bg-light rounded-3 border">
                                <img id="image-preview" src="" alt="Preview" class="rounded-2 border" style="width: 60px; height: 60px; object-fit: cover;">
                                <div class="small text-muted">
                                    <span class="fw-semibold text-dark d-block">Preview Gambar</span>
                                    <span id="preview-info">Gambar saat ini / dipilih</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label class="form-label fw-semibold small text-muted mb-0" for="berita">
                                    Isi Berita Lengkap <span class="text-danger">*</span>
                                </label>
                                <small class="text-muted" style="font-size: 0.75rem;">Format teks, heading, daftar, dan tautan.</small>
                            </div>
                            <textarea id="berita" name="berita"></textarea>
                            <div class="invalid-feedback d-block" id="err-berita"></div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btn-submit" class="btn btn-green">
                            <span id="btn-submit-text">Simpan Berita</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

<!-- Modal View Detail Berita Samsat -->
<div class="modal fade" id="modal-view" tabindex="-1" aria-labelledby="modalViewTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalViewTitle">Rincian Berita Samsat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <img id="view-cover" src="" alt="Gambar Berita" class="w-100 rounded-3 mb-3 border" style="max-height: 320px; object-fit: cover;" loading="lazy" decoding="async"
                    onerror="this.onerror=null;this.src='{{ asset('images/no-image.svg') }}';">
                <div class="mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span id="view-kantor" class="badge bg-info-subtle text-info-emphasis border border-info-subtle"></span>
                        <span id="view-status" class="badge"></span>
                        <span id="view-tanggal" class="text-muted small ms-auto"></span>
                    </div>
                    <h4 id="view-judul" class="fw-bold text-dark mb-1"></h4>
                    <small class="text-muted">Penulis: <strong id="view-author" class="text-dark"></strong> &bull; Slug: <span id="view-link"></span></small>
                </div>
                <div id="view-berita" class="text-dark small leading-relaxed p-3 bg-light rounded-3 border" style="max-height: 280px; overflow-y: auto;">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-green w-100" data-bs-dismiss="modal">Tutup Rincian</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    const isUptup = @json($isUptup);
    const defaultAuthor = @json($defaultAuthor);
    const viewModal = new bootstrap.Modal(document.getElementById('modal-view'));
    const beritaModalEl = document.getElementById('modal-samsat-berita');
    const beritaModal = beritaModalEl ? new bootstrap.Modal(beritaModalEl) : null;

    if (isUptup && $('#berita').length) {
        $('#berita').summernote({
            placeholder: 'Tuliskan isi berita di sini...',
            height: 200,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link']],
                ['view', ['undo', 'redo', 'codeview']]
            ],
            callbacks: {
                onInit: function(layoutInfo) {
                    if (typeof window.handleSummernotePaste === 'function') {
                        layoutInfo.editable.on('paste', window.handleSummernotePaste);
                    }
                },
                onChange: function() {
                    if ($('#berita').summernote('isEmpty') === false) {
                        $('.note-editor').removeClass('is-invalid');
                        $('#err-berita').text('');
                    }
                }
            }
        });
    }

    const table = $('#table-samsat-berita').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: {
            url: "{{ route('admin.samsat-berita.data') }}",
            type: "GET",
            data: function (d) {
                if ($('#filter-kantor').length) {
                    d.kantor_filter = $('#filter-kantor').val();
                }
                d.status_filter = $('#filter-status').val();
            },
            error: function (xhr) {
                console.error("DataTables Error:", xhr.responseText);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Memuat Data',
                    text: 'Terjadi kesalahan saat memuat data berita Samsat.',
                    confirmButtonColor: '#16a34a'
                });
            }
        },
        order: [[4, 'desc']],
        columns: [
            { data: 'no', name: 'no', orderable: false, searchable: false, className: 'text-center' },
            { data: 'judul', name: 'samsat_berita.judul' },
            { data: 'kantor', name: 'wilayah_samsat.NamaUPTUP' },
            { data: 'author', name: 'samsat_berita.author' },
            { data: 'tanggal', name: 'samsat_berita.created_date' },
            { data: 'status', name: 'samsat_berita.status', className: 'text-center' },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
        ],
        language: {
            search: "Cari Berita:",
            searchPlaceholder: "Ketik judul / penulis...",
            lengthMenu: "Tampilkan _MENU_ data",
            zeroRecords: "Tidak ada data berita yang cocok",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ berita",
            infoEmpty: "Menampilkan 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            paginate: {
                previous: "‹",
                next: "›"
            }
        }
    });

    $('#filter-kantor, #filter-status').on('change', function () {
        table.ajax.reload();
    });

    $('#btn-reset-filter').on('click', function () {
        if ($('#filter-kantor').length) {
            $('#filter-kantor').val('all');
        }
        $('#filter-status').val('all');
        table.ajax.reload();
    });

    $('#btn-reload').on('click', function () {
        table.ajax.reload(null, false);
    });

    function nowLocalValue() {
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        return now.toISOString().slice(0, 16);
    }

    function resetForm() {
        if (! $('#form-samsat-berita').length) return;
        $('#form-samsat-berita')[0].reset();
        $('#berita-id').val('');
        $('#author').val(defaultAuthor);
        $('#created_date').val(nowLocalValue());
        $('#berita').summernote('reset');
        $('.invalid-feedback').text('');
        $('#form-samsat-berita input, #form-samsat-berita select, .note-editor').removeClass('is-invalid');
        $('#preview-container').addClass('d-none');
        $('#image-preview').attr('src', '');
        $('#btn-submit').prop('disabled', false);
        $('#btn-submit-text').text('Simpan Berita');
    }

    if (isUptup && beritaModal) {
        $('#cover').on('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#image-preview').attr('src', e.target.result);
                    $('#preview-info').text(file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)');
                    $('#preview-container').removeClass('d-none');
                };
                reader.readAsDataURL(file);
            }
        });

        $('#btn-tambah').on('click', function () {
            resetForm();
            $('#modalSamsatBeritaTitle').text('Tambah Berita Samsat');
            $('#btn-submit-text').text('Simpan Berita');
            beritaModal.show();
        });

        $('#form-samsat-berita').on('submit', function (e) {
            e.preventDefault();

            $('.invalid-feedback').text('');
            $('#form-samsat-berita input, #form-samsat-berita select, .note-editor').removeClass('is-invalid');

            const id = $('#berita-id').val();
            const isEdit = id !== '';
            const url = isEdit ? "{{ url('admin/samsat-berita') }}/" + id : "{{ route('admin.samsat-berita.store') }}";

            const formData = new FormData(this);
            formData.set('berita', $('#berita').summernote('code'));

            if (isEdit) {
                formData.append('_method', 'PUT');
            }

            $('#btn-submit').prop('disabled', true);
            $('#btn-submit-text').text('Menyimpan...');

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    beritaModal.hide();
                    if (isEdit) {
                        table.ajax.reload(null, false);
                    } else {
                        table.page(0).draw(false);
                    }
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: res.message || 'Berita Samsat berhasil disimpan.',
                        timer: 2000,
                        showConfirmButton: false,
                        confirmButtonColor: '#16a34a'
                    });
                },
                error: function (xhr) {
                    $('#btn-submit').prop('disabled', false);
                    $('#btn-submit-text').text(isEdit ? 'Perbarui Berita' : 'Simpan Berita');

                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function (field, msgs) {
                                if (field === 'berita') {
                                    $('.note-editor').addClass('is-invalid');
                                    $('#err-berita').text(msgs[0]);
                                } else {
                                    $('#' + field).addClass('is-invalid');
                                    $('#err-' + field).text(msgs[0]);
                                }
                            });
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Terjadi Kesalahan',
                            text: xhr.responseJSON?.message || 'Gagal menyimpan berita Samsat.',
                            confirmButtonColor: '#16a34a'
                        });
                    }
                }
            });
        });

        $(document).on('click', '.btn-edit', function () {
            const id = $(this).data('id');
            resetForm();

            $('#modalSamsatBeritaTitle').text('Edit Berita Samsat');
            $('#btn-submit-text').text('Perbarui Berita');

            $.ajax({
                url: "{{ url('admin/samsat-berita') }}/" + id,
                type: 'GET',
                success: function (res) {
                    if (res.status === 'success') {
                        const data = res.data;
                        $('#berita-id').val(data.id);
                        $('#judul').val(data.judul);
                        $('#author').val(data.author);
                        $('#status').val(data.status);
                        $('#created_date').val(data.created_date_raw);
                        $('#berita').summernote('code', data.berita || '');

                        if (data.cover_url) {
                            $('#image-preview').attr('src', data.cover_url);
                            $('#preview-info').text('Gambar saat ini (pilih file baru jika ingin mengganti)');
                            $('#preview-container').removeClass('d-none');
                        }

                        beritaModal.show();
                    }
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Mengambil Data',
                        text: xhr.responseJSON?.message || 'Data berita tidak ditemukan.',
                        confirmButtonColor: '#16a34a'
                    });
                }
            });
        });
    }

    $(document).on('click', '.btn-view', function () {
        const id = $(this).data('id');

        $.ajax({
            url: "{{ url('admin/samsat-berita') }}/" + id,
            type: 'GET',
            success: function (res) {
                if (res.status === 'success') {
                    const data = res.data;
                    $('#view-judul').text(data.judul);
                    $('#view-kantor').text(data.nama_uptup);
                    $('#view-author').text(data.author || '-');
                    $('#view-link').text('/' + (data.link || ''));
                    $('#view-tanggal').text(data.created_date);
                    $('#view-cover').attr('src', data.cover_url);
                    $('#view-berita').html(data.berita);

                    if (data.status === '1') {
                        $('#view-status').text('Published').attr('class', 'badge bg-success-subtle text-success border border-success-subtle');
                    } else {
                        $('#view-status').text('Draft').attr('class', 'badge bg-secondary-subtle text-secondary border border-secondary-subtle');
                    }

                    viewModal.show();
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: xhr.responseJSON?.message || 'Tidak dapat menampilkan rincian berita.',
                    confirmButtonColor: '#16a34a'
                });
            }
        });
    });

    $(document).on('click', '.btn-delete', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Hapus Berita Samsat?',
            text: "Data dan berkas gambar berita akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('admin/samsat-berita') }}/" + id,
                    type: 'POST',
                    data: { _method: 'DELETE' },
                    success: function (res) {
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: res.message || 'Berita Samsat berhasil dihapus.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Menghapus',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan sistem.',
                            confirmButtonColor: '#16a34a'
                        });
                    }
                });
            }
        });
    });
});
</script>
@endpush
