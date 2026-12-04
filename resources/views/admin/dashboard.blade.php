@extends('layouts.admin')

@section('title', 'Dashboard Survei')
@section('page_title', 'Dashboard Survei Masyarakat')
@section('page_subtitle', 'Ringkasan SKM dan SAK tahun berjalan, serta pengaduan masyarakat.')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #visitorMap { min-height: 360px; }
    </style>
@endpush

@section('content')
    <div class="card card-custom p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-bold mb-0 text-dark">Ringkasan Tahun {{ $year }}</h5>
            <a href="{{ route('admin.survei.index') }}" class="btn btn-green btn-sm">
                <i class="bi bi-clipboard-data me-1"></i> Detail dan Filter Survei
            </a>
        </div>

        <div class="row g-3 g-lg-3" id="dashboard-summary" data-api-url="{{ $summaryApiUrl }}" aria-busy="true">
            <div class="col-12 col-sm-6 col-xl">
                <div class="card card-custom p-3 p-lg-4 h-100 text-white border-0 shadow-sm"
                    style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="color: rgba(255,255,255,0.9); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Total Responden</span>
                        <span style="background: rgba(255,255,255,0.2); width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <i class="bi bi-people-fill fs-6 text-white"></i>
                        </span>
                    </div>
                    <div class="stat-value text-white" id="dashboard-total-survei"><span class="spinner-border spinner-border-sm text-light" aria-label="Memuat"></span></div>
                    <div class="small mt-1" style="color: rgba(255,255,255,0.85); font-size: 0.75rem;">Sejak awal tahun {{ $year }}</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl">
                <div class="card card-custom p-3 p-lg-4 h-100 text-white border-0 shadow-sm"
                    style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="color: rgba(255,255,255,0.9); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Nilai IKM (SKM)</span>
                        <span style="background: rgba(255,255,255,0.2); width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <i class="bi bi-star-fill fs-6 text-white"></i>
                        </span>
                    </div>
                    <div class="stat-value text-white">
                        <span id="dashboard-ikm-value"><span class="spinner-border spinner-border-sm text-light" aria-label="Memuat"></span></span>
                        <span class="fs-6 fw-normal" style="color: rgba(255,255,255,0.8);">/ 100</span>
                    </div>
                    <div class="small mt-1" style="color: rgba(255,255,255,0.85); font-size: 0.75rem;" id="dashboard-ikm-quality">Memuat nilai SKM...</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl">
                <div class="card card-custom p-3 p-lg-4 h-100 text-white border-0 shadow-sm"
                    style="background: linear-gradient(135deg, #06b6d4 0%, #0e7490 100%);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="color: rgba(255,255,255,0.9); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Nilai SAK</span>
                        <span style="background: rgba(255,255,255,0.2); width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <i class="bi bi-shield-check fs-6 text-white"></i>
                        </span>
                    </div>
                    <div class="stat-value text-white">
                        <span id="dashboard-sak-value"><span class="spinner-border spinner-border-sm text-light" aria-label="Memuat"></span></span>
                        <span class="fs-6 fw-normal" style="color: rgba(255,255,255,0.8);">/ 100</span>
                    </div>
                    <div class="small mt-1" style="color: rgba(255,255,255,0.85); font-size: 0.75rem;" id="dashboard-sak-quality">Memuat nilai SAK...</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl">
                <div class="card card-custom p-3 p-lg-4 h-100 text-white border-0 shadow-sm"
                    style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="color: rgba(255,255,255,0.9); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Berita & Info</span>
                        <span style="background: rgba(255,255,255,0.2); width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <i class="bi bi-newspaper fs-6 text-white"></i>
                        </span>
                    </div>
                    <div class="stat-value text-white" id="dashboard-total-berita"><span class="spinner-border spinner-border-sm text-light" aria-label="Memuat"></span></div>
                    <div class="small mt-1" style="color: rgba(255,255,255,0.85); font-size: 0.75rem;">Total berita terkelola</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl">
                <div class="card card-custom p-3 p-lg-4 h-100 text-white border-0 shadow-sm"
                    style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="color: rgba(255,255,255,0.9); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Video</span>
                        <span style="background: rgba(255,255,255,0.2); width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <i class="bi bi-play-circle-fill fs-6 text-white"></i>
                        </span>
                    </div>
                    <div class="stat-value text-white" id="dashboard-total-video"><span class="spinner-border spinner-border-sm text-light" aria-label="Memuat"></span></div>
                    <div class="small mt-1" style="color: rgba(255,255,255,0.85); font-size: 0.75rem;">Total video terkelola</div>
                </div>
            </div>
        </div>
        <div class="text-danger small mt-2" id="dashboard-summary-status" role="status" aria-live="polite"></div>
    </div>

    <div class="card card-custom p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0 text-dark">Pengaduan per Bulan</h6>
            <span class="badge bg-light text-muted border">Tahun {{ $year }}</span>
        </div>
        <div style="height: 300px; position: relative;">
            <canvas id="dashboardComplaintsChart" role="img" aria-label="Jumlah pengaduan per bulan tahun berjalan"></canvas>
        </div>
        <div class="text-muted small mt-2" id="dashboardComplaintsStatus" aria-live="polite"></div>
    </div>

    <section class="mb-4" aria-labelledby="visitor-overview-title">
        <h2 id="visitor-overview-title" class="h5 fw-bold mb-3">Overview Pengunjung Website</h2>
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-4">
                <div class="card card-custom p-3 p-lg-4 h-100 text-white border-0 shadow-sm"
                    style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="color: rgba(255,255,255,0.9); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Hari Ini</span>
                        <span style="background: rgba(255,255,255,0.2); width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <i class="bi bi-person-check-fill fs-5 text-white"></i>
                        </span>
                    </div>
                    <div class="stat-value text-white" id="visitor-today"><span class="spinner-border spinner-border-sm text-light" aria-label="Memuat"></span></div>
                    <div class="small mt-1" style="color: rgba(255,255,255,0.85); font-size: 0.8rem;">Pengunjung unik per IP dan browser</div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="card card-custom p-3 p-lg-4 h-100 text-white border-0 shadow-sm"
                    style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="color: rgba(255,255,255,0.9); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Bulan Ini</span>
                        <span style="background: rgba(255,255,255,0.2); width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <i class="bi bi-graph-up-arrow fs-5 text-white"></i>
                        </span>
                    </div>
                    <div class="stat-value text-white" id="visitor-month"><span class="spinner-border spinner-border-sm text-light" aria-label="Memuat"></span></div>
                    <div class="small mt-1" style="color: rgba(255,255,255,0.85); font-size: 0.8rem;">Akumulasi catatan harian bulan ini</div>
                </div>
            </div>
            <div class="col-12 col-sm-4">
                <div class="card card-custom p-3 p-lg-4 h-100 text-white border-0 shadow-sm"
                    style="background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="color: rgba(255,255,255,0.9); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">Tahun Ini</span>
                        <span style="background: rgba(255,255,255,0.2); width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <i class="bi bi-calendar-range-fill fs-5 text-white"></i>
                        </span>
                    </div>
                    <div class="stat-value text-white" id="visitor-year"><span class="spinner-border spinner-border-sm text-light" aria-label="Memuat"></span></div>
                    <div class="small mt-1" style="color: rgba(255,255,255,0.85); font-size: 0.8rem;">Akumulasi catatan harian tahun ini</div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12 col-lg-8">
                <div class="card card-custom overflow-hidden h-100">
                    <div class="p-3 p-md-4 border-bottom">
                        <h3 class="h6 fw-bold mb-1">Peta Sebaran Pengunjung</h3>
                        <p class="text-muted small mb-0">Lokasi berupa perkiraan. Titik hanya muncul untuk catatan yang memiliki koordinat.</p>
                    </div>
                    <div id="visitorMap" role="application" aria-label="Peta sebaran lokasi pengunjung website"></div>
                    <div class="p-3 text-muted small" id="visitorMapStatus" role="status" aria-live="polite">
                        Memuat data lokasi pengunjung...
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card card-custom p-3 p-md-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <h3 class="h6 fw-bold mb-1">Browser Pengunjung</h3>
                            <p class="text-muted small mb-0">Statistik akses bulan ini</p>
                        </div>
                        <span class="badge bg-light text-muted border">Bulan Ini</span>
                    </div>

                    <div id="dashboard-browser-list" class="d-flex flex-column gap-2">
                        <div class="text-muted small"><span class="spinner-border spinner-border-sm text-success me-1"></span> Memuat statistik browser...</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const dashboardText = '#64748b';
        const dashboardGrid = 'rgba(148, 163, 184, .18)';
        const dashboardComplaintApi = @json($complaintApiUrl);
        const dashboardSummary = document.getElementById('dashboard-summary');

        async function loadMonthlyComplaints() {
            const status = document.getElementById('dashboardComplaintsStatus');
            try {
                const response = await fetch(dashboardComplaintApi, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error(`API pengaduan gagal (${response.status}).`);
                const result = await response.json();
                if (!result.success) throw new Error('Data pengaduan tidak tersedia.');

                new Chart(document.getElementById('dashboardComplaintsChart'), {
                    type: 'bar',
                    data: {
                        labels: result.labels,
                        datasets: [{ label: `Pengaduan ${result.year}`, data: result.values, backgroundColor: 'rgba(36, 123, 160, .78)', borderRadius: 5 }]
                    },
                    options: {
                        maintainAspectRatio: false,
                        scales: {
                            x: { ticks: { color: dashboardText }, grid: { display: false } },
                            y: { beginAtZero: true, ticks: { precision: 0, color: dashboardText }, grid: { color: dashboardGrid } }
                        },
                        plugins: { legend: { display: false } }
                    }
                });
                status.textContent = `Total pengaduan tahun ${result.year}: ${Number(result.total).toLocaleString('id-ID')}.`;
            } catch (error) {
                status.textContent = 'Data pengaduan bulanan tidak dapat dimuat.';
                console.error('Gagal memuat data pengaduan bulanan:', error);
            }
        }

        loadMonthlyComplaints();

        const visitorMapElement = document.getElementById('visitorMap');
        function renderVisitorMap(visitorMarkers) {
            const mapStatus = document.getElementById('visitorMapStatus');
            if (!visitorMapElement || !window.L) {
                mapStatus.textContent = 'Peta tidak dapat dimuat. Muat ulang halaman untuk mencoba kembali.';
                return;
            }

            const map = L.map(visitorMapElement).setView([0.5, 101.4], 6);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                maxZoom: 18
            }).addTo(map);

            const bounds = [];
            visitorMarkers.forEach(marker => {
                const latitude = Number(marker.lat);
                const longitude = Number(marker.lng);
                if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) return;

                const popup = document.createElement('div');
                const place = document.createElement('strong');
                place.textContent = marker.city || 'Lokasi tidak diketahui';
                popup.appendChild(place);
                const region = document.createElement('div');
                region.textContent = [marker.region, marker.country].filter(Boolean).join(', ');
                popup.appendChild(region);
                const count = document.createElement('div');
                count.textContent = `${Number(marker.total).toLocaleString('id-ID')} kunjungan`;
                popup.appendChild(count);

                L.marker([latitude, longitude]).addTo(map).bindPopup(popup);
                bounds.push([latitude, longitude]);
            });

            if (bounds.length > 0) {
                map.fitBounds(bounds, { padding: [24, 24] });
                mapStatus.remove();
            } else {
                mapStatus.textContent = 'Belum ada koordinat lokasi pada data pengunjung. IP tetap tercatat, tetapi koordinat memerlukan sumber GeoIP lokal.';
            }
            setTimeout(() => map.invalidateSize(), 0);
        }

        async function loadDashboardSummary() {
            const status = document.getElementById('dashboard-summary-status');
            try {
                const response = await fetch(dashboardSummary.dataset.apiUrl, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error(`Ringkasan dashboard gagal dimuat (${response.status}).`);
                const result = await response.json();

                const formatNumber = value => Number(value).toLocaleString('id-ID');
                const formatScore = value => value === null ? '-' : Number(value).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                document.getElementById('dashboard-total-survei').textContent = formatNumber(result.totalSurvei);
                document.getElementById('dashboard-total-berita').textContent = formatNumber(result.totalBerita);
                document.getElementById('dashboard-total-video').textContent = formatNumber(result.totalVideo);
                document.getElementById('dashboard-ikm-value').textContent = formatScore(result.ikmValue);
                document.getElementById('dashboard-sak-value').textContent = formatScore(result.sakValue);
                document.getElementById('dashboard-ikm-quality').textContent = result.ikmQuality
                    ? `Mutu ${result.ikmQuality.mutu} — ${result.ikmQuality.kinerja}`
                    : 'Belum ada jawaban SKM';
                document.getElementById('dashboard-sak-quality').textContent = result.sakQuality
                    ? `Mutu ${result.sakQuality.mutu} — ${result.sakQuality.kinerja}`
                    : 'Belum ada jawaban SAK';
                document.getElementById('visitor-today').textContent = formatNumber(result.visitorToday);
                document.getElementById('visitor-month').textContent = formatNumber(result.visitorMonth);
                document.getElementById('visitor-year').textContent = formatNumber(result.visitorYear);
                renderVisitorMap(result.visitorMapMarkers);
                renderVisitorBrowsers(result.visitorBrowsers);
            } catch (error) {
                status.textContent = 'Data ringkasan dashboard dan pengunjung gagal dimuat. Muat ulang halaman untuk mencoba kembali.';
                [
                    'dashboard-total-survei', 'dashboard-total-berita', 'dashboard-total-video',
                    'dashboard-ikm-value', 'dashboard-sak-value', 'visitor-today', 'visitor-month', 'visitor-year'
                ].forEach(id => { document.getElementById(id).textContent = '—'; });
                document.getElementById('dashboard-ikm-quality').textContent = 'Nilai SKM tidak tersedia.';
                document.getElementById('dashboard-sak-quality').textContent = 'Nilai SAK tidak tersedia.';
                document.getElementById('visitorMapStatus').textContent = 'Lokasi pengunjung tidak dapat dimuat.';
                const browserList = document.getElementById('dashboard-browser-list');
                if (browserList) browserList.innerHTML = '<div class="text-muted small">Data browser tidak dapat dimuat.</div>';
                console.error('Gagal memuat ringkasan dashboard:', error);
            } finally {
                dashboardSummary.removeAttribute('aria-busy');
            }
        }

        function renderVisitorBrowsers(browsers) {
            const container = document.getElementById('dashboard-browser-list');
            if (!container) return;
            if (!Array.isArray(browsers) || browsers.length === 0) {
                container.innerHTML = '<div class="text-muted small">Belum ada data browser pengunjung.</div>';
                return;
            }

            const browserIcon = name => "{{ asset('images/browsers') }}/" + name + '.png';
            const metaMap = {
                'Google Chrome': { icon: browserIcon('chrome'), color: '#16a34a', bg: 'rgba(22, 163, 74, 0.12)', label: 'Chrome' },
                'Safari': { icon: browserIcon('safari'), color: '#0284c7', bg: 'rgba(2, 132, 199, 0.12)', label: 'Safari' },
                'Microsoft Edge': { icon: browserIcon('edge'), color: '#2563eb', bg: 'rgba(37, 99, 235, 0.12)', label: 'Edge' },
                'Mozilla Firefox': { icon: browserIcon('firefox'), color: '#ea580c', bg: 'rgba(234, 88, 12, 0.12)', label: 'Firefox' },
                'Opera': { icon: browserIcon('opera'), color: '#dc2626', bg: 'rgba(220, 38, 38, 0.12)', label: 'Opera' },
                'Internet Explorer': { icon: browserIcon('ie'), color: '#0078d7', bg: 'rgba(0, 120, 215, 0.12)', label: 'Internet Explorer' },
            };
            const defaultMeta = { icon: browserIcon('other'), color: '#64748b', bg: 'rgba(100, 116, 139, 0.12)', label: 'Lainnya' };

            const totalCount = browsers.reduce((sum, b) => sum + (Number(b.total) || 0), 0);
            const formatNumber = value => Number(value).toLocaleString('id-ID');

            let html = '';
            browsers.forEach(item => {
                const meta = metaMap[item.browser] || { ...defaultMeta, label: item.browser };
                const count = Number(item.total) || 0;
                const percentage = totalCount > 0 ? Math.round((count / totalCount) * 100) : 0;

                html += `
                    <div class="p-2 px-3 rounded-3 border bg-light bg-opacity-50">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-flex align-items-center justify-content-center rounded-2" style="width: 28px; height: 28px; background: ${meta.bg};">
                                    <img src="${meta.icon}" alt="" width="18" height="18" style="object-fit: contain;">
                                </span>
                                <span class="fw-semibold text-dark small">${meta.label}</span>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-dark small">${formatNumber(count)}</span>
                                <span class="text-muted small ms-1">(${percentage}%)</span>
                            </div>
                        </div>
                        <div class="progress" style="height: 5px; border-radius: 4px; background-color: rgba(0,0,0,0.06);">
                            <div class="progress-bar" style="width: ${percentage}%; background-color: ${meta.color}; border-radius: 4px;" role="progressbar" aria-valuenow="${percentage}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        loadDashboardSummary();
    </script>
@endpush
