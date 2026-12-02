@extends('layouts.public')

@section('title', 'Data Realtime 6 Mata Pajak')
@section('meta_description', 'Pantau data realtime target dan realisasi 6 mata pajak daerah Provinsi Riau: PKB, BBNKB, PBBKB, Pajak Rokok, Pajak Air Permukaan, dan Pajak Alat Berat.')

@section('content')

    <section class="page-hero">
        <div class="container">
            <h1>Data Realtime 6 Mata Pajak</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('beranda') }}#informasi">Informasi</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Realisasi 6 Mata Pajak</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="page-content mata-pajak-page">
        <div class="container">

            <!-- Toolbar Kontrol Tahun & Refresh -->
            <div class="mata-pajak-toolbar mb-4">
                <div class="mata-pajak-toolbar-info">
                    <div class="mata-pajak-live-badge">
                        <span class="live-dot" aria-hidden="true"></span>
                        <span>REALTIME API</span>
                    </div>
                    <div>
                        <h2 class="mata-pajak-heading mb-1">Realisasi Penerimaan Pajak Daerah</h2>
                        <p class="text-muted small mb-0">
                            Pemantauan langsung target dan realisasi 6 jenis pajak daerah Provinsi Riau.
                        </p>
                    </div>
                </div>

                <div class="mata-pajak-toolbar-actions">
                    <div class="mata-pajak-year-field">
                        <label for="filter-tahun" class="form-label mb-1">Tahun Anggaran</label>
                        <select id="filter-tahun" class="form-select" aria-label="Pilih tahun anggaran">
                            @foreach ($availableYears as $year)
                                <option value="{{ $year }}" {{ $year === $defaultYear ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" id="btn-refresh-matapajak" class="btn-bapenda btn-bapenda-primary">
                        <i class="bi bi-arrow-clockwise" id="refresh-icon"></i>
                        <span id="refresh-text">Perbarui Data</span>
                    </button>
                </div>
            </div>

            <!-- Alert Error -->
            <div id="matapajak-alert" class="alert alert-danger d-none mb-4" role="alert">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span id="matapajak-alert-text">Gagal memuat data mata pajak.</span>
                    <button type="button" id="btn-retry-matapajak" class="btn btn-sm btn-outline-danger fw-semibold">
                        <i class="bi bi-arrow-clockwise me-1"></i> Coba Lagi
                    </button>
                </div>
            </div>

            <!-- Loading State -->
            <div id="matapajak-loading">
                <div class="mata-pajak-loading-banner mb-4">
                    <span class="bapenda-spinner" aria-hidden="true"></span>
                    <div>
                        <strong class="d-block text-dark">Mengambil data realtime dari server Bapenda Provinsi Riau...</strong>
                        <span class="small text-muted">Mohon tunggu sebentar, data sedang disinkronkan langsung dari API resmi.</span>
                    </div>
                </div>

                <div class="row g-4">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="col-md-6 col-xl-4">
                            <div class="mata-pajak-card mata-pajak-skeleton" aria-hidden="true">
                                <div class="skeleton-line w-50 mb-3"></div>
                                <div class="skeleton-line w-75 mb-4"></div>
                                <div class="skeleton-line skeleton-lg w-100 mb-3"></div>
                                <div class="skeleton-bar mb-3"></div>
                                <div class="skeleton-line w-60"></div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Content Data -->
            <div id="matapajak-content" class="d-none">

                <!-- Ringkasan Keseluruhan -->
                <div class="mata-pajak-summary mb-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-5">
                            <div class="summary-kicker">
                                TOTAL REALISASI TAHUN <span id="summary-tahun">{{ $defaultYear }}</span>
                            </div>
                            <div class="summary-total-value" id="summary-realisasi">Rp 0</div>
                            <div class="summary-subtext">
                                Sumber: <span id="summary-sumber">Bapenda Provinsi Riau</span> &middot;
                                Diperbarui: <span id="summary-diperbarui">-</span>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="row g-3">
                                <div class="col-sm-4">
                                    <div class="summary-metric-tile">
                                        <span>Total Target</span>
                                        <strong id="summary-target">Rp 0</strong>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="summary-metric-tile">
                                        <span>Selisih Target</span>
                                        <strong id="summary-selisih">Rp 0</strong>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="summary-metric-tile">
                                        <span>Capaian Total</span>
                                        <strong class="text-warning" id="summary-persentase">0%</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="summary-progress mt-3">
                                <div class="summary-progress-bar" id="summary-progress-bar" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grid 6 Mata Pajak -->
                <div class="row g-4 mb-5" id="matapajak-grid"></div>

                <!-- Tabel Rincian -->
                <div class="mata-pajak-table-card">
                    <div class="mata-pajak-table-head">
                        <div>
                            <h5 class="mb-1">Tabel Rincian Target &amp; Realisasi</h5>
                            <p class="text-muted small mb-0">Perbandingan angka target, realisasi, dan persentase capaian masing-masing mata pajak.</p>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table mata-pajak-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 52px;">No</th>
                                    <th>Mata Pajak</th>
                                    <th>Target (Rp)</th>
                                    <th>Realisasi (Rp)</th>
                                    <th>Selisih (Rp)</th>
                                    <th class="text-end">Capaian</th>
                                </tr>
                            </thead>
                            <tbody id="matapajak-table-body"></tbody>
                            <tfoot id="matapajak-table-foot"></tfoot>
                        </table>
                    </div>
                </div>

                <p class="pajak-note mt-3 mb-0">
                    <i class="bi bi-info-circle"></i>
                    Data ditampilkan secara realtime dari layanan API Bapenda Provinsi Riau untuk tahun anggaran <strong id="note-tahun">{{ $defaultYear }}</strong>.
                </p>

            </div>

        </div>
    </section>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const apiUrl = "{{ route('mata-pajak.api') }}";
            const yearSelect = document.getElementById('filter-tahun');
            const refreshBtn = document.getElementById('btn-refresh-matapajak');
            const refreshIcon = document.getElementById('refresh-icon');
            const refreshText = document.getElementById('refresh-text');
            const retryBtn = document.getElementById('btn-retry-matapajak');

            const loadingEl = document.getElementById('matapajak-loading');
            const contentEl = document.getElementById('matapajak-content');
            const alertEl = document.getElementById('matapajak-alert');
            const alertTextEl = document.getElementById('matapajak-alert-text');

            const gridEl = document.getElementById('matapajak-grid');
            const tableBodyEl = document.getElementById('matapajak-table-body');
            const tableFootEl = document.getElementById('matapajak-table-foot');

            const summaryTahunEl = document.getElementById('summary-tahun');
            const summaryRealisasiEl = document.getElementById('summary-realisasi');
            const summaryTargetEl = document.getElementById('summary-target');
            const summarySelisihEl = document.getElementById('summary-selisih');
            const summaryPersentaseEl = document.getElementById('summary-persentase');
            const summaryProgressEl = document.getElementById('summary-progress-bar');
            const summarySumberEl = document.getElementById('summary-sumber');
            const summaryDiperbaruiEl = document.getElementById('summary-diperbarui');
            const noteTahunEl = document.getElementById('note-tahun');

            let activeController = null;

            const rupiah = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            });

            const percentFmt = new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function formatRupiah(value) {
                return rupiah.format(Math.round(Number(value) || 0));
            }

            function formatSignedRupiah(value) {
                const num = Math.round(Number(value) || 0);
                if (num > 0) return '+' + rupiah.format(num);
                if (num < 0) return '-' + rupiah.format(Math.abs(num));
                return rupiah.format(0);
            }

            function formatPercent(value) {
                return percentFmt.format(Number(value) || 0) + '%';
            }

            function setLoadingState(isLoading) {
                refreshBtn.disabled = isLoading;
                yearSelect.disabled = isLoading;
                refreshIcon.classList.toggle('is-spinning', isLoading);
                refreshText.textContent = isLoading ? 'Memuat...' : 'Perbarui Data';

                if (isLoading && contentEl.classList.contains('d-none')) {
                    loadingEl.classList.remove('d-none');
                }
            }

            function showError(message) {
                alertTextEl.textContent = message;
                alertEl.classList.remove('d-none');
                loadingEl.classList.add('d-none');
            }

            function hideError() {
                alertEl.classList.add('d-none');
            }

            function getProgressTier(pct) {
                if (pct >= 100) return { badgeClass: 'is-exceeded', barClass: 'is-exceeded', label: 'Melampaui Target' };
                if (pct >= 75) return { badgeClass: 'is-on-track', barClass: 'is-on-track', label: 'Optimal' };
                if (pct >= 40) return { badgeClass: 'is-moderate', barClass: 'is-moderate', label: 'Berjalan' };
                return { badgeClass: 'is-low', barClass: 'is-low', label: 'Bertahap' };
            }

            function renderData(data) {
                const items = Array.isArray(data.items) ? data.items : [];

                summaryTahunEl.textContent = data.tahun;
                noteTahunEl.textContent = data.tahun;
                summaryRealisasiEl.textContent = formatRupiah(data.total_realisasi);
                summaryTargetEl.textContent = formatRupiah(data.total_target);
                summarySelisihEl.textContent = formatSignedRupiah(data.total_selisih);
                summaryPersentaseEl.textContent = formatPercent(data.total_persentase);
                summaryProgressEl.style.width = Math.min(100, Math.max(0, Number(data.total_persentase) || 0)) + '%';
                summarySumberEl.textContent = data.sumber || 'Bapenda Provinsi Riau';
                summaryDiperbaruiEl.textContent = data.diperbarui || '-';

                gridEl.innerHTML = items.map(item => {
                    const pct = Number(item.persentase) || 0;
                    const barWidth = Math.min(100, Math.max(0, pct));
                    const tier = getProgressTier(pct);

                    return `
                        <div class="col-md-6 col-xl-4">
                            <article class="mata-pajak-card">
                                <div class="mata-pajak-card-top">
                                    <div class="mata-pajak-icon">
                                        <i class="bi ${escapeHtml(item.icon || 'bi-cash-stack')}"></i>
                                    </div>
                                    <span class="mata-pajak-code">${escapeHtml(item.kode)}</span>
                                    <span class="mata-pajak-status ${tier.badgeClass}">
                                        ${formatPercent(pct)}
                                    </span>
                                </div>

                                <h3 class="mata-pajak-name">${escapeHtml(item.nama)}</h3>
                                <p class="mata-pajak-desc">${escapeHtml(item.deskripsi)}</p>

                                <div class="mata-pajak-amount-box">
                                    <span class="mata-pajak-amount-label">Realisasi Penerimaan</span>
                                    <div class="mata-pajak-amount">${formatRupiah(item.realisasi)}</div>
                                </div>

                                <div class="mata-pajak-progress-wrap">
                                    <div class="mata-pajak-progress">
                                        <div class="mata-pajak-progress-bar ${tier.barClass}" style="width: ${barWidth}%"></div>
                                    </div>
                                    <div class="mata-pajak-progress-meta">
                                        <span>${tier.label}</span>
                                        <span>Kontribusi ${formatPercent(item.kontribusi)}</span>
                                    </div>
                                </div>

                                <div class="mata-pajak-card-footer">
                                    <div>
                                        <span>Target</span>
                                        <strong>${formatRupiah(item.target)}</strong>
                                    </div>
                                    <div class="text-end">
                                        <span>Selisih</span>
                                        <strong class="${item.selisih >= 0 ? 'text-success' : 'text-dark'}">${formatSignedRupiah(item.selisih)}</strong>
                                    </div>
                                </div>
                            </article>
                        </div>
                    `;
                }).join('');

                tableBodyEl.innerHTML = items.map((item, idx) => {
                    const pct = Number(item.persentase) || 0;
                    const tier = getProgressTier(pct);
                    const selisihClass = item.selisih >= 0 ? 'text-success fw-bold' : 'text-muted';

                    return `
                        <tr>
                            <td class="text-center text-muted fw-semibold">${idx + 1}</td>
                            <td>
                                <div class="fw-bold text-dark">${escapeHtml(item.nama)}</div>
                                <small class="text-muted">${escapeHtml(item.kode)}</small>
                            </td>
                            <td class="tabular-num">${formatRupiah(item.target)}</td>
                            <td class="tabular-num fw-bold text-dark">${formatRupiah(item.realisasi)}</td>
                            <td class="tabular-num ${selisihClass}">${formatSignedRupiah(item.selisih)}</td>
                            <td class="text-end">
                                <span class="mata-pajak-status ${tier.badgeClass}">${formatPercent(pct)}</span>
                            </td>
                        </tr>
                    `;
                }).join('');

                const totalSelisihClass = (data.total_selisih ?? 0) >= 0 ? 'text-success' : 'text-dark';
                tableFootEl.innerHTML = `
                    <tr>
                        <td colspan="2" class="fw-extrabold text-dark">TOTAL 6 MATA PAJAK</td>
                        <td class="tabular-num fw-bold text-dark">${formatRupiah(data.total_target)}</td>
                        <td class="tabular-num fw-extrabold text-success">${formatRupiah(data.total_realisasi)}</td>
                        <td class="tabular-num fw-bold ${totalSelisihClass}">${formatSignedRupiah(data.total_selisih)}</td>
                        <td class="text-end fw-extrabold text-dark">${formatPercent(data.total_persentase)}</td>
                    </tr>
                `;

                loadingEl.classList.add('d-none');
                contentEl.classList.remove('d-none');
            }

            async function loadMataPajak() {
                if (activeController) {
                    activeController.abort();
                }
                activeController = new AbortController();

                hideError();
                setLoadingState(true);

                try {
                    const params = new URLSearchParams({
                        tahun: yearSelect.value,
                    });

                    const response = await fetch(`${apiUrl}?${params.toString()}`, {
                        headers: {
                            'Accept': 'application/json',
                        },
                        signal: activeController.signal,
                    });

                    const payload = await response.json();

                    if (!response.ok || !payload.success || !payload.data) {
                        throw new Error(payload.message || 'Gagal memuat data realisasi mata pajak.');
                    }

                    renderData(payload.data);
                } catch (error) {
                    if (error.name === 'AbortError') return;
                    showError(error.message || 'Terjadi kesalahan saat mengambil data realtime.');
                } finally {
                    setLoadingState(false);
                }
            }

            refreshBtn.addEventListener('click', loadMataPajak);
            retryBtn.addEventListener('click', loadMataPajak);
            yearSelect.addEventListener('change', loadMataPajak);

            loadMataPajak();
        });
    </script>
@endpush
