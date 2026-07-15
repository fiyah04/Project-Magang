<div id="tab-analitik" class="dashboard-container">
    <div class="page-header">
        <div>
            <h1>Analitik Konten Mendalam</h1>
            <p>Pantau performa konten digital Anda di seluruh platform secara real-time.</p>
        </div>
        <div class="filters">
            <select class="filter-select dark"><option>Semua</option></select>
            <select class="filter-select"><option>Harian</option></select>
            <select class="filter-select"><option>Bulanan</option></select>
            <select class="filter-select"><option>Tahunan</option></select>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-title" style="margin:0; font-size: 0.85rem; color: #1e293b;">TOTAL VIEWS</div>
                <div class="stat-icon" style="background:#f1f5f9; color:#64748b; width: 32px; height: 32px;"><i class="ph-fill ph-eye"></i></div>
            </div>
            <div class="stat-value">{{ number_format($metrics->sum('views')) }}</div>
            <div class="stat-trend" style="margin-top:0.5rem; font-size: 0.75rem;"><i class="ph-bold ph-minus"></i> 0%</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-title" style="margin:0; font-size: 0.85rem; color: #1e293b;">TOTAL LIKES</div>
                <div class="stat-icon" style="background:#eef2ff; color:var(--primary); width: 32px; height: 32px;"><i class="ph-fill ph-heart"></i></div>
            </div>
            <div class="stat-value">{{ number_format($metrics->sum('likes')) }}</div>
            <div class="stat-trend" style="margin-top:0.5rem; font-size: 0.75rem;"><i class="ph-bold ph-minus"></i> 0%</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-title" style="margin:0; font-size: 0.85rem; color: #1e293b;">COMMENTS</div>
                <div class="stat-icon" style="background:#f1f5f9; color:#64748b; width: 32px; height: 32px;"><i class="ph-fill ph-chat-teardrop"></i></div>
            </div>
            <div class="stat-value">{{ number_format($metrics->sum('comments')) }}</div>
            <div class="stat-trend" style="margin-top:0.5rem; font-size: 0.75rem;"><i class="ph-bold ph-minus"></i> 0%</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-title" style="margin:0; font-size: 0.85rem; color: #1e293b;">TOTAL INTERACTIONS</div>
                <div class="stat-icon" style="background:#f1f5f9; color:#64748b; width: 32px; height: 32px;"><i class="ph-fill ph-share-network"></i></div>
            </div>
            <div class="stat-value">{{ number_format($metrics->sum('interactions')) }}</div>
            <div class="stat-trend" style="margin-top:0.5rem; font-size: 0.75rem;"><i class="ph-bold ph-minus"></i> 0%</div>
        </div>
    </div>

    <div class="grid-2-1">
        <div class="card" style="height: 100%;">
            <div class="card-title">
                Perkembangan Performa Konten
                <span style="font-size: 0.75rem; font-weight: normal; background: #f1f5f9; padding: 4px 8px; border-radius: 4px;">7 Hari Terakhir</span>
            </div>
            <div class="chart-placeholder" style="background: transparent; height: 250px;">
                <p>Line Chart Area</p>
            </div>
        </div>
        
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <div class="card">
                <div class="card-title" style="margin-bottom: 1rem;">Jenis Konten</div>
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <div style="width: 100px; height: 100px; border-radius: 50%; border: 12px solid #298267; border-top-color: #2646c5; border-right-color: #94a3b8; display: flex; align-items: center; justify-content: center; font-weight: 600;">Mix</div>
                    <div style="flex:1; font-size: 0.85rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;"><span style="display:flex; align-items:center; gap:4px;"><div style="width:8px;height:8px;border-radius:50%;background:#298267;"></div> Video</span> <b>52%</b></div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;"><span style="display:flex; align-items:center; gap:4px;"><div style="width:8px;height:8px;border-radius:50%;background:#2646c5;"></div> Reels</span> <b>25%</b></div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;"><span style="display:flex; align-items:center; gap:4px;"><div style="width:8px;height:8px;border-radius:50%;background:#94a3b8;"></div> Image</span> <b>18%</b></div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-title" style="margin-bottom: 1rem;">Platform</div>
                <div style="font-size: 0.85rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;"><span>Instagram</span> <b>42%</b></div>
                    <div style="width: 100%; height: 6px; background: #e2e8f0; border-radius: 4px; margin-bottom: 1rem;"><div style="width: 42%; height: 100%; background: #0f172a; border-radius: 4px;"></div></div>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;"><span>TikTok</span> <b>38%</b></div>
                    <div style="width: 100%; height: 6px; background: #e2e8f0; border-radius: 4px; margin-bottom: 1rem;"><div style="width: 38%; height: 100%; background: #298267; border-radius: 4px;"></div></div>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;"><span>LinkedIn</span> <b>20%</b></div>
                    <div style="width: 100%; height: 6px; background: #e2e8f0; border-radius: 4px; margin-bottom: 1rem;"><div style="width: 20%; height: 100%; background: #94a3b8; border-radius: 4px;"></div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card" style="padding: 0;">
        <div class="card-title" style="padding: 1.5rem; margin-bottom: 0; border-bottom: 1px solid var(--border);">
            Top Performing Post
            <span style="font-size: 0.85rem; font-weight: normal; color: var(--text-gray); cursor: pointer;">Lihat Semua</span>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Konten</th>
                    <th>Platform</th>
                    <th>Views</th>
                    <th>Engagement Rate</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($metrics->sortByDesc('views')->take(3) as $metric)
                <tr>
                    <td style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 48px; height: 48px; border-radius: 6px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: #64748b;">
                            <i class="ph-fill ph-image"></i>
                        </div>
                        <div>
                            <h4 style="font-size: 0.9rem; margin-bottom: 2px;">{{ $metric->title ?: 'Konten ' . ucfirst($metric->platform) }}</h4>
                            <span style="font-size: 0.75rem; color: var(--text-gray);">Diposting: {{ \Carbon\Carbon::parse($metric->publish_date)->format('d M Y') }}</span>
                        </div>
                    </td>
                    <td><i class="ph ph-{{ $metric->platform }}-logo"></i> {{ ucfirst($metric->platform) }}</td>
                    <td style="font-weight: 600;">{{ number_format($metric->views) }}</td>
                    <td class="trend-up" style="font-weight: 600;"><i class="ph-bold ph-minus"></i> -</td>
                    <td><span class="badge badge-stable">NEW</span></td>
                    <td><button class="icon-btn"><i class="ph ph-dots-three"></i></button></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada data konten.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
