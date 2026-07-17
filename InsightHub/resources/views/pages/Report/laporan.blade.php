<div id="tab-laporan" class="dashboard-container">

    {{-- ============================================================
         FILTER & EXPORT PANEL
    ============================================================ --}}
    <form method="GET" action="{{ route('dashboard') }}" id="laporanFilterForm">
        <input type="hidden" name="tab" value="laporan">
        <input type="hidden" name="lap_sort" value="{{ $lapFilters['sort'] }}">
        <input type="hidden" name="lap_dir" value="{{ $lapFilters['dir'] }}">

        <div class="page-header" style="flex-wrap: wrap; gap: 1.5rem; align-items: flex-start; border-bottom: 1px solid var(--border); padding-bottom: 1.5rem; margin-bottom: 2rem;">
            <div>
                <h1>Pusat Rekap Data</h1>
                <p>Pantau, cari, dan ekspor seluruh data performa konten secara terperinci.</p>
            </div>

            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; flex: 1; justify-content: flex-end;">
                <!-- Tombol Export Excel -->
                <a href="{{ route('dashboard.export.excel', request()->all()) }}" class="btn btn-primary" style="background: #10b981; border-color: #10b981; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="ph-bold ph-file-xls"></i> Export Excel
                </a>
                
                <!-- Tombol Export PDF -->
                <a href="{{ route('dashboard.export.pdf', request()->all()) }}" class="btn" style="background: #ef4444; color: white; border-color: #ef4444; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="ph-bold ph-file-pdf"></i> Export PDF
                </a>
            </div>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-end; margin-bottom: 1.5rem;">
            {{-- Filter Platform --}}
            <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                <label style="font-size: 0.78rem; font-weight: 600; color: #475569; text-transform: uppercase;">Platform</label>
                <select name="lap_platform" class="filter-select dark" style="min-width: 150px;">
                    <option value="all"      {{ ($lapFilters['platform'] ?? 'all') === 'all'       ? 'selected' : '' }}>Semua Platform</option>
                    <option value="instagram" {{ ($lapFilters['platform'] ?? '') === 'instagram'   ? 'selected' : '' }}>Instagram</option>
                    <option value="tiktok"    {{ ($lapFilters['platform'] ?? '') === 'tiktok'      ? 'selected' : '' }}>TikTok</option>
                    <option value="facebook"  {{ ($lapFilters['platform'] ?? '') === 'facebook'    ? 'selected' : '' }}>Facebook</option>
                    <option value="yt-live"   {{ ($lapFilters['platform'] ?? '') === 'yt-live'     ? 'selected' : '' }}>YouTube Live</option>
                    <option value="yt-video"  {{ ($lapFilters['platform'] ?? '') === 'yt-video'    ? 'selected' : '' }}>YouTube Video</option>
                    <option value="yt-shorts" {{ ($lapFilters['platform'] ?? '') === 'yt-shorts'   ? 'selected' : '' }}>YouTube Shorts</option>
                </select>
            </div>

            {{-- Filter Jenis Periode --}}
            <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                <label style="font-size: 0.78rem; font-weight: 600; color: #475569; text-transform: uppercase;">Periode</label>
                <select name="lap_periode_type" id="lapPeriodeType" class="filter-select" onchange="showLapPeriodeInput(this.value)" style="min-width: 140px;">
                    <option value=""       {{ ($lapFilters['periode_type'] ?? '') === ''      ? 'selected' : '' }}>Semua Waktu</option>
                    <option value="range"  {{ ($lapFilters['periode_type'] ?? '') === 'range' ? 'selected' : '' }}>Rentang Tanggal</option>
                    <option value="bulan"  {{ ($lapFilters['periode_type'] ?? '') === 'bulan' ? 'selected' : '' }}>Bulan & Tahun</option>
                    <option value="tahun"  {{ ($lapFilters['periode_type'] ?? '') === 'tahun' ? 'selected' : '' }}>Tahun</option>
                </select>
            </div>

            {{-- Input: Rentang Tanggal --}}
            <div id="lap-input-range" style="display: none; gap: 0.5rem; align-items: flex-end; flex-wrap: wrap;">
                <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                    <label style="font-size: 0.78rem; font-weight: 600; color: #475569; text-transform: uppercase;">Dari</label>
                    <input type="date" name="lap_date_start" class="filter-select" value="{{ $lapFilters['date_start'] ?? '' }}">
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                    <label style="font-size: 0.78rem; font-weight: 600; color: #475569; text-transform: uppercase;">Sampai</label>
                    <input type="date" name="lap_date_end" class="filter-select" value="{{ $lapFilters['date_end'] ?? '' }}">
                </div>
            </div>

            {{-- Input: Bulan & Tahun --}}
            <div id="lap-input-bulan" style="display: none; gap: 0.5rem; align-items: flex-end; flex-wrap: wrap;">
                <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                    <label style="font-size: 0.78rem; font-weight: 600; color: #475569; text-transform: uppercase;">Bulan</label>
                    <select name="lap_bulan" class="filter-select">
                        @foreach(['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $num => $nama)
                        <option value="{{ $num }}" {{ ($lapFilters['bulan'] ?? '') === $num ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                    <label style="font-size: 0.78rem; font-weight: 600; color: #475569; text-transform: uppercase;">Tahun</label>
                    <select name="lap_tahun_bulan" class="filter-select">
                        @for($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ ($lapFilters['tahun_bulan'] ?? date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            {{-- Input: Tahun --}}
            <div id="lap-input-tahun" style="display: none;">
                <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                    <label style="font-size: 0.78rem; font-weight: 600; color: #475569; text-transform: uppercase;">Tahun</label>
                    <select name="lap_tahun" class="filter-select">
                        @for($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ ($lapFilters['tahun'] ?? date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            
            {{-- Search Bar --}}
            <div style="display: flex; flex-direction: column; gap: 0.35rem; flex: 1; min-width: 200px;">
                <label style="font-size: 0.78rem; font-weight: 600; color: #475569; text-transform: uppercase;">Pencarian</label>
                <div class="search-bar" style="width: 100%; border: 1px solid var(--border); box-shadow: none;">
                    <i class="ph ph-magnifying-glass"></i>
                    <input type="text" name="lap_search" placeholder="Cari judul konten, platform, kategori..." value="{{ $lapFilters['search'] }}">
                </div>
            </div>

            {{-- Tombol Terapkan --}}
            <button type="submit" class="btn btn-primary" style="height: 38px; display: flex; align-items: center; gap: 0.5rem; white-space: nowrap;">
                <i class="ph-bold ph-funnel"></i> Terapkan Filter
            </button>
            <a href="{{ route('dashboard') }}?tab=laporan" class="btn" style="height: 38px; display: flex; align-items: center; gap: 0.5rem; white-space: nowrap;">
                Reset
            </a>
        </div>
    </form>
    
    {{-- ============================================================
         SUMMARY CARDS
    ============================================================ --}}
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem;">
        <div class="stat-card" style="padding: 1.25rem;">
            <div class="stat-title" style="margin-bottom: 0.5rem; font-size: 0.8rem;">TOTAL KONTEN</div>
            <div class="stat-value" style="font-size: 1.5rem;">{{ number_format($laporanAgg['total_konten']) }}</div>
        </div>
        <div class="stat-card" style="padding: 1.25rem;">
            <div class="stat-title" style="margin-bottom: 0.5rem; font-size: 0.8rem;">TOTAL REACH</div>
            <div class="stat-value" style="font-size: 1.5rem;">{{ number_format($laporanAgg['total_reach']) }}</div>
        </div>
        <div class="stat-card" style="padding: 1.25rem;">
            <div class="stat-title" style="margin-bottom: 0.5rem; font-size: 0.8rem;">TOTAL ENGAGEMENT</div>
            <div class="stat-value" style="font-size: 1.5rem;">{{ number_format($laporanAgg['total_eng']) }}</div>
        </div>
        <div class="stat-card" style="padding: 1.25rem;">
            <div class="stat-title" style="margin-bottom: 0.5rem; font-size: 0.8rem;">AVG ENGAGEMENT RATE</div>
            <div class="stat-value" style="font-size: 1.5rem;">{{ number_format($laporanAgg['avg_er'], 2) }}%</div>
        </div>
    </div>

    {{-- ============================================================
         DATA TABLE
    ============================================================ --}}
    <div class="card" style="padding: 0;">
        <div style="overflow-x: auto;">
            <table class="data-table" style="margin-bottom: 0;">
                <thead>
                    @php
                        // Helper untuk URL sorting
                        $buildSortUrl = function($column) use ($lapFilters) {
                            $dir = ($lapFilters['sort'] === $column && $lapFilters['dir'] === 'asc') ? 'desc' : 'asc';
                            $params = array_merge(request()->all(), ['tab' => 'laporan', 'lap_sort' => $column, 'lap_dir' => $dir]);
                            return route('dashboard', $params);
                        };
                        $sortIcon = function($column) use ($lapFilters) {
                            if ($lapFilters['sort'] !== $column) return '';
                            return $lapFilters['dir'] === 'asc' ? '<i class="ph-bold ph-caret-up"></i>' : '<i class="ph-bold ph-caret-down"></i>';
                        };
                    @endphp
                    <tr>
                        <th style="white-space: nowrap;"><a href="{{ $buildSortUrl('publish_date') }}" style="color: inherit; text-decoration: none;">Tgl Upload {!! $sortIcon('publish_date') !!}</a></th>
                        <th style="white-space: nowrap;"><a href="{{ $buildSortUrl('platform') }}" style="color: inherit; text-decoration: none;">Platform {!! $sortIcon('platform') !!}</a></th>
                        <th style="white-space: nowrap;"><a href="{{ $buildSortUrl('content_type') }}" style="color: inherit; text-decoration: none;">Jenis {!! $sortIcon('content_type') !!}</a></th>
                        <th style="white-space: nowrap;"><a href="{{ $buildSortUrl('category') }}" style="color: inherit; text-decoration: none;">Kategori {!! $sortIcon('category') !!}</a></th>
                        <th style="min-width: 250px;"><a href="{{ $buildSortUrl('title') }}" style="color: inherit; text-decoration: none;">Judul Konten {!! $sortIcon('title') !!}</a></th>
                        <th style="white-space: nowrap;">Link</th>
                        <th style="text-align: right; white-space: nowrap;"><a href="{{ $buildSortUrl('views') }}" style="color: inherit; text-decoration: none;">Reach {!! $sortIcon('views') !!}</a></th>
                        <th style="text-align: right; white-space: nowrap;"><a href="{{ $buildSortUrl('like') }}" style="color: inherit; text-decoration: none;">Likes {!! $sortIcon('like') !!}</a></th>
                        <th style="text-align: right; white-space: nowrap;"><a href="{{ $buildSortUrl('comment') }}" style="color: inherit; text-decoration: none;">Comments {!! $sortIcon('comment') !!}</a></th>
                        <th style="text-align: right; white-space: nowrap;"><a href="{{ $buildSortUrl('share') }}" style="color: inherit; text-decoration: none;">Shares {!! $sortIcon('share') !!}</a></th>
                        <th style="text-align: right; white-space: nowrap;">ER (%)</th>
                        <th style="text-align: right; white-space: nowrap;"><a href="{{ $buildSortUrl('subscribers') }}" style="color: inherit; text-decoration: none;">Followers+ {!! $sortIcon('subscribers') !!}</a></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($metricsLaporan as $row)
                    @php
                        $rowEng = $row->like + $row->comment + $row->share;
                        $rowEr = $row->views > 0 ? round(($rowEng / $row->views) * 100, 2) : 0;
                    @endphp
                    <tr>
                        <td style="white-space: nowrap;">{{ $row->publish_date ? \Carbon\Carbon::parse($row->publish_date)->format('d M Y') : '-' }}</td>
                        <td>
                            <span style="display: flex; align-items: center; gap: 0.35rem; font-weight: 500;">
                                @if(str_contains($row->platform, 'instagram')) <i class="ph-fill ph-instagram-logo" style="color: #e1306c;"></i> 
                                @elseif(str_contains($row->platform, 'tiktok')) <i class="ph-fill ph-tiktok-logo" style="color: #000;"></i> 
                                @elseif(str_contains($row->platform, 'facebook')) <i class="ph-fill ph-facebook-logo" style="color: #1877f2;"></i> 
                                @else <i class="ph-fill ph-youtube-logo" style="color: #ff0000;"></i> @endif
                                {{ ucfirst($row->platform) }}
                            </span>
                        </td>
                        <td>{{ $row->content_type ?: '-' }}</td>
                        <td><span style="background: #f1f5f9; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem;">{{ $row->category ?: '-' }}</span></td>
                        <td>
                            <div style="font-weight: 600; color: #0f172a; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $row->title ?: '-' }}
                            </div>
                        </td>
                        <td>
                            @if($row->url)
                            <a href="{{ $row->url }}" target="_blank" style="color: #3b82f6;"><i class="ph-bold ph-link"></i> Link</a>
                            @else
                            -
                            @endif
                        </td>
                        <td style="text-align: right; font-weight: 600;">{{ number_format($row->views) }}</td>
                        <td style="text-align: right;">{{ number_format($row->like) }}</td>
                        <td style="text-align: right;">{{ number_format($row->comment) }}</td>
                        <td style="text-align: right;">{{ number_format($row->share) }}</td>
                        <td style="text-align: right; font-weight: 600; color: {{ $rowEr >= 3 ? '#10b981' : 'inherit' }}">{{ $rowEr }}%</td>
                        <td style="text-align: right;">{{ number_format($row->subscribers) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" style="text-align: center; padding: 3rem; color: #64748b;">
                            <i class="ph-fill ph-folder-open" style="font-size: 3rem; display: block; margin-bottom: 1rem; color: #cbd5e1;"></i>
                            Tidak ada data yang ditemukan sesuai filter yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        <div style="padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border); font-size: 0.85rem; color: var(--text-gray);">
            <div>
                Menampilkan data <b>{{ $metricsLaporan->firstItem() ?? 0 }}</b> sampai <b>{{ $metricsLaporan->lastItem() ?? 0 }}</b> dari <b>{{ $metricsLaporan->total() }}</b> total data
            </div>
            
            <div style="display: flex; gap: 0.5rem; align-items: center;">
                {{-- Custom Simple Pagination Links --}}
                @if ($metricsLaporan->onFirstPage())
                    <button class="btn" disabled style="padding: 0.25rem 0.75rem; font-size: 0.75rem; opacity: 0.5; cursor: not-allowed;">Prev</button>
                @else
                    <a href="{{ $metricsLaporan->previousPageUrl() }}" class="btn" style="padding: 0.25rem 0.75rem; font-size: 0.75rem; text-decoration: none; color: inherit;">Prev</a>
                @endif
                
                <span style="font-weight: 600; padding: 0 0.5rem;">Halaman {{ $metricsLaporan->currentPage() }} dari {{ $metricsLaporan->lastPage() ?: 1 }}</span>

                @if ($metricsLaporan->hasMorePages())
                    <a href="{{ $metricsLaporan->nextPageUrl() }}" class="btn" style="padding: 0.25rem 0.75rem; font-size: 0.75rem; text-decoration: none; color: inherit;">Next</a>
                @else
                    <button class="btn" disabled style="padding: 0.25rem 0.75rem; font-size: 0.75rem; opacity: 0.5; cursor: not-allowed;">Next</button>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function showLapPeriodeInput(type) {
        ['range', 'bulan', 'tahun'].forEach(function(t) {
            var el = document.getElementById('lap-input-' + t);
            if (el) el.style.display = (t === type) ? 'flex' : 'none';
        });
    }
    
    // Auto show selected periode inputs on load
    (function() {
        var selected = document.getElementById('lapPeriodeType');
        if (selected) showLapPeriodeInput(selected.value);
    })();
</script>
