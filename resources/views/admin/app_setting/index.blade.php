@extends('layouts.admin')

@section('title', 'App Settings')
@section('page_title', 'App Settings')
@section('page_subtitle', 'Pengaturan aplikasi (key-value) untuk konfigurasi dinamis')

@section('page_actions')
<button type="button" id="btn-tambah" class="btn btn-green">
    <i class="bi bi-plus-lg"></i>
    <span>Tambah Setting</span>
</button>
@endsection

@section('content')
<div class="table-custom mb-4">
    <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0 text-dark">Daftar Setting</h6>
        <button type="button" id="btn-reload" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-arrow-clockwise"></i> Segarkan Tabel
        </button>
    </div>

    <div class="table-responsive p-3">
        <table id="table-app-settings" class="table table-hover align-middle mb-0 w-100">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th style="width: 220px;">Key</th>
                    <th>Value</th>
                    <th>Keterangan</th>
                    <th class="text-center" style="width: 150px;">Diubah</th>
                    <th class="text-center" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modal-setting" tabindex="-1" aria-labelledby="modalSettingTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalSettingTitle">Tambah Setting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="form-setting" novalidate>
                <input type="hidden" id="setting-id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="key">Key <span class="text-danger">*</span></label>
                        <input type="text" id="key" name="key" class="form-control" placeholder="Contoh: SAMSAT_WEBSITE" required>
                        <small class="text-muted d-block mt-1">Huruf kapital, angka, underscore. Contoh: <code>SAMSAT_WEBSITE</code></small>
                        <div class="invalid-feedback d-block" id="err-key"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="value">Value</label>
                        <textarea id="value" name="value" class="form-control" rows="3" placeholder="Contoh: 1,1992"></textarea>
                        <div class="invalid-feedback d-block" id="err-value"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="description">Keterangan</label>
                        <input type="text" id="description" name="description" class="form-control" placeholder="Deskripsi singkat setting">
                        <div class="invalid-feedback d-block" id="err-description"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-save" class="btn btn-green">
                        <i class="bi bi-save"></i> <span id="btn-save-label">Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const modalEl = document.getElementById('modal-setting');
        const modal = new bootstrap.Modal(modalEl);
        const $form = $('#form-setting');
        const $btnSave = $('#btn-save');
        const $btnSaveLabel = $('#btn-save-label');

        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' } });

        const table = $('#table-app-settings').DataTable({
            processing: true,
            serverSide: true,
            ajax: { url: '{{ route("admin.app-settings.data") }}', type: 'GET' },
            order: [[1, 'asc']],
            columns: [
                { data: 'no', className: 'text-center', orderable: false, searchable: false },
                { data: 'key', name: 'key' },
                { data: 'value', name: 'value', orderable: false },
                { data: 'description', name: 'description' },
                { data: 'updated_at', name: 'updated_at', className: 'text-center' },
                { data: 'aksi', className: 'text-center', orderable: false, searchable: false },
            ],
            language: {
                processing: 'Memuat data...', search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data', infoFiltered: '(disaring dari _MAX_ total data)',
                zeroRecords: 'Data setting tidak ditemukan.', emptyTable: 'Belum ada data setting.',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' },
            },
            drawCallback: function () {
                document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
            }
        });

        function clearErrors() {
            $('.invalid-feedback').text('');
            $('.form-control, .form-select').removeClass('is-invalid');
        }
        function showErrors(errors) {
            clearErrors();
            $.each(errors, function (field, messages) {
                $('#err-' + field).text(messages[0]);
                $('#' + field).addClass('is-invalid');
            });
        }
        function resetForm() {
            $form[0].reset();
            $('#setting-id').val('');
            clearErrors();
        }

        $('#btn-reload').on('click', function () { table.ajax.reload(null, false); });
        $('#btn-tambah').on('click', function () {
            resetForm();
            $('#modalSettingTitle').text('Tambah Setting');
            $btnSaveLabel.text('Simpan');
            modal.show();
        });

        $('#table-app-settings').on('click', '.btn-edit', function () {
            const id = $(this).data('id');
            resetForm();
            $.get('{{ url("admin/app-settings") }}/' + id, function (res) {
                $('#modalSettingTitle').text('Edit Setting');
                $btnSaveLabel.text('Perbarui');
                $('#setting-id').val(res.data.id);
                $('#key').val(res.data.key);
                $('#value').val(res.data.value);
                $('#description').val(res.data.description);
                modal.show();
            }).fail(function () {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal mengambil data setting.' });
            });
        });

        $form.on('submit', function (e) {
            e.preventDefault();
            clearErrors();
            const id = $('#setting-id').val();
            const isEdit = !!id;
            const url = isEdit ? '{{ url("admin/app-settings") }}/' + id : '{{ route("admin.app-settings.store") }}';
            const data = {
                key: $('#key').val().trim(),
                value: $('#value').val(),
                description: $('#description').val()
            };
            if (isEdit) data._method = 'PUT';

            $btnSave.prop('disabled', true);
            $btnSaveLabel.text('Menyimpan...');

            $.ajax({
                url: url, type: 'POST', data: data,
                success: function (res) {
                    modal.hide();
                    table.ajax.reload(null, false);
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1800, showConfirmButton: false });
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        showErrors(xhr.responseJSON.errors);
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Terjadi kesalahan.' });
                    }
                },
                complete: function () {
                    $btnSave.prop('disabled', false);
                    $btnSaveLabel.text(isEdit ? 'Perbarui' : 'Simpan');
                }
            });
        });

        $('#table-app-settings').on('click', '.btn-delete', function () {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Hapus setting ini?', text: 'Tindakan ini tidak dapat dibatalkan.', icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#dc2626', cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus', cancelButtonText: 'Batal'
            }).then((result) => {
                if (!result.isConfirmed) return;
                $.ajax({
                    url: '{{ url("admin/app-settings") }}/' + id,
                    type: 'POST',
                    data: { _method: 'DELETE' },
                    success: function (res) {
                        table.ajax.reload(null, false);
                        Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 1600, showConfirmButton: false });
                    },
                    error: function (xhr) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menghapus setting.' });
                    }
                });
            });
        });
    });
</script>
@endpush
