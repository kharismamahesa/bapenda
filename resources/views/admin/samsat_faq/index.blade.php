@extends('layouts.admin')

@section('title', 'FAQ Samsat')
@section('page_title', 'Kelola FAQ Samsat')
@section('page_subtitle', 'Pertanyaan dan jawaban seputar layanan pajak kendaraan bermotor Samsat')

@section('page_actions')
<button type="button" id="btn-tambah" class="btn btn-green">
    <i class="bi bi-plus-lg"></i>
    <span>Tambah FAQ Baru</span>
</button>
@endsection

@section('content')
<div class="card card-custom p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="fw-bold mb-0 text-dark">Filter FAQ</h6>
        <button type="button" id="btn-reset-filter" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
        </button>
    </div>
    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold text-muted text-uppercase mb-1" for="filter-kategori">Kategori FAQ</label>
            <select id="filter-kategori" class="form-select">
                <option value="all">Semua Kategori</option>
                @foreach ($kategoriList as $kat)
                    <option value="{{ $kat->id }}">{{ $kat->kategori }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="table-custom mb-4">
    <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0 text-dark">Daftar FAQ Samsat</h6>
        <button type="button" id="btn-reload" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-arrow-clockwise"></i> Segarkan Tabel
        </button>
    </div>

    <div class="table-responsive p-3">
        <table id="table-samsat-faq" class="table table-hover align-middle mb-0 w-100">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th>Pertanyaan / Judul</th>
                    <th>Kategori</th>
                    <th>Dibuat</th>
                    <th class="text-center" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit FAQ -->
<div class="modal fade" id="modal-faq" tabindex="-1" aria-labelledby="modalFaqTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalFaqTitle">Tambah FAQ Samsat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="form-faq" novalidate>
                <input type="hidden" id="faq-id" name="id">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="id_kategori_faq">
                            Kategori FAQ <span class="text-danger">*</span>
                        </label>
                        <select id="id_kategori_faq" name="id_kategori_faq" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoriList as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->kategori }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback d-block" id="err-id_kategori_faq"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="judul">
                            Pertanyaan / Judul FAQ <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="judul" name="judul" class="form-control" placeholder="Contoh: Apakah syarat untuk mutasi keluar daerah?" required>
                        <div class="invalid-feedback d-block" id="err-judul"></div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label fw-semibold small text-muted mb-0" for="informasi">
                                Jawaban / Informasi <span class="text-danger">*</span>
                            </label>
                            <small class="text-muted" style="font-size: 0.75rem;">Format teks, daftar bernomor, dan tautan.</small>
                        </div>
                        <textarea id="informasi" name="informasi"></textarea>
                        <div class="invalid-feedback d-block" id="err-informasi"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-submit" class="btn btn-green">
                        <span id="btn-submit-text">Simpan FAQ</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal View Detail FAQ -->
<div class="modal fade" id="modal-view" tabindex="-1" aria-labelledby="modalViewTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalViewTitle">Rincian FAQ Samsat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span id="view-kategori" class="badge bg-success-subtle text-success border border-success-subtle"></span>
                        <span id="view-tanggal" class="text-muted small ms-auto"></span>
                    </div>
                    <h5 id="view-judul" class="fw-bold text-dark mb-0"></h5>
                </div>
                <div id="view-informasi" class="text-dark small leading-relaxed p-3 bg-light rounded-3 border" style="max-height: 360px; overflow-y: auto;"></div>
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

    const faqModal = new bootstrap.Modal(document.getElementById('modal-faq'));
    const viewModal = new bootstrap.Modal(document.getElementById('modal-view'));

    $('#informasi').summernote({
        placeholder: 'Tuliskan jawaban / informasi lengkap...',
        height: 200,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link']],
            ['view', ['undo', 'redo', 'codeview']]
        ],
        callbacks: {
            onInit: function (layoutInfo) {
                if (typeof window.handleSummernotePaste === 'function') {
                    layoutInfo.editable.on('paste', window.handleSummernotePaste);
                }
            },
            onChange: function () {
                if ($('#informasi').summernote('isEmpty') === false) {
                    $('.note-editor').removeClass('is-invalid');
                    $('#err-informasi').text('');
                }
            }
        }
    });

    const table = $('#table-samsat-faq').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: {
            url: "{{ route('admin.samsat-faq.data') }}",
            type: "GET",
            data: function (d) {
                d.kategori_filter = $('#filter-kategori').val();
            }
        },
        order: [[0, 'desc']],
        columns: [
            { data: 'no', name: 'no', orderable: false, searchable: false, className: 'text-center' },
            { data: 'judul', name: 'judul' },
            { data: 'kategori', name: 'id_kategori_faq' },
            { data: 'created_datetime', name: 'created_datetime' },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
        ],
        language: {
            search: "Cari FAQ:",
            searchPlaceholder: "Ketik pertanyaan / isi...",
            lengthMenu: "Tampilkan _MENU_ data",
            zeroRecords: "Tidak ada data FAQ yang cocok",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ FAQ",
            infoEmpty: "Menampilkan 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            paginate: { previous: "‹", next: "›" }
        }
    });

    $('#filter-kategori').on('change', function () {
        table.ajax.reload();
    });

    $('#btn-reset-filter').on('click', function () {
        $('#filter-kategori').val('all');
        table.ajax.reload();
    });

    $('#btn-reload').on('click', function () {
        table.ajax.reload(null, false);
    });

    function resetForm() {
        $('#form-faq')[0].reset();
        $('#faq-id').val('');
        $('#informasi').summernote('reset');
        $('.invalid-feedback').text('');
        $('#form-faq input, #form-faq select, .note-editor').removeClass('is-invalid');
        $('#btn-submit').prop('disabled', false);
        $('#btn-submit-text').text('Simpan FAQ');
    }

    $('#btn-tambah').on('click', function () {
        resetForm();
        $('#modalFaqTitle').text('Tambah FAQ Samsat');
        $('#btn-submit-text').text('Simpan FAQ');
        faqModal.show();
    });

    $('#form-faq').on('submit', function (e) {
        e.preventDefault();
        $('.invalid-feedback').text('');
        $('#form-faq input, #form-faq select, .note-editor').removeClass('is-invalid');

        const id = $('#faq-id').val();
        const isEdit = id !== '';
        const url = isEdit ? "{{ url('admin/samsat-faq') }}/" + id : "{{ route('admin.samsat-faq.store') }}";

        const formData = new FormData(this);
        formData.set('informasi', $('#informasi').summernote('code'));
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
                faqModal.hide();
                table.ajax.reload(null, false);
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: res.message || 'FAQ berhasil disimpan.',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function (xhr) {
                $('#btn-submit').prop('disabled', false);
                $('#btn-submit-text').text(isEdit ? 'Perbarui FAQ' : 'Simpan FAQ');

                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    $.each(xhr.responseJSON.errors, function (field, msgs) {
                        if (field === 'informasi') {
                            $('.note-editor').addClass('is-invalid');
                            $('#err-informasi').text(msgs[0]);
                        } else {
                            $('#' + field).addClass('is-invalid');
                            $('#err-' + field).text(msgs[0]);
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: xhr.responseJSON?.message || 'Gagal menyimpan FAQ.',
                        confirmButtonColor: '#16a34a'
                    });
                }
            }
        });
    });

    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        resetForm();
        $('#modalFaqTitle').text('Edit FAQ Samsat');
        $('#btn-submit-text').text('Perbarui FAQ');

        $.ajax({
            url: "{{ url('admin/samsat-faq') }}/" + id,
            type: 'GET',
            success: function (res) {
                if (res.status === 'success') {
                    $('#faq-id').val(res.data.id_faq);
                    $('#id_kategori_faq').val(res.data.id_kategori_faq);
                    $('#judul').val(res.data.judul);
                    $('#informasi').summernote('code', res.data.informasi || '');
                    faqModal.show();
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Mengambil Data',
                    text: xhr.responseJSON?.message || 'Data FAQ tidak ditemukan.',
                    confirmButtonColor: '#16a34a'
                });
            }
        });
    });

    $(document).on('click', '.btn-view', function () {
        const id = $(this).data('id');

        $.ajax({
            url: "{{ url('admin/samsat-faq') }}/" + id,
            type: 'GET',
            success: function (res) {
                if (res.status === 'success') {
                    $('#view-kategori').text(res.data.kategori_nama);
                    $('#view-tanggal').text(res.data.created_datetime);
                    $('#view-judul').text(res.data.judul);
                    $('#view-informasi').html(res.data.informasi);
                    viewModal.show();
                }
            }
        });
    });

    $(document).on('click', '.btn-delete', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Hapus FAQ Ini?',
            text: "Data FAQ akan dihapus permanen!",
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
                    url: "{{ url('admin/samsat-faq') }}/" + id,
                    type: 'POST',
                    data: { _method: 'DELETE' },
                    success: function (res) {
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: res.message || 'FAQ berhasil dihapus.',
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
