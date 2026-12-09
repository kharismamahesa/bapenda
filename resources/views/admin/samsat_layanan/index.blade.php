@extends('layouts.admin')

@section('title', 'Layanan Samsat')
@section('page_title', 'Kelola Layanan Samsat')
@section('page_subtitle', 'Daftar standar pelayanan Samsat beserta komponen-komponennya')

@section('page_actions')
<div class="d-flex gap-2">
    <a href="{{ route('admin.samsat-layanan-komponen.index') }}" class="btn btn-outline-custom">
        <i class="bi bi-list-check"></i>
        <span>Kelola Semua Komponen</span>
    </a>
    <button type="button" id="btn-tambah" class="btn btn-green">
        <i class="bi bi-plus-lg"></i>
        <span>Tambah Layanan</span>
    </button>
</div>
@endsection

@section('content')
<div class="card card-custom p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="fw-bold mb-0 text-dark">Filter Layanan Samsat</h6>
        <button type="button" id="btn-reset-filter" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
        </button>
    </div>
    <div class="row g-3">
        <div class="col-12 col-md-6">
            <label class="form-label small fw-semibold text-muted text-uppercase mb-1" for="filter-kantor">Kantor UPT</label>
            <select id="filter-kantor" class="form-select">
                <option value="all">Semua Layanan</option>
                <option value="null">Umum / Semua Kantor (Master)</option>
                @foreach ($kantorList as $kantor)
                    <option value="{{ $kantor->KodeWilayah }}">{{ $kantor->NamaUPTUP }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="table-custom mb-4">
    <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-0 text-dark">Daftar Layanan Samsat</h6>
        <button type="button" id="btn-reload" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-arrow-clockwise"></i> Segarkan Tabel
        </button>
    </div>

    <div class="table-responsive p-3">
        <table id="table-samsat-layanan" class="table table-hover align-middle mb-0 w-100">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">No</th>
                    <th>Jenis Layanan</th>
                    <th>Kantor UPT</th>
                    <th class="text-center">Komponen</th>
                    <th class="text-center" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- Modal Form Tambah / Edit Layanan -->
<div class="modal fade" id="modal-layanan" tabindex="-1" aria-labelledby="modalLayananTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalLayananTitle">Tambah Layanan Samsat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="form-layanan" novalidate>
                <input type="hidden" id="layanan-id" name="id">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="jenis_layanan">
                            Nama Jenis Layanan <span class="text-danger">*</span> <small class="fw-normal">(Maks. 255 karakter)</small>
                        </label>
                        <input type="text" id="jenis_layanan" name="jenis_layanan" maxlength="255" class="form-control" placeholder="Contoh: Pengesahan Ulang (Satu Tahunan)" required>
                        <div class="invalid-feedback d-block" id="err-jenis_layanan"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="kantor_id">
                            Kantor UPT <small class="fw-normal">(Kosongkan jika berlaku umum)</small>
                        </label>
                        <select id="kantor_id" name="kantor_id" class="form-select">
                            <option value="">Umum / Semua Kantor</option>
                            @foreach ($kantorList as $kantor)
                                <option value="{{ $kantor->KodeWilayah }}">{{ $kantor->NamaUPTUP }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback d-block" id="err-kantor_id"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-muted" for="keterangan">
                            Keterangan
                        </label>
                        <textarea id="keterangan" name="keterangan" rows="3" class="form-control" placeholder="Deskripsi singkat layanan (opsional)"></textarea>
                        <div class="invalid-feedback d-block" id="err-keterangan"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-submit" class="btn btn-green">
                        <span id="btn-submit-text">Simpan Layanan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal View Detail Layanan & Komponen -->
<div class="modal fade" id="modal-view" tabindex="-1" aria-labelledby="modalViewTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalViewTitle">Rincian Layanan Samsat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <span id="view-kantor" class="badge bg-info-subtle text-info-emphasis border border-info-subtle mb-2"></span>
                    <h5 id="view-jenis-layanan" class="fw-bold text-dark mb-1"></h5>
                    <p id="view-keterangan" class="text-muted small mb-0"></p>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0 text-dark">Komponen Layanan</h6>
                    <a id="view-manage-komponen" href="#" class="btn btn-sm btn-green">
                        <i class="bi bi-list-check me-1"></i> Kelola Komponen
                    </a>
                </div>
                <div id="view-komponen-list" class="d-flex flex-column gap-2" style="max-height: 350px; overflow-y: auto;"></div>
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

    const layananModal = new bootstrap.Modal(document.getElementById('modal-layanan'));
    const viewModal = new bootstrap.Modal(document.getElementById('modal-view'));

    const table = $('#table-samsat-layanan').DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        ajax: {
            url: "{{ route('admin.samsat-layanan.data') }}",
            type: "GET",
            data: function (d) {
                d.kantor_filter = $('#filter-kantor').val();
            }
        },
        order: [[0, 'desc']],
        columns: [
            { data: 'no', name: 'no', orderable: false, searchable: false, className: 'text-center' },
            { data: 'jenis_layanan', name: 'samsat_layanan.jenis_layanan' },
            { data: 'kantor', name: 'wilayah_samsat.NamaUPTUP' },
            { data: 'komponen_count', name: 'komponen_count', className: 'text-center' },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' }
        ],
        language: {
            search: "Cari Layanan:",
            searchPlaceholder: "Ketik nama layanan...",
            lengthMenu: "Tampilkan _MENU_ data",
            zeroRecords: "Tidak ada data layanan yang cocok",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ layanan",
            infoEmpty: "Menampilkan 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            paginate: { previous: "‹", next: "›" }
        }
    });

    $('#filter-kantor').on('change', function () {
        table.ajax.reload();
    });

    $('#btn-reset-filter').on('click', function () {
        $('#filter-kantor').val('all');
        table.ajax.reload();
    });

    $('#btn-reload').on('click', function () {
        table.ajax.reload(null, false);
    });

    function resetForm() {
        $('#form-layanan')[0].reset();
        $('#layanan-id').val('');
        $('.invalid-feedback').text('');
        $('#form-layanan input, #form-layanan select, #form-layanan textarea').removeClass('is-invalid');
        $('#btn-submit').prop('disabled', false);
        $('#btn-submit-text').text('Simpan Layanan');
    }

    $('#btn-tambah').on('click', function () {
        resetForm();
        $('#modalLayananTitle').text('Tambah Layanan Samsat');
        $('#btn-submit-text').text('Simpan Layanan');
        layananModal.show();
    });

    $('#form-layanan').on('submit', function (e) {
        e.preventDefault();
        $('.invalid-feedback').text('');
        $('#form-layanan input, #form-layanan select, #form-layanan textarea').removeClass('is-invalid');

        const id = $('#layanan-id').val();
        const isEdit = id !== '';
        const url = isEdit ? "{{ url('admin/samsat-layanan') }}/" + id : "{{ route('admin.samsat-layanan.store') }}";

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
                layananModal.hide();
                table.ajax.reload(null, false);
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: res.message || 'Layanan berhasil disimpan.',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function (xhr) {
                $('#btn-submit').prop('disabled', false);
                $('#btn-submit-text').text(isEdit ? 'Perbarui Layanan' : 'Simpan Layanan');

                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    $.each(xhr.responseJSON.errors, function (field, msgs) {
                        $('#' + field).addClass('is-invalid');
                        $('#err-' + field).text(msgs[0]);
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: xhr.responseJSON?.message || 'Gagal menyimpan layanan.',
                        confirmButtonColor: '#16a34a'
                    });
                }
            }
        });
    });

    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        resetForm();
        $('#modalLayananTitle').text('Edit Layanan Samsat');
        $('#btn-submit-text').text('Perbarui Layanan');

        $.ajax({
            url: "{{ url('admin/samsat-layanan') }}/" + id,
            type: 'GET',
            success: function (res) {
                if (res.status === 'success') {
                    $('#layanan-id').val(res.data.id);
                    $('#jenis_layanan').val(res.data.jenis_layanan);
                    $('#kantor_id').val(res.data.kantor_id);
                    $('#keterangan').val(res.data.keterangan || '');
                    layananModal.show();
                }
            }
        });
    });

    $(document).on('click', '.btn-view', function () {
        const id = $(this).data('id');

        $.ajax({
            url: "{{ url('admin/samsat-layanan') }}/" + id,
            type: 'GET',
            success: function (res) {
                if (res.status === 'success') {
                    const data = res.data;
                    $('#view-kantor').text(data.nama_uptup);
                    $('#view-jenis-layanan').text(data.jenis_layanan);
                    $('#view-keterangan').text(data.keterangan || 'Tidak ada keterangan tambahan.');
                    $('#view-manage-komponen').attr('href', "{{ route('admin.samsat-layanan-komponen.index') }}?layanan_id=" + data.id);

                    const container = $('#view-komponen-list');
                    container.empty();

                    if (!data.komponen || data.komponen.length === 0) {
                        container.html('<div class="text-muted small p-3 bg-light rounded-3 border">Belum ada komponen untuk layanan ini.</div>');
                    } else {
                        data.komponen.forEach(function (item) {
                            const card = $('<div class="p-3 bg-light rounded-3 border"></div>');
                            $('<div class="fw-semibold text-dark mb-1"></div>').text(item.komponen).appendTo(card);
                            $('<div class="small text-dark"></div>').html(item.uraian || '-').appendTo(card);
                            if (item.keterangan) {
                                $('<div class="small text-muted mt-1"></div>').text('Catatan: ' + item.keterangan).appendTo(card);
                            }
                            container.append(card);
                        });
                    }

                    viewModal.show();
                }
            }
        });
    });

    $(document).on('click', '.btn-delete', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Hapus Layanan Ini?',
            text: "Layanan beserta seluruh komponen di dalamnya akan dihapus permanen!",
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
                    url: "{{ url('admin/samsat-layanan') }}/" + id,
                    type: 'POST',
                    data: { _method: 'DELETE' },
                    success: function (res) {
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: res.message || 'Layanan berhasil dihapus.',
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
