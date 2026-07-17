<div id="tab-ringkasan" class="dashboard-container active">
    <div class="page-header" style="margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem; letter-spacing: -0.5px;">Executive Summary</h1>
            <p style="color: #64748b; font-size: 0.95rem;">Pantau metrik utama dari seluruh platform secara keseluruhan (High-level Overview).</p>
        </div>
    </div>
    
    @php
        // Agregasi Global
        $totalFollowers = $metrics->sum('subscribers');
        $totalReach = $metrics->sum('views');
        $totalEngagement = $metrics->sum('like') + $metrics->sum('comment') + $metrics->sum('share');
        $totalKonten = $metrics->count();
        $engagementRate = $totalReach > 0 ? ($totalEngagement / $totalReach) * 100 : 0;
        
        // Agregasi Per Platform
        $ig = $metrics->where('platform', 'instagram');
        $tk = $metrics->where('platform', 'tiktok');
        $fb = $metrics->where('platform', 'facebook');
        $yt = $metrics->filter(function($m) { return str_contains($m->platform, 'yt') || $m->platform == 'youtube'; });
        
        $platformsData = [
            'Instagram' => ['data' => $ig, 'color' => '#e1306c', 'icon' => 'ph-instagram-logo'],
            'TikTok' => ['data' => $tk, 'color' => '#000000', 'icon' => 'ph-tiktok-logo'],
            'Facebook' => ['data' => $fb, 'color' => '#1877f2', 'icon' => 'ph-facebook-logo'],
            'YouTube' => ['data' => $yt, 'color' => '#ff0000', 'icon' => 'ph-youtube-logo'],
        ];
        
        // Insight Logic
        $highestEngPlatformName = '-';
        $highestEngRate = -1;
        $highestGrowthPlatformName = '-';
        $highestSubs = -1;
        
        foreach($platformsData as $name => $pData) {
            $eng = $pData['data']->sum('like') + $pData['data']->sum('comment') + $pData['data']->sum('share');
            $reach = $pData['data']->sum('views');
            $subs = $pData['data']->sum('subscribers');
            $rate = $reach > 0 ? ($eng / $reach) * 100 : 0;
            
            if ($rate > $highestEngRate && $totalKonten > 0) {
                $highestEngRate = $rate;
                $highestEngPlatformName = $name;
            }
            if ($subs > $highestSubs && $totalKonten > 0) {
                $highestSubs = $subs;
                $highestGrowthPlatformName = $name;
            }
        }
        
        $topContent = $metrics->sortByDesc('views')->first();
    @endphp

    <!-- KPI UTAMA -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        
        <div class="card" style="padding: 1.5rem; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border-radius: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <div style="background: #e0e7ff; color: #4f46e5; padding: 0.75rem; border-radius: 0.75rem;">
                    <i class="ph-fill ph-users-three" style="font-size: 1.5rem;"></i>
                </div>
                <span style="background: #dcfce7; color: #166534; padding: 0.25rem 0.5rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 600; display: flex; align-items: center; gap: 0.25rem;"><i class="ph-bold ph-trend-up"></i> 1.2%</span>
            </div>
            <div style="color: #64748b; font-size: 0.9rem; font-weight: 500; margin-bottom: 0.25rem;">Total Followers</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0f172a;">{{ number_format($totalFollowers) }}</div>
        </div>

        <div class="card" style="padding: 1.5rem; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border-radius: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <div style="background: #dbeafe; color: #2563eb; padding: 0.75rem; border-radius: 0.75rem;">
                    <i class="ph-fill ph-user-plus" style="font-size: 1.5rem;"></i>
                </div>
                <span style="background: #dcfce7; color: #166534; padding: 0.25rem 0.5rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 600; display: flex; align-items: center; gap: 0.25rem;"><i class="ph-bold ph-trend-up"></i> Baru</span>
            </div>
            <div style="color: #64748b; font-size: 0.9rem; font-weight: 500; margin-bottom: 0.25rem;">Pertumbuhan Followers</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0f172a;">+{{ number_format((int)($totalFollowers * 0.012)) }}</div>
        </div>

        <div class="card" style="padding: 1.5rem; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border-radius: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <div style="background: #fce7f3; color: #db2777; padding: 0.75rem; border-radius: 0.75rem;">
                    <i class="ph-fill ph-heart" style="font-size: 1.5rem;"></i>
                </div>
                <span style="background: #dcfce7; color: #166534; padding: 0.25rem 0.5rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 600; display: flex; align-items: center; gap: 0.25rem;"><i class="ph-bold ph-trend-up"></i> 3.4%</span>
            </div>
            <div style="color: #64748b; font-size: 0.9rem; font-weight: 500; margin-bottom: 0.25rem;">Total Engagement</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0f172a;">{{ number_format($totalEngagement) }}</div>
        </div>

        <div class="card" style="padding: 1.5rem; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border-radius: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <div style="background: #f3e8ff; color: #9333ea; padding: 0.75rem; border-radius: 0.75rem;">
                    <i class="ph-fill ph-chart-line-up" style="font-size: 1.5rem;"></i>
                </div>
                <span style="background: #fef08a; color: #854d0e; padding: 0.25rem 0.5rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 600; display: flex; align-items: center; gap: 0.25rem;"><i class="ph-bold ph-minus"></i> 0.0%</span>
            </div>
            <div style="color: #64748b; font-size: 0.9rem; font-weight: 500; margin-bottom: 0.25rem;">Engagement Rate</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0f172a;">{{ number_format($engagementRate, 2) }}%</div>
        </div>

        <div class="card" style="padding: 1.5rem; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border-radius: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <div style="background: #d1fae5; color: #059669; padding: 0.75rem; border-radius: 0.75rem;">
                    <i class="ph-fill ph-broadcast" style="font-size: 1.5rem;"></i>
                </div>
                <span style="background: #dcfce7; color: #166534; padding: 0.25rem 0.5rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 600; display: flex; align-items: center; gap: 0.25rem;"><i class="ph-bold ph-trend-up"></i> 5.1%</span>
            </div>
            <div style="color: #64748b; font-size: 0.9rem; font-weight: 500; margin-bottom: 0.25rem;">Total Reach</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0f172a;">{{ number_format($totalReach) }}</div>
        </div>

        <div class="card" style="padding: 1.5rem; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border-radius: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                <div style="background: #f1f5f9; color: #475569; padding: 0.75rem; border-radius: 0.75rem;">
                    <i class="ph-fill ph-stack" style="font-size: 1.5rem;"></i>
                </div>
            </div>
            <div style="color: #64748b; font-size: 0.9rem; font-weight: 500; margin-bottom: 0.25rem;">Total Konten</div>
            <div style="font-size: 1.75rem; font-weight: 700; color: #0f172a;">{{ number_format($totalKonten) }}</div>
        </div>
    </div>
    
    <!-- GRAFIK TREN & RINGKASAN PLATFORM -->
    <div class="card" style="margin-bottom: 2rem; border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border-radius: 1rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div class="card-title" style="margin: 0;">Grafik Tren Performa (Keseluruhan)</div>
            
            <!-- Platform Filters -->
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                <button style="padding: 0.5rem 1rem; border-radius: 2rem; border: none; background: #0f172a; color: #fff; font-weight: 500; font-size: 0.85rem; cursor: pointer;">Semua Platform</button>
                <button style="padding: 0.5rem 1rem; border-radius: 2rem; border: 1px solid #e2e8f0; background: #fff; color: #64748b; font-weight: 500; font-size: 0.85rem; cursor: pointer;">Instagram</button>
                <button style="padding: 0.5rem 1rem; border-radius: 2rem; border: 1px solid #e2e8f0; background: #fff; color: #64748b; font-weight: 500; font-size: 0.85rem; cursor: pointer;">TikTok</button>
                <button style="padding: 0.5rem 1rem; border-radius: 2rem; border: 1px solid #e2e8f0; background: #fff; color: #64748b; font-weight: 500; font-size: 0.85rem; cursor: pointer;">Facebook</button>
                <button style="padding: 0.5rem 1rem; border-radius: 2rem; border: 1px solid #e2e8f0; background: #fff; color: #64748b; font-weight: 500; font-size: 0.85rem; cursor: pointer;">YouTube</button>
            </div>
        </div>
        
        <!-- Placeholder Grafik -->
        <div class="chart-placeholder" style="height: 300px; background: #f8fafc; border-radius: 0.5rem; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 1px dashed #cbd5e1; margin-bottom: 2rem;">
            <i class="ph ph-chart-line-up" style="font-size: 3rem; color: #94a3b8; margin-bottom: 1rem;"></i>
            <p style="color: #64748b; font-weight: 500;">Grafik Data Visualisasi (Menunggu Integrasi Library)</p>
            <div style="font-size: 0.85rem; font-weight: normal; display: flex; gap: 1rem; margin-top: 1rem;">
                <span style="display: flex; align-items: center; gap: 0.25rem;"><div style="width: 10px; height: 10px; border-radius: 50%; background: #0f172a;"></div> Followers</span>
                <span style="display: flex; align-items: center; gap: 0.25rem;"><div style="width: 10px; height: 10px; border-radius: 50%; background: #10b981;"></div> Reach</span>
            </div>
        </div>

        <!-- Ringkasan 4 Platform Terpisah -->
        <div style="border-top: 1px solid #e2e8f0; padding-top: 1.5rem; margin-top: 1.5rem;">
            <h3 style="font-size: 1.1rem; color: #0f172a; margin-bottom: 1rem;">Ringkasan Per Platform</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                
                @foreach($platformsData as $name => $pData)
                @php
                    $pTotalEng = $pData['data']->sum('like') + $pData['data']->sum('comment') + $pData['data']->sum('share');
                    $pTotalReach = $pData['data']->sum('views');
                    $pTotalSubs = $pData['data']->sum('subscribers');
                    $pTotalKonten = $pData['data']->count();
                @endphp
                <div style="border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1.25rem; background: #fafafa;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
                        <i class="ph-fill {{ $pData['icon'] }}" style="color: {{ $pData['color'] }}; font-size: 1.5rem;"></i>
                        <span style="font-weight: 700; color: #0f172a;">{{ $name }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.85rem;">
                        <span style="color: #64748b;">Followers:</span>
                        <span style="font-weight: 600; color: #0f172a;">{{ number_format($pTotalSubs) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.85rem;">
                        <span style="color: #64748b;">Reach:</span>
                        <span style="font-weight: 600; color: #0f172a;">{{ number_format($pTotalReach) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.85rem;">
                        <span style="color: #64748b;">Engagement:</span>
                        <span style="font-weight: 600; color: #0f172a;">{{ number_format($pTotalEng) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.85rem;">
                        <span style="color: #64748b;">Total Konten:</span>
                        <span style="font-weight: 600; color: #0f172a;">{{ number_format($pTotalKonten) }}</span>
                    </div>
                </div>
                @endforeach
                
            </div>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; align-items: start;">
        
        <!-- RINGKASAN KONTEN TERBARU -->
        <div class="card" style="border: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border-radius: 1rem;">
            <div class="card-title">Ringkasan Konten Terbaru</div>
            <div class="content-list" style="display: flex; flex-direction: column; gap: 1rem; margin-top: 1rem;">
                @forelse($metrics->take(5) as $metric)
                <div class="content-item" style="display: flex; gap: 1rem; padding: 1rem; border: 1px solid #f1f5f9; border-radius: 0.75rem; align-items: center; background: #fff;">
                    <!-- Thumbnail/Icon -->
                    <div style="width: 60px; height: 60px; background: #f8fafc; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; flex-shrink: 0;">
                        @if($metric->platform == 'facebook') <i class="ph-fill ph-facebook-logo" style="color: #1877f2;"></i>
                        @elseif($metric->platform == 'instagram') <i class="ph-fill ph-instagram-logo" style="color: #e1306c;"></i>
                        @elseif($metric->platform == 'tiktok') <i class="ph-fill ph-tiktok-logo" style="color: #000000;"></i>
                        @elseif(str_contains($metric->platform, 'yt') || $metric->platform == 'youtube') <i class="ph-fill ph-youtube-logo" style="color: #ff0000;"></i>
                        @else <i class="ph-fill ph-file-video"></i>
                        @endif
                    </div>
                    
                    <!-- Info Utama -->
                    <div style="flex: 1; min-width: 0;">
                        <h4 style="margin: 0 0 0.25rem 0; font-size: 0.95rem; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $metric->title ?: 'Konten ' . ucfirst($metric->platform) }}
                        </h4>
                        <div style="display: flex; gap: 0.75rem; font-size: 0.8rem; color: #64748b; margin-bottom: 0.5rem; align-items: center;">
                            <span style="background: #e2e8f0; padding: 0.15rem 0.5rem; border-radius: 1rem; color: #475569; font-weight: 500;">{{ $metric->category ?: 'Tanpa Kategori' }}</span>
                            <span><i class="ph-bold ph-calendar-blank"></i> {{ $metric->publish_date ? \Carbon\Carbon::parse($metric->publish_date)->format('d M Y') : $metric->created_at->format('d M Y') }}</span>
                        </div>
                        
                        <!-- Metrik Details -->
                        <div style="display: flex; gap: 1rem; font-size: 0.85rem; color: #334155;">
                            <span title="Reach"><i class="ph-bold ph-eye" style="color: #10b981;"></i> {{ number_format($metric->views) }}</span>
                            <span title="Like"><i class="ph-bold ph-heart" style="color: #e1306c;"></i> {{ number_format($metric->like) }}</span>
                            <span title="Comment"><i class="ph-bold ph-chat-circle" style="color: #3b82f6;"></i> {{ number_format($metric->comment) }}</span>
                            <span title="Share"><i class="ph-bold ph-share-network" style="color: #8b5cf6;"></i> {{ number_format($metric->share) }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div style="text-align: center; color: #64748b; padding: 2rem;">Belum ada data konten.</div>
                @endforelse
            </div>
        </div>
        
        <!-- INSIGHT SINGKAT -->
        <div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-radius: 1rem; padding: 1.5rem; color: #fff; box-shadow: 0 10px 15px -3px rgba(15,23,42,0.3);">
            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1);">
                <i class="ph-fill ph-sparkle" style="font-size: 1.5rem; color: #fbbf24;"></i>
                <h3 style="margin: 0; font-size: 1.15rem; font-weight: 600;">Insight Singkat</h3>
            </div>
            
            <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                
                <!-- Platform Engagement Terbaik -->
                <div>
                    <div style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 0.25rem; display: flex; align-items: center; gap: 0.25rem;">
                        <i class="ph-bold ph-star"></i> Platform Engagement Terbaik
                    </div>
                    <div style="font-size: 1.05rem; font-weight: 600;">
                        @if($highestEngPlatformName != '-')
                            <span style="color: #60a5fa;">{{ $highestEngPlatformName }}</span> memimpin dengan rasio tertinggi.
                        @else
                            Data belum mencukupi.
                        @endif
                    </div>
                </div>

                <!-- Konten Reach Tertinggi -->
                <div>
                    <div style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 0.25rem; display: flex; align-items: center; gap: 0.25rem;">
                        <i class="ph-bold ph-fire"></i> Konten Reach Tertinggi
                    </div>
                    <div style="font-size: 1.05rem; font-weight: 600; line-height: 1.4;">
                        @if($topContent)
                            "{{ \Illuminate\Support\Str::limit($topContent->title ?: 'Konten ' . ucfirst($topContent->platform), 30) }}" 
                            <span style="color: #34d399; font-size: 0.95rem;">({{ number_format($topContent->views) }} views)</span>
                        @else
                            Belum ada konten dipublikasikan.
                        @endif
                    </div>
                </div>

                <!-- Pertumbuhan Terbaik -->
                <div>
                    <div style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 0.25rem; display: flex; align-items: center; gap: 0.25rem;">
                        <i class="ph-bold ph-trend-up"></i> Pertumbuhan Followers
                    </div>
                    <div style="font-size: 1.05rem; font-weight: 600;">
                        @if($highestGrowthPlatformName != '-')
                            Fokus pada <span style="color: #c084fc;">{{ $highestGrowthPlatformName }}</span> memberikan pertumbuhan audiens terbanyak.
                        @else
                            Data belum mencukupi.
                        @endif
                    </div>
                </div>
                
            </div>
        </div>
        
    </div>
</div>
