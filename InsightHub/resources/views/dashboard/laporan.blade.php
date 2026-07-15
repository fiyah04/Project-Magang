<div id="tab-laporan" class="dashboard-container">
    <div class="page-header" style="align-items: flex-start;">
        <div>
            <h1>Laporan Performa Terstruktur</h1>
            <p style="margin-bottom: 1.5rem;">Pantau efisiensi kampanye pemasaran Anda secara real-time.</p>
            <div class="filters">
                <select class="filter-select"><option>Semua</option></select>
                <select class="filter-select"><option>Harian</option></select>
                <select class="filter-select"><option>Bulanan</option></select>
                <select class="filter-select"><option>Tahunan</option></select>
            </div>
        </div>
        <div class="topbar-actions">
            <button class="btn"><i class="ph ph-file-pdf"></i> Export PDF</button>
            <button class="btn btn-primary" style="background: var(--sidebar-bg);"><i class="ph ph-file-xls"></i> Export Excel</button>
        </div>
    </div>

    <div class="grid-2-1">
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
            <div class="stat-card" style="position: relative; overflow: hidden;">
                <div class="stat-header" style="margin-bottom: 2rem;">
                    <div class="stat-icon" style="background:#ccfbf1; color:#0f766e;"><i class="ph-bold ph-trend-up"></i></div>
                    <div class="stat-trend trend-up" style="background:#dcfce7; padding:2px 8px; border-radius:12px; font-size:0.7rem;">+12.4%</div>
                </div>
                <div class="stat-title" style="text-transform: none; font-size: 0.85rem;">Total Impresi</div>
                <div class="stat-value" style="font-size: 1.75rem;">1.2M</div>
                <div style="position:absolute; bottom:0; left:1.5rem; width:calc(100% - 3rem); height:4px; background:#10b981; border-radius:4px 4px 0 0;"></div>
            </div>
            <div class="stat-card" style="position: relative; overflow: hidden;">
                <div class="stat-header" style="margin-bottom: 2rem;">
                    <div class="stat-icon" style="background:#e0e7ff; color:#4338ca;"><i class="ph-bold ph-cursor-click"></i></div>
                    <div class="stat-trend trend-up" style="background:#dcfce7; padding:2px 8px; border-radius:12px; font-size:0.7rem;">+8.2%</div>
                </div>
                <div class="stat-title" style="text-transform: none; font-size: 0.85rem;">Total Klik</div>
                <div class="stat-value" style="font-size: 1.75rem;">45.8K</div>
                <div style="position:absolute; bottom:0; left:1.5rem; width:calc(100% - 3rem); height:4px; background:#4338ca; border-radius:4px 4px 0 0;"></div>
            </div>
            <div class="stat-card" style="position: relative; overflow: hidden;">
                <div class="stat-header" style="margin-bottom: 2rem;">
                    <div class="stat-icon" style="background:#ffedd5; color:#c2410c;"><i class="ph-bold ph-money"></i></div>
                    <div class="stat-trend trend-down" style="background:#fee2e2; padding:2px 8px; border-radius:12px; font-size:0.7rem; color:#b91c1c;">-2.1%</div>
                </div>
                <div class="stat-title" style="text-transform: none; font-size: 0.85rem;">CPA Rata-rata</div>
                <div class="stat-value" style="font-size: 1.75rem;">Rp 4.2k</div>
                <div style="position:absolute; bottom:0; left:1.5rem; width:calc(100% - 3rem); height:4px; background:#f97316; border-radius:4px 4px 0 0;"></div>
            </div>
        </div>
        
        <div class="insight-box" style="display: flex; flex-direction: column; gap: 1rem; padding: 1.5rem; justify-content: center;">
            <h3 style="font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;"><i class="ph-fill ph-sparkle"></i> Insight AI</h3>
            <p style="font-size: 0.85rem; color: #cbd5e1; line-height: 1.6;">Performa kampanye 'Summer Sale' menunjukkan peningkatan CTR sebesar 15% di segmen usia 18-24 tahun.</p>
            <a href="#" style="color: #38bdf8; font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; gap: 0.25rem; text-decoration: none; margin-top: 0.5rem;">Lihat Rekomendasi <i class="ph-bold ph-arrow-right"></i></a>
        </div>
    </div>

    <div class="card" style="padding: 0;">
        <div class="card-title" style="padding: 1.5rem; margin-bottom: 0; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between;">
            Rekap Performa Pemasaran
            <div style="display: flex; gap: 0.5rem;">
                <button class="icon-btn" style="border: 1px solid var(--border); border-radius: 6px; padding: 4px 8px;"><i class="ph ph-funnel"></i></button>
                <button class="icon-btn" style="border: 1px solid var(--border); border-radius: 6px; padding: 4px 8px;"><i class="ph ph-download-simple"></i></button>
            </div>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Kampanye</th>
                    <th>Status</th>
                    <th>Budget</th>
                    <th>Reach</th>
                    <th>Konversi</th>
                    <th>ROI</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; border-radius: 8px; background: #ccfbf1; color: #0f766e; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;"><i class="ph-fill ph-megaphone"></i></div>
                        <div>
                            <h4 style="font-size: 0.9rem; margin-bottom: 2px;">Summer Sale 2024</h4>
                            <span style="font-size: 0.75rem; color: var(--text-gray);">Social Media Ads</span>
                        </div>
                    </td>
                    <td><span class="badge badge-active">Aktif</span></td>
                    <td>Rp 12,500,000</td>
                    <td>450,230</td>
                    <td>1,240</td>
                    <td class="trend-up" style="font-weight: 600;">3.4x</td>
                </tr>
                <tr>
                    <td style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; border-radius: 8px; background: #e2e8f0; color: #334155; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;"><i class="ph-fill ph-magnifying-glass"></i></div>
                        <div>
                            <h4 style="font-size: 0.9rem; margin-bottom: 2px;">Organic SEO Drive</h4>
                            <span style="font-size: 0.75rem; color: var(--text-gray);">Content Strategy</span>
                        </div>
                    </td>
                    <td><span class="badge badge-paused">Paused</span></td>
                    <td>Rp 5,000,000</td>
                    <td>120,400</td>
                    <td>420</td>
                    <td class="trend-up" style="font-weight: 600; color: #10b981;">1.8x</td>
                </tr>
                <tr>
                    <td style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; border-radius: 8px; background: #ffedd5; color: #c2410c; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;"><i class="ph-fill ph-at"></i></div>
                        <div>
                            <h4 style="font-size: 0.9rem; margin-bottom: 2px;">Retargeting Email</h4>
                            <span style="font-size: 0.75rem; color: var(--text-gray);">Automated Campaign</span>
                        </div>
                    </td>
                    <td><span class="badge badge-active">Aktif</span></td>
                    <td>Rp 2,200,000</td>
                    <td>45,000</td>
                    <td>890</td>
                    <td class="trend-up" style="font-weight: 600;">4.2x</td>
                </tr>
                <tr>
                    <td style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 40px; height: 40px; border-radius: 8px; background: #fee2e2; color: #b91c1c; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;"><i class="ph-fill ph-video-camera"></i></div>
                        <div>
                            <h4 style="font-size: 0.9rem; margin-bottom: 2px;">Video Branding Y2</h4>
                            <span style="font-size: 0.75rem; color: var(--text-gray);">YouTube Ads</span>
                        </div>
                    </td>
                    <td><span class="badge badge-failed">Failed</span></td>
                    <td>Rp 18,000,000</td>
                    <td>890,000</td>
                    <td>110</td>
                    <td class="trend-down" style="font-weight: 600;">0.4x</td>
                </tr>
            </tbody>
        </table>
        <div style="padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border); font-size: 0.85rem; color: var(--text-gray);">
            Menampilkan 4 dari 24 Kampanye
            <div style="display: flex; gap: 0.5rem;">
                <button class="btn" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">Prev</button>
                <button class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.75rem; background: var(--sidebar-bg);">1</button>
                <button class="btn" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">2</button>
                <button class="btn" style="padding: 0.25rem 0.75rem; font-size: 0.75rem;">Next</button>
            </div>
        </div>
    </div>
</div>
