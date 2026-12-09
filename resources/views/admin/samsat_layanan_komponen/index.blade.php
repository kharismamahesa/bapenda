@extends('layouts.admin')

@section('title', 'Komponen Layanan Samsat')
@section('page_title', 'Kelola Komponen Layanan Samsat')
@section('page_subtitle', 'Persyaratan, prosedur, jangka waktu, tarif, dan uraian tiap layanan Samsat')

@section('page_actions')
<div class="d-flex gap-2">
    <a href="{{ route('admin.samsat-layanan.index') }}" class="btn btn-outline-custom">
        <i class="bi bi-arrow-left"></i>
        <span>Daftar Layanan</span>
    </a>
    <button type="button" id="btn-tambah" class="btn btn-green">
        <i class="bi bi-plus-lg"></i>
        <span>Tambah Komponen</span>
    </button>
</div>
@endsection

@section('content')
<div class="card card-custom p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="fw-bold mb-0 text-dark">Filter Komponen Layanan</h6>
        <button type="button" id="btn-reset-filter" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
        </button>
    </div>
    <div class="row g-3">
        <div class="col-12 col-md-8">
            <label class="form-label small fw-semibold text-muted text-uppercase mb-1" for="filter-layanan">Layanan Samsat</label>
            <select id="filter-layanan" class="form-select">
                <option value="all">Semua Layanan</option>
                @foreach ($layananList as $layanan)
                    <option value="{{ $layanan->id }}" @selected($selectedLayananId === (string) $layanan->id)>
                        {{ $layanan->jenis_layanan }} ({{ $layanan->kantor_id ? ($layanan->nama_uptup ?: 'UPT ID '.$layanan->kantor_id) : 'Umum' }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="table-custom mb-4">
    <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0 text-dark">Daftar Komponen Layanan</h6>
        <button type="button" id="btn-reload" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-arrow-clockwise"></i> Segarkan Tabel
        </button>
    </div>

    <div class="table-responsive p-3">
        <table id="table-samsat-komponen" class="table table-hover align-middle mb-0 w-100">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th>Komponen</th>
                    <th>Layanan & Kantor</th>
                    <th>Keterangan</th>
                    <th class="text-center" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit Komponen -->
<div class="modal fade" id="modal-komponen" tabindex="-1" aria-labelledby="modalKomponenTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalKomponenTitle">Tambah Komponen Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="form-komponen" novalidate>
                <input type="hidden" id="komponen-id" name="id">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="id_layanan">
                            Layanan Samsat <span class="text-danger">*</span>
                        </label>
                        <select id="id_layanan" name="id_layanan" class="form-select" required>
                            <option value="">-- Pilih Layanan --</option>
                            @foreach ($layananList as $layanan)
                                <option value="{{ $layanan->id }}">
                                    {{ $layanan->jenis_layanan }} ({{ $layanan->kantor_id ? ($layanan->nama_uptup ?: 'UPT ID '.$layanan->kantor_id) : 'Umum' }})
                                </option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback d-block" id="err-id_layanan"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="komponen">
                            Nama Komponen <span class="text-danger">*</span> <small class="fw-normal">(Maks. 500 karakter)</small>
                        </label>
                        <input type="text" id="komponen" name="komponen" maxlength="500" class="form-control" placeholder="Contoh: Persyaratan, Sistem Mekanisme dan Prosedur, Biaya/Tarif" required>
                        <div class="invalid-feedback d-block" id="err-komponen"></div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label fw-semibold small text-muted mb-0" for="uraian">
                                Uraian Komponen <span class="text-danger">*</span>
                            </label>
                            <small class="text-muted" style="font-size: 0.75rem;">Mendukung format daftar, tabel, dan tautan.</small>
                        </div>
                        <textarea id="uraian" name="uraian"></textarea>
                        <div class="invalid-feedback d-block" id="err-uraian"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="keterangan">
                            Keterangan
                        </label>
                        <textarea id="keterangan" name="keterangan" rows="2" class="form-control" placeholder="Catatan tambahan (opsional)"></textarea>
                        <div class="invalid-feedback d-block" id="err-keterangan"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-submit" class="btn btn-green">
                        <span id="btn-submit-text">Simpan Komponen</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal View Detail Komponen -->
<div class="modal fade" id="modal-view" tabindex="-1" aria-labelledby="modalViewTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalViewTitle">Rincian Komponen Layanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span id="view-layanan" class="badge bg-success-subtle text-success-emphasis border border-success-subtle"></span>
                        <span id="view-kantor" class="badge bg-info-subtle text-info-emphasis border border-info-subtle"></span>
                    </div>
                    <h5 id="view-komponen" class="fw-bold text-dark mb-1"></h5>
                    <small id="view-keterangan" class="text-muted"></small>
                </div>
                <div id="view-uraian" class="text-dark small leading-relaxed p-3 bg-light rounded-3 border" style="max-height: 360px; overflow-y: auto;"></div>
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

    const komponenModal = new bootstrap.Modal(document.getElementById('modal-komponen'));
    const viewModal = new bootstrap.Modal(document.getElementById('modal-view'));

    $('#uraian').summernote({
        placeholder: 'Tuliskan uraian komponen layanan...',
        height: 220,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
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
                if ($('#uraian').summernote('isEmpty') === false) {
                    $('.note-editor').removeClass('is-invalid');
                    $('#err-uraian').text('');
                }
            }
        }
    });

    const table = $('#table-samsat-komponen').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: {
            url: "{{ route('admin.samsat-layanan-komponen.data') }}",
            type: "GET",
            data: function (d) {
                d.layanan_filter = $('#filter-layanan').val();
            }
        },
        order: [[0, 'desc']],
        columns: [
            { data: 'no', name: 'no', orderable: false, searchable: false, className: 'text-center' },
            { data: 'komponen', name: 'samsat_layanan_komponen.komponen' },
            { data: 'layanan', name: 'samsat_layanan.jenis_layanan' },
            { data: 'keterangan', name: 'samsat_layanan_komponen.keterangan' },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
        ],
        language: {
            search: "Cari Komponen:",
            searchPlaceholder: "Ketik nama komponen / uraian...",
            lengthMenu: "Tampilkan _MENU_ data",
            zeroRecords: "Tidak ada data komponen yang cocok",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ komponen",
            infoEmpty: "Menampilkan 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            paginate: { previous: "‹", next: "›" }
        }
    });

    $('#filter-layanan').on('change', function () {
        table.ajax.reload();
    });

    $('#btn-reset-filter').on('click', function () {
        $('#filter-layanan').val('all');
        table.ajax.reload();
    });

    $('#btn-reload').on('click', function () {
        table.ajax.reload(null, false);
    });

    function resetForm() {
        $('#form-komponen')[0].reset();
        $('#komponen-id').val('');
        const activeFilter = $('#filter-layanan').val();
        if (activeFilter && activeFilter !== 'all') {
            $('#id_layanan').val(activeFilter);
        }
        $('#uraian').summernote('reset');
        $('.invalid-feedback').text('');
        $('#form-komponen input, #form-komponen select, #form-komponen textarea, .note-editor').removeClass('is-invalid');
        $('#btn-submit').prop('disabled', false);
        $('#btn-submit-text').text('Simpan Komponen');
    }

    $('#btn-tambah').on('click', function () {
        resetForm();
        $('#modalKomponenTitle').text('Tambah Komponen Layanan');
        $('#btn-submit-text').text('Simpan Komponen');
        komponenModal.show();
    });

    $('#form-komponen').on('submit', function (e) {
        e.preventDefault();
        $('.invalid-feedback').text('');
        $('#form-komponen input, #form-komponen select, #form-komponen textarea, .note-editor').removeClass('is-invalid');

        const id = $('#komponen-id').val();
        const isEdit = id !== '';
        const url = isEdit ? "{{ url('admin/samsat-layanan-komponen') }}/" + id : "{{ route('admin.samsat-layanan-komponen.store') }}";

        const formData = new FormData(this);
        formData.set('uraian', $('#uraian').summernote('code'));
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
                komponenModal.hide();
                table.ajax.reload(null, false);
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: res.message || 'Komponen layanan berhasil disimpan.',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function (xhr) {
                $('#btn-submit').prop('disabled', false);
                $('#btn-submit-text').text(isEdit ? 'Perbarui Komponen' : 'Simpan Komponen');

                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    $.each(xhr.responseJSON.errors, function (field, msgs) {
                        if (field === 'uraian') {
                            $('.note-editor').addClass('is-invalid');
                            $('#err-uraian').text(msgs[0]);
                        } else {
                            $('#' + field).addClass('is-invalid');
                            $('#err-' + field).text(msgs[0]);
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: xhr.responseJSON?.message || 'Gagal menyimpan komponen layanan.',
                        confirmButtonColor: '#16a34a'
                    });
                }
            }
        });
    });

    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        resetForm();
        $('#modalKomponenTitle').text('Edit Komponen Layanan');
        $('#btn-submit-text').text('Perbarui Komponen');

        $.ajax({
            url: "{{ url('admin/samsat-layanan-komponen') }}/" + id,
            type: 'GET',
            success: function (res) {
                if (res.status === 'success') {
                    $('#komponen-id').val(res.data.id);
                    $('#id_layanan').val(res.data.id_layanan);
                    $('#komponen').val(res.data.komponen);
                    $('#keterangan').val(res.data.keterangan || '');
                    $('#uraian').summernote('code', res.data.uraian || '');
                    komponenModal.show();
                }
            }
        });
    });

    $(document).on('click', '.btn-view', function () {
        const id = $(this).data('id');

        $.ajax({
            url: "{{ url('admin/samsat-layanan-komponen') }}/" + id,
            type: 'GET',
            success: function (res) {
                if (res.status === 'success') {
                    $('#view-layanan').text(res.data.jenis_layanan);
                    $('#view-kantor').text(res.data.nama_uptup);
                    $('#view-komponen').text(res.data.komponen);
                    $('#view-keterangan').text(res.data.keterangan || '');
                    $('#view-uraian').html(res.data.uraian);
                    viewModal.show();
                }
            }
        });
    });

    $(document).on('click', '.btn-delete', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Hapus Komponen Ini?',
            text: "Komponen layanan akan dihapus permanen!",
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
                    url: "{{ url('admin/samsat-layanan-komponen') }}/" + id,
                    type: 'POST',
                    data: { _method: 'DELETE' },
                    success: function (res) {
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: res.message || 'Komponen berhasil dihapus.',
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
