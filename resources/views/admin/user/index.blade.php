@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Pengguna Sistem')
@section('page_subtitle', 'Manajemen daftar akun administrator dan operator Bapenda Provinsi Riau')

@section('page_actions')
<button type="button" id="btn-tambah" class="btn btn-green">
    <i class="bi bi-person-plus-fill"></i>
    <span>Tambah Pengguna</span>
</button>
@endsection

@section('content')
<!-- Table Card (Kinerja Styling) -->
<div class="table-custom mb-4">
    <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0 text-dark">Daftar Pengguna Sistem</h6>
        <button type="button" id="btn-reload" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-arrow-clockwise"></i> Segarkan Tabel
        </button>
    </div>

    <div class="table-responsive p-3">
        <table id="table-users" class="table table-hover align-middle mb-0 w-100">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th>Nama & Akun</th>
                    <th>Username</th>
                    <th class="text-center">Peran (Role)</th>
                    <th class="text-center">Terdaftar Sejak</th>
                    <th class="text-center" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- Diisi otomatis oleh DataTables AJAX -->
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Edit Pengguna (Bootstrap 5) -->
<div class="modal fade" id="modal-user" tabindex="-1" aria-labelledby="modalUserTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalUserTitle">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="form-user" novalidate>
                <input type="hidden" id="user-id" name="id">

                <div class="modal-body">
                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="name">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Contoh: Administrator Bapenda" required>
                        <div class="invalid-feedback d-block" id="err-name"></div>
                    </div>

                    <!-- Username -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="username">
                            Username <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Contoh: admin_bapenda" required>
                        <div class="invalid-feedback d-block" id="err-username"></div>
                    </div>

                    <!-- Role / Hak Akses -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="role">
                            Hak Akses (Role) <span class="text-danger">*</span>
                        </label>
                        <select id="role" name="role" class="form-select">
                            <option value="admin">Admin (Pengelola Konten & Layanan)</option>
                            <option value="superadmin">Superadmin (Akses Penuh Sistem)</option>
                            <option value="uptup">UPTUP (Khusus Pengaduan Kantor)</option>
                        </select>
                        <div class="invalid-feedback d-block" id="err-role"></div>
                    </div>

                    <div class="mb-3 d-none" id="uptup-office-group">
                        <label class="form-label fw-semibold small text-muted" for="id_uptup">
                            Kantor Pelayanan <span class="text-danger">*</span>
                        </label>
                        <select id="id_uptup" name="id_uptup" class="form-select">
                            <option value="">Pilih kantor pelayanan</option>
                            @foreach ($kantorPelayanan as $kantor)
                                @php
                                    $label = trim((string) $kantor->Status) . ' ' . trim((string) $kantor->NamaUPTUP);
                                @endphp
                                <option value="{{ $kantor->KodeWilayah }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback d-block" id="err-id_uptup"></div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="password">
                            Password <span class="text-danger" id="password-required-mark">*</span>
                        </label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                        <small class="text-muted d-block mt-1" id="password-hint">Minimal 8 karakter.</small>
                        <div class="invalid-feedback d-block" id="err-password"></div>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="password_confirmation">
                            Konfirmasi Password
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi password di atas">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-submit" class="btn btn-green">
                        <span id="btn-submit-text">Simpan Pengguna</span>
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
    // Setup Header CSRF Token
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    const userModal = new bootstrap.Modal(document.getElementById('modal-user'));

    function toggleUptupOffice() {
        const isUptup = $('#role').val() === 'uptup';
        $('#uptup-office-group').toggleClass('d-none', !isUptup);
        $('#id_uptup').prop('required', isUptup);
    }

    $('#role').on('change', toggleUptupOffice);

    // Inisialisasi DataTables Kinerja Styling
    const table = $('#table-users').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: {
            url: "{{ route('admin.users.data') }}",
            type: "GET",
        },
        columns: [
            { data: 'no', name: 'no', orderable: false, searchable: false, className: 'text-center' },
            { data: 'name', name: 'name' },
            { data: 'username', name: 'username' },
            { data: 'role', name: 'role', className: 'text-center' },
            { data: 'created_at', name: 'created_at', className: 'text-center text-muted small' },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' },
        ],
        language: {
            search: "Cari Pengguna:",
            searchPlaceholder: "Ketik nama atau username...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data pengguna",
            infoFiltered: "(disaring dari _MAX_ total data)",
            zeroRecords: "Pengguna tidak ditemukan",
            paginate: {
                previous: "‹",
                next: "›"
            }
        }
    });

    // Tombol Reload
    $('#btn-reload').on('click', function () {
        table.ajax.reload(null, false);
    });

    // Reset dan Buka Modal
    function openModal(isEdit = false) {
        $('.invalid-feedback').text('');
        $('input, select').removeClass('is-invalid');
        $('#form-user')[0].reset();
        toggleUptupOffice();
        
        if (isEdit) {
            $('#modalUserTitle').text('Edit Data Pengguna');
            $('#btn-submit-text').text('Simpan Perubahan');
            $('#password-required-mark').addClass('d-none');
            $('#password-hint').text('Kosongkan jika tidak ingin mengubah password.');
        } else {
            $('#user-id').val('');
            $('#modalUserTitle').text('Tambah Pengguna Baru');
            $('#btn-submit-text').text('Simpan Pengguna');
            $('#password-required-mark').removeClass('d-none');
            $('#password-hint').text('Minimal 8 karakter.');
        }

        userModal.show();
    }

    function closeModal() {
        userModal.hide();
    }

    $('#btn-tambah').on('click', function () {
        openModal(false);
    });

    // Tombol Edit
    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        openModal(true);

        $.ajax({
            url: "{{ url('admin/users') }}/" + id,
            type: "GET",
            success: function (res) {
                if (res.success) {
                    $('#user-id').val(res.data.id);
                    $('#name').val(res.data.name);
                    $('#username').val(res.data.username);
                    $('#role').val(res.data.role);
                    $('#id_uptup').val(res.data.id_uptup || '');
                    toggleUptupOffice();
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan',
                    text: 'Gagal memuat data pengguna.',
                    confirmButtonColor: '#16a34a'
                });
                closeModal();
            }
        });
    });

    // Submit Form (Tambah / Edit)
    $('#form-user').on('submit', function (e) {
        e.preventDefault();
        
        const id = $('#user-id').val();
        const isEdit = id !== '';
        const url = isEdit ? "{{ url('admin/users') }}/" + id : "{{ route('admin.users.store') }}";

        // Server production memblokir method PUT asli (403 dari Apache),
        // jadi gunakan POST + method spoofing Laravel (_method=PUT).
        let payload = $(this).serialize();
        if (isEdit) {
            payload += '&_method=PUT';
        }

        $('.invalid-feedback').text('');
        $('input, select').removeClass('is-invalid');

        const btnSubmit = $('#btn-submit');
        const btnText = $('#btn-submit-text');
        btnSubmit.prop('disabled', true);
        btnText.text('Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: payload,
            success: function (res) {
                btnSubmit.prop('disabled', false);
                btnText.text(isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna');

                if (res.success) {
                    closeModal();
                    table.ajax.reload(null, false);
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: res.message,
                        timer: 2000,
                        showConfirmButton: false,
                        confirmButtonColor: '#16a34a'
                    });
                }
            },
            error: function (xhr) {
                btnSubmit.prop('disabled', false);
                btnText.text(isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna');

                // Tampilkan detail error asli ke console untuk debugging.
                console.error('[Simpan User] Gagal menyimpan data', {
                    url: url,
                    method: isEdit ? 'PUT (via POST spoofing)' : 'POST',
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseJSON: xhr.responseJSON,
                    responseText: xhr.responseText
                });

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    console.warn('[Simpan User] Validasi gagal', errors);
                    $.each(errors, function (field, messages) {
                        $('#' + field).addClass('is-invalid');
                        $('#err-' + field).text(messages[0]);
                    });
                } else {
                    const detail = xhr.responseJSON?.message
                        || (xhr.responseText ? xhr.responseText.substring(0, 300) : '')
                        || 'Tidak ada detail respons.';

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal (' + xhr.status + ' ' + (xhr.statusText || '') + ')',
                        html: '<div class="text-start small">' +
                              '<div class="mb-1"><strong>Status:</strong> ' + xhr.status + ' ' + (xhr.statusText || '') + '</div>' +
                              '<div class="mb-1"><strong>Pesan:</strong> ' + $('<div>').text(detail).html() + '</div>' +
                              '<div class="text-muted mt-2">Detail lengkap ada di Console (F12).</div>' +
                              '</div>',
                        confirmButtonColor: '#16a34a'
                    });
                }
            }
        });
    });

    // Tombol Hapus User
    $(document).on('click', '.btn-delete', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Hapus Pengguna Ini?',
            text: "Akun pengguna yang dihapus tidak akan dapat mengakses panel kembali.",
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
                    url: "{{ url('admin/users') }}/" + id,
                    type: "POST",
                    data: { _method: "DELETE" },
                    success: function (res) {
                        if (res.success) {
                            table.ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus!',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function (xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Menghapus',
                            text: xhr.responseJSON?.message || 'Pengguna tidak dapat dihapus.',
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
