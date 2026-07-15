<div id="tab-ringkasan" class="dashboard-container active">
    <div class="page-header">
        <div>
            <h1>Ringkasan Performa</h1>
            <p>Pantau perkembangan metrik utama kampanye pemasaran Anda secara real-time.</p>
        </div>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon"><i class="ph-fill ph-users-three"></i></div>
                <div class="stat-trend"><i class="ph-bold ph-minus"></i> 0%</div>
            </div>
            <div class="stat-title">Pertumbuhan Followers</div>
            <div class="stat-value">{{ number_format($metrics->sum('subscribers')) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon"><i class="ph-fill ph-chart-bar"></i></div>
                <div class="stat-trend"><i class="ph-bold ph-minus"></i> 0%</div>
            </div>
            <div class="stat-title">Engagement Rate</div>
            <div class="stat-value">{{ $metrics->sum('views') > 0 ? number_format((($metrics->sum('interactions') + $metrics->sum('likes') + $metrics->sum('comments')) / $metrics->sum('views')) * 100, 2) : '0' }}%</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon"><i class="ph-fill ph-share-network"></i></div>
                <div class="stat-trend"><i class="ph-bold ph-minus"></i> 0%</div>
            </div>
            <div class="stat-title">Total Reach</div>
            <div class="stat-value">{{ number_format($metrics->sum('views')) }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon"><i class="ph-fill ph-eye"></i></div>
                <div class="stat-trend"><i class="ph-bold ph-minus"></i> 0%</div>
            </div>
            <div class="stat-title">Total Impressions</div>
            <div class="stat-value">{{ number_format($metrics->sum('views')) }}</div>
        </div>
    </div>
    
    <div class="grid-2-1">
        <div class="card">
            <div class="card-title">
                Grafik Tren Performa
                <div style="font-size: 0.85rem; font-weight: normal; display: flex; gap: 1rem;">
                    <span style="display: flex; align-items: center; gap: 0.25rem;"><div style="width: 10px; height: 10px; border-radius: 50%; background: #0f172a;"></div> Followers</span>
                    <span style="display: flex; align-items: center; gap: 0.25rem;"><div style="width: 10px; height: 10px; border-radius: 50%; background: #10b981;"></div> Reach</span>
                </div>
            </div>
            <div class="chart-placeholder">
                <div class="chart-line"></div>
                <p>Chart Data Visualization</p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-title">Ringkasan Konten Terbaru</div>
            <div class="content-list">
                @forelse($metrics->take(3) as $metric)
                <div class="content-item">
                    <div class="content-img" style="display: flex; align-items: center; justify-content: center; background: #e2e8f0; color: #64748b; font-size: 1.5rem;">
                        @if($metric->platform == 'facebook') <i class="ph-fill ph-facebook-logo"></i>
                        @elseif($metric->platform == 'instagram') <i class="ph-fill ph-instagram-logo"></i>
                        @elseif($metric->platform == 'tiktok') <i class="ph-fill ph-tiktok-logo"></i>
                        @elseif($metric->platform == 'youtube') <i class="ph-fill ph-youtube-logo"></i>
                        @endif
                    </div>
                    <div class="content-info">
                        <h4>{{ $metric->title ?: 'Konten ' . ucfirst($metric->platform) }}</h4>
                        <div class="content-meta">
                            <span><i class="ph ph-eye"></i> {{ number_format($metric->views) }}</span>
                            <span><i class="ph ph-chat-teardrop"></i> {{ number_format($metric->interactions + $metric->comments) }}</span>
                        </div>
                    </div>
                    <div class="content-trend" style="color: #64748b;">Baru</div>
                </div>
                @empty
                <div style="text-align: center; color: #64748b; padding: 1.5rem;">Belum ada konten masuk.</div>
                @endforelse
            </div>
            <button class="btn btn-block">Lihat Semua Konten</button>
        </div>
    </div>
    
    <div class="insight-box">
        <div class="insight-main">
            <h3><i class="ph-fill ph-sparkle"></i> Insight Singkat</h3>
            <p>Berdasarkan analisis performa seminggu terakhir, kami menyarankan beberapa penyesuaian untuk meningkatkan efektivitas kampanye Anda.</p>
        </div>
        <div class="insight-item">
            <h4><i class="ph-bold ph-clock"></i> Waktu Posting Terbaik</h4>
            <p>Engagement naik 10% saat posting di jam 7 malam.</p>
        </div>
        <div class="insight-item">
            <h4><i class="ph-bold ph-video-camera"></i> Format Konten</h4>
            <p>Reels mendapatkan reach 3x lebih besar dari static post.</p>
        </div>
    </div>
</div>
