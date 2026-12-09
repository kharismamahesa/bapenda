@extends('layouts.admin')

@section('title', 'Kategori FAQ Samsat')
@section('page_title', 'Kelola Kategori FAQ Samsat')
@section('page_subtitle', 'Pengelompokan pertanyaan umum (FAQ) untuk layanan Samsat UPT')

@section('page_actions')
<button type="button" id="btn-tambah" class="btn btn-green">
    <i class="bi bi-plus-lg"></i>
    <span>Tambah Kategori FAQ</span>
</button>
@endsection

@section('content')
<div class="table-custom mb-4">
    <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0 text-dark">Daftar Kategori FAQ Samsat</h6>
        <button type="button" id="btn-reload" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-arrow-clockwise"></i> Segarkan Tabel
        </button>
    </div>

    <div class="table-responsive p-3">
        <table id="table-samsat-faq-kategori" class="table table-hover align-middle mb-0 w-100">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th class="text-center">Jumlah FAQ</th>
                    <th>Dibuat</th>
                    <th class="text-center" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Modal Form Tambah / Edit Kategori FAQ -->
<div class="modal fade" id="modal-kategori" tabindex="-1" aria-labelledby="modalKategoriTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalKategoriTitle">Tambah Kategori FAQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="form-kategori" novalidate>
                <input type="hidden" id="kategori-id" name="id">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="kategori">
                            Nama Kategori <span class="text-danger">*</span> <small class="fw-normal">(Maks. 50 karakter)</small>
                        </label>
                        <input type="text" id="kategori" name="kategori" maxlength="50" class="form-control" placeholder="Contoh: Mutasi, SIGNAL, Pengesahan Tahunan" required>
                        <div class="invalid-feedback d-block" id="err-kategori"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="keterangan">
                            Keterangan
                        </label>
                        <textarea id="keterangan" name="keterangan" rows="3" class="form-control" placeholder="Deskripsi singkat kategori FAQ (opsional)"></textarea>
                        <div class="invalid-feedback d-block" id="err-keterangan"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-submit" class="btn btn-green">
                        <span id="btn-submit-text">Simpan Kategori</span>
                    </button>
                </div>
            </form>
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

    const kategoriModal = new bootstrap.Modal(document.getElementById('modal-kategori'));

    const table = $('#table-samsat-faq-kategori').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: {
            url: "{{ route('admin.samsat-faq-kategori.data') }}",
            type: "GET"
        },
        order: [[0, 'desc']],
        columns: [
            { data: 'no', name: 'no', orderable: false, searchable: false, className: 'text-center' },
            { data: 'kategori', name: 'kategori' },
            { data: 'keterangan', name: 'keterangan' },
            { data: 'total_faq', name: 'faqs_count', className: 'text-center' },
            { data: 'created_datetime', name: 'created_datetime' },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
        ],
        language: {
            search: "Cari Kategori:",
            searchPlaceholder: "Ketik nama kategori...",
            lengthMenu: "Tampilkan _MENU_ data",
            zeroRecords: "Tidak ada data kategori yang cocok",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ kategori",
            infoEmpty: "Menampilkan 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            paginate: { previous: "‹", next: "›" }
        }
    });

    $('#btn-reload').on('click', function () {
        table.ajax.reload(null, false);
    });

    function resetForm() {
        $('#form-kategori')[0].reset();
        $('#kategori-id').val('');
        $('.invalid-feedback').text('');
        $('#form-kategori input, #form-kategori textarea').removeClass('is-invalid');
        $('#btn-submit').prop('disabled', false);
        $('#btn-submit-text').text('Simpan Kategori');
    }

    $('#btn-tambah').on('click', function () {
        resetForm();
        $('#modalKategoriTitle').text('Tambah Kategori FAQ');
        $('#btn-submit-text').text('Simpan Kategori');
        kategoriModal.show();
    });

    $('#form-kategori').on('submit', function (e) {
        e.preventDefault();
        $('.invalid-feedback').text('');
        $('#form-kategori input, #form-kategori textarea').removeClass('is-invalid');

        const id = $('#kategori-id').val();
        const isEdit = id !== '';
        const url = isEdit ? "{{ url('admin/samsat-faq-kategori') }}/" + id : "{{ route('admin.samsat-faq-kategori.store') }}";

        const formData = new FormData(this);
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
                kategoriModal.hide();
                table.ajax.reload(null, false);
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: res.message || 'Kategori FAQ berhasil disimpan.',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function (xhr) {
                $('#btn-submit').prop('disabled', false);
                $('#btn-submit-text').text(isEdit ? 'Perbarui Kategori' : 'Simpan Kategori');

                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    $.each(xhr.responseJSON.errors, function (field, msgs) {
                        $('#' + field).addClass('is-invalid');
                        $('#err-' + field).text(msgs[0]);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: xhr.responseJSON?.message || 'Gagal menyimpan kategori FAQ.',
                        confirmButtonColor: '#16a34a'
                    });
                }
            }
        });
    });

    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        resetForm();
        $('#modalKategoriTitle').text('Edit Kategori FAQ');
        $('#btn-submit-text').text('Perbarui Kategori');

        $.ajax({
            url: "{{ url('admin/samsat-faq-kategori') }}/" + id,
            type: 'GET',
            success: function (res) {
                if (res.status === 'success') {
                    $('#kategori-id').val(res.data.id);
                    $('#kategori').val(res.data.kategori);
                    $('#keterangan').val(res.data.keterangan || '');
                    kategoriModal.show();
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Mengambil Data',
                    text: xhr.responseJSON?.message || 'Kategori tidak ditemukan.',
                    confirmButtonColor: '#16a34a'
                });
            }
        });
    });

    $(document).on('click', '.btn-delete', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Hapus Kategori FAQ?',
            text: "Kategori akan dihapus permanen!",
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
                    url: "{{ url('admin/samsat-faq-kategori') }}/" + id,
                    type: 'POST',
                    data: { _method: 'DELETE' },
                    success: function (res) {
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: res.message || 'Kategori berhasil dihapus.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Tidak Dapat Menghapus',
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
