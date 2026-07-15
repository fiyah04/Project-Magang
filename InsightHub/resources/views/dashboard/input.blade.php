<div id="tab-input" class="dashboard-container">
    <div class="page-header" style="align-items: flex-start; margin-bottom: 2rem; display: flex; flex-wrap: wrap; gap: 1rem;">
        <div style="flex: 1; min-width: 300px;">
            <h1 style="font-size: 1.75rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem; letter-spacing: -0.5px;">Kelola Data Pemasaran</h1>
            <p style="color: #64748b; font-size: 0.95rem; line-height: 1.5;">Impor data secara manual atau hubungkan langsung dengan API media sosial Anda untuk sinkronisasi otomatis.</p>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: flex-start;">
            <button class="btn" style="background: #ffffff; border: 1px solid #e2e8f0; color: #0f172a; font-weight: 600;"><i class="ph-bold ph-download-simple" style="color: #64748b;"></i> Download Template</button>
            <button class="btn" style="background: #ffffff; border: 1px solid #e2e8f0; color: #0f172a; font-weight: 600;"><i class="ph-bold ph-upload-simple" style="color: #64748b;"></i> Import CSV</button>
        </div>
    </div>

    @if(session('success'))
    <div style="background-color: #dcfce7; color: #166534; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem;">
        <i class="ph-fill ph-check-circle" style="font-size: 1.25rem;"></i> {{ session('success') }}
    </div>
    @endif

    <div style="display: grid; grid-template-columns: 280px 1fr; gap: 2rem;">
        <!-- Left Sidebar: Platform Selector -->
        <div>
            <h3 style="font-size: 0.9rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 1rem;">Pilih Platform</h3>
            
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <!-- Facebook Tab -->
                <div class="platform-btn active" onclick="switchPlatform('facebook', this)">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class="ph-fill ph-facebook-logo icon-logo" style="font-size: 1.5rem; color: #64748b;"></i>
                        <span style="font-weight: 600; color: #334155;">Facebook</span>
                    </div>
                    <i class="ph-bold ph-check-circle check-icon" style="color: transparent;"></i>
                </div>

                <!-- Instagram Tab -->
                <div class="platform-btn" onclick="switchPlatform('instagram', this)">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class="ph-fill ph-instagram-logo icon-logo" style="font-size: 1.5rem; color: #64748b;"></i>
                        <span style="font-weight: 600; color: #334155;">Instagram</span>
                    </div>
                    <i class="ph-bold ph-check-circle check-icon" style="color: transparent;"></i>
                </div>

                <!-- TikTok Tab -->
                <div class="platform-btn" onclick="switchPlatform('tiktok', this)">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class="ph-fill ph-tiktok-logo icon-logo" style="font-size: 1.5rem; color: #64748b;"></i>
                        <span style="font-weight: 600; color: #334155;">TikTok</span>
                    </div>
                    <i class="ph-bold ph-check-circle check-icon" style="color: transparent;"></i>
                </div>

                <!-- YouTube Tab -->
                <div class="platform-btn" onclick="switchPlatform('youtube', this)">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <i class="ph-fill ph-youtube-logo icon-logo" style="font-size: 1.5rem; color: #64748b;"></i>
                        <span style="font-weight: 600; color: #334155;">YouTube</span>
                    </div>
                    <i class="ph-bold ph-check-circle check-icon" style="color: transparent;"></i>
                </div>
            </div>
        </div>

        <!-- Right Content Area -->
        <div>
            <!-- ================= FACEBOOK CONTENT ================= -->
            <div id="content-facebook" class="platform-content active">
                <div class="platform-form-card">
                    <div class="platform-form-header">
                        <div class="platform-form-icon" style="background: #1877f2;">
                            <i class="ph-fill ph-facebook-logo"></i>
                        </div>
                        <div>
                            <h2 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 0.25rem;">Facebook Performance Data</h2>
                            <p style="font-size: 0.8rem; color: #64748b;">Manual data entry for Facebook posts and campaigns.</p>
                        </div>
                    </div>

                    <form action="{{ route('dashboard.metrics.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="platform" value="facebook">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Topik Konten</label>
                                <input type="text" name="title" class="form-control" placeholder="Contoh: Promo Ramadhan" required>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Tayang</label>
                                <input type="date" name="publish_date" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Jenis Konten</label>
                                <select name="content_type" class="form-control" required>
                                    <option value="Image Post">Image Post</option>
                                    <option value="Video">Video</option>
                                    <option value="Carousel">Carousel</option>
                                    <option value="Link">Link</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Link Konten</label>
                                <input type="url" name="url" class="form-control" placeholder="https://facebook.com/..." required>
                            </div>
                        </div>

                        <div style="height: 1px; background: #e2e8f0; margin: 1.5rem 0;"></div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Tayangan (Impressions)</label>
                                <input type="number" name="views" class="form-control" placeholder="0" required>
                            </div>
                            <div class="form-group">
                                <label>Interaksi (Engagement)</label>
                                <input type="number" name="interactions" class="form-control" placeholder="0" required>
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 1rem;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <button type="reset" class="btn" style="width: 100%; justify-content: center; background: #f8fafc; color: #64748b;">Reset Form</button>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; background: #003EA8; border-color: #003EA8;"><i class="ph-bold ph-floppy-disk"></i> Save Data</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- History Table Facebook -->
                <div class="card" style="margin-top: 2rem;">
                    <div class="card-title" style="margin-bottom: 1rem;">Riwayat Data Facebook</div>
                    <div style="overflow-x: auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Topik</th>
                                    <th>Jenis</th>
                                    <th>Tayangan</th>
                                    <th>Interaksi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($metrics->where('platform', 'facebook') as $metric)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($metric->publish_date)->format('d M, Y') }}</td>
                                    <td style="font-weight: 500;">{{ $metric->title }}</td>
                                    <td><span class="badge badge-stable">{{ $metric->content_type }}</span></td>
                                    <td>{{ number_format($metric->views) }}</td>
                                    <td>{{ number_format($metric->interactions) }}</td>
                                    <td><a href="{{ $metric->url }}" target="_blank" style="color: var(--primary);">View</a></td>
                                </tr>
                                @empty
                                <tr><td colspan="6" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada data riwayat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ================= INSTAGRAM CONTENT ================= -->
            <div id="content-instagram" class="platform-content" style="display: none;">
                <div class="platform-form-card">
                    <div class="platform-form-header">
                        <div class="platform-form-icon" style="background: #e1306c;">
                            <i class="ph-fill ph-instagram-logo"></i>
                        </div>
                        <div>
                            <h2 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 0.25rem;">Instagram Performance Data</h2>
                            <p style="font-size: 0.8rem; color: #64748b;">Manual data entry for Instagram posts, reels, and stories.</p>
                        </div>
                    </div>

                    <form action="{{ route('dashboard.metrics.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="platform" value="instagram">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Topik Konten</label>
                                <input type="text" name="title" class="form-control" placeholder="Contoh: Behind the Scenes" required>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Tayang</label>
                                <input type="date" name="publish_date" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Jenis Konten</label>
                                <select name="content_type" class="form-control" required>
                                    <option value="Feed Post">Feed Post</option>
                                    <option value="Reels">Reels</option>
                                    <option value="Story">Story</option>
                                    <option value="Carousel">Carousel</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Link Konten</label>
                                <input type="url" name="url" class="form-control" placeholder="https://instagram.com/..." required>
                            </div>
                        </div>

                        <div style="height: 1px; background: #e2e8f0; margin: 1.5rem 0;"></div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Jangkauan (Reach/Views)</label>
                                <input type="number" name="views" class="form-control" placeholder="0" required>
                            </div>
                            <div class="form-group">
                                <label>Total Interaksi</label>
                                <input type="number" name="interactions" class="form-control" placeholder="0" required>
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 1rem;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <button type="reset" class="btn" style="width: 100%; justify-content: center; background: #f8fafc; color: #64748b;">Reset Form</button>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; background: #003EA8; border-color: #003EA8;"><i class="ph-bold ph-floppy-disk"></i> Save Data</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- History Table Instagram -->
                <div class="card" style="margin-top: 2rem;">
                    <div class="card-title" style="margin-bottom: 1rem;">Riwayat Data Instagram</div>
                    <div style="overflow-x: auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Topik</th>
                                    <th>Jenis</th>
                                    <th>Jangkauan</th>
                                    <th>Interaksi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($metrics->where('platform', 'instagram') as $metric)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($metric->publish_date)->format('d M, Y') }}</td>
                                    <td style="font-weight: 500;">{{ $metric->title }}</td>
                                    <td><span class="badge badge-stable">{{ $metric->content_type }}</span></td>
                                    <td>{{ number_format($metric->views) }}</td>
                                    <td>{{ number_format($metric->interactions) }}</td>
                                    <td><a href="{{ $metric->url }}" target="_blank" style="color: var(--primary);">View</a></td>
                                </tr>
                                @empty
                                <tr><td colspan="6" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada data riwayat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ================= TIKTOK CONTENT ================= -->
            <div id="content-tiktok" class="platform-content" style="display: none;">
                <div class="platform-form-card">
                    <div class="platform-form-header">
                        <div class="platform-form-icon" style="background: #000000;">
                            <i class="ph-fill ph-tiktok-logo"></i>
                        </div>
                        <div>
                            <h2 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 0.25rem;">TikTok Performance Data</h2>
                            <p style="font-size: 0.8rem; color: #64748b;">Manual data entry for TikTok videos.</p>
                        </div>
                    </div>

                    <form action="{{ route('dashboard.metrics.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="platform" value="tiktok">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Judul Konten</label>
                                <input type="text" name="title" class="form-control" placeholder="Contoh: Dance Challenge" required>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Tayang</label>
                                <input type="date" name="publish_date" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Jenis Konten</label>
                                <select name="content_type" class="form-control" required>
                                    <option value="Short Video">Short Video</option>
                                    <option value="Live Stream">Live Stream</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Link Konten</label>
                                <div style="display: flex;">
                                    <span style="background: #f1f5f9; border: 1px solid #e2e8f0; border-right: none; padding: 0.75rem; border-radius: 0.5rem 0 0 0.5rem; color: #64748b; font-size: 0.85rem;">tiktok.com/</span>
                                    <input type="text" name="url" class="form-control" style="border-radius: 0 0.5rem 0.5rem 0;" placeholder="@username/video/123..." required>
                                </div>
                            </div>
                        </div>

                        <div style="height: 1px; background: #e2e8f0; margin: 1.5rem 0;"></div>

                        <div class="form-row-3">
                            <div class="form-group">
                                <label>Views</label>
                                <input type="number" name="views" class="form-control" placeholder="0" required>
                            </div>
                            <div class="form-group">
                                <label>Like</label>
                                <input type="number" name="likes" class="form-control" placeholder="0">
                            </div>
                            <div class="form-group">
                                <label>Comment</label>
                                <input type="number" name="comments" class="form-control" placeholder="0">
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 1rem;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <button type="reset" class="btn" style="width: 100%; justify-content: center; background: #f8fafc; color: #64748b;">Reset Form</button>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; background: #003EA8; border-color: #003EA8;"><i class="ph-bold ph-floppy-disk"></i> Save Data</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- History Table TikTok -->
                <div class="card" style="margin-top: 2rem;">
                    <div class="card-title" style="margin-bottom: 1rem;">Riwayat Data TikTok</div>
                    <div style="overflow-x: auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Topik</th>
                                    <th>Jenis</th>
                                    <th>Tayangan</th>
                                    <th>Interaksi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($metrics->where('platform', 'tiktok') as $metric)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($metric->publish_date)->format('d M, Y') }}</td>
                                    <td style="font-weight: 500;">{{ $metric->title }}</td>
                                    <td><span class="badge badge-stable">{{ $metric->content_type }}</span></td>
                                    <td>{{ number_format($metric->views) }}</td>
                                    <td>{{ number_format($metric->likes + $metric->comments) }}</td>
                                    <td><a href="https://tiktok.com/{{ $metric->url }}" target="_blank" style="color: var(--primary);">View</a></td>
                                </tr>
                                @empty
                                <tr><td colspan="6" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada data riwayat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ================= YOUTUBE CONTENT ================= -->
            <div id="content-youtube" class="platform-content" style="display: none;">
                <div class="platform-form-card">
                    <div class="platform-form-header">
                        <div class="platform-form-icon" style="background: #ff0000;">
                            <i class="ph-fill ph-youtube-logo"></i>
                        </div>
                        <div>
                            <h2 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 0.25rem;">YouTube Performance Data</h2>
                            <p style="font-size: 0.8rem; color: #64748b;">Manual data entry for YouTube videos and shorts.</p>
                        </div>
                    </div>

                    <form action="{{ route('dashboard.metrics.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="platform" value="youtube">
                        <!-- Youtube specific format tabs (visually only) -->
                        <div style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 1rem;">
                            <button type="button" class="btn" style="background: #fee2e2; color: #dc2626; border-color: transparent;"><i class="ph-bold ph-video-camera"></i> Video</button>
                            <button type="button" class="btn" style="background: transparent; color: #64748b; border-color: transparent;"><i class="ph-bold ph-device-mobile"></i> Shorts</button>
                            <button type="button" class="btn" style="background: transparent; color: #64748b; border-color: transparent;"><i class="ph-bold ph-broadcast"></i> Live</button>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Judul Konten</label>
                                <input type="text" name="title" class="form-control" placeholder="Contoh: Vlog Liburan" required>
                            </div>
                            <div class="form-group">
                                <label>Tanggal Publikasi</label>
                                <input type="date" name="publish_date" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Format Konten</label>
                                <select name="content_type" class="form-control" required>
                                    <option value="Long Video">Long Video</option>
                                    <option value="YouTube Shorts">YouTube Shorts</option>
                                    <option value="Live Stream">Live Stream</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Link Konten</label>
                                <input type="url" name="url" class="form-control" placeholder="https://youtube.com/watch?v=..." required>
                            </div>
                        </div>

                        <div style="height: 1px; background: #e2e8f0; margin: 1.5rem 0;"></div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Jumlah Penayangan</label>
                                <input type="number" name="views" class="form-control" placeholder="0" required>
                            </div>
                            <div class="form-group">
                                <label>Penambahan Subscriber</label>
                                <div style="position: relative;">
                                    <i class="ph-bold ph-users" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #64748b;"></i>
                                    <input type="number" name="subscribers" class="form-control" style="padding-left: 2.5rem;" placeholder="0" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-row" style="margin-top: 1rem;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <button type="reset" class="btn" style="width: 100%; justify-content: center; background: #f8fafc; color: #64748b;">Reset Form</button>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; background: #003EA8; border-color: #003EA8;"><i class="ph-bold ph-floppy-disk"></i> Save Data</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- History Table YouTube -->
                <div class="card" style="margin-top: 2rem;">
                    <div class="card-title" style="margin-bottom: 1rem;">Riwayat Data YouTube</div>
                    <div style="overflow-x: auto;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Topik</th>
                                    <th>Jenis</th>
                                    <th>Tayangan</th>
                                    <th>Subscribers</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($metrics->where('platform', 'youtube') as $metric)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($metric->publish_date)->format('d M, Y') }}</td>
                                    <td style="font-weight: 500;">{{ $metric->title }}</td>
                                    <td><span class="badge badge-stable">{{ $metric->content_type }}</span></td>
                                    <td>{{ number_format($metric->views) }}</td>
                                    <td><span style="color: #16a34a; font-weight: 600;">+{{ number_format($metric->subscribers) }}</span></td>
                                    <td><a href="{{ $metric->url }}" target="_blank" style="color: var(--primary);">View</a></td>
                                </tr>
                                @empty
                                <tr><td colspan="6" style="text-align: center; color: #64748b; padding: 2rem;">Belum ada data riwayat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
/* Internal styles specific to input page matching design */
.platform-btn {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.25rem;
    border-radius: 0.75rem;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    cursor: pointer;
    transition: all 0.2s;
}

.platform-btn:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
}

.platform-btn.active {
    border-color: #003EA8;
    background: #003EA8;
    color: #ffffff;
}

.platform-btn.active span {
    color: #ffffff !important;
}

.platform-btn.active .icon-logo {
    color: #ffffff !important;
}

.platform-btn .check-icon {
    color: #ffffff;
}

.platform-form-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    padding: 2rem;
    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
}

.platform-form-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
}

.platform-form-icon {
    width: 48px;
    height: 48px;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 1.75rem;
}

.pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 0 0 0;
    margin-top: 1rem;
    border-top: 1px solid #e2e8f0;
    font-size: 0.85rem;
    color: #64748b;
}

.page-btn {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 0.5rem;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #0f172a;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
}

.page-btn.active {
    background: #003EA8;
    color: #ffffff;
    border-color: #003EA8;
}

.page-btn:hover:not(.active) {
    background: #f8fafc;
}
</style>

<script>
function switchPlatform(platform, element) {
    // Hide all platform contents
    document.querySelectorAll('.platform-content').forEach(content => {
        content.style.display = 'none';
        content.classList.remove('active');
    });
    
    // Show selected platform content
    const selectedContent = document.getElementById('content-' + platform);
    selectedContent.style.display = 'block';
    
    // Add small delay for animation
    setTimeout(() => {
        selectedContent.classList.add('active');
    }, 10);
    
    // Update platform buttons
    document.querySelectorAll('.platform-btn').forEach(btn => {
        btn.classList.remove('active');
        btn.querySelector('.check-icon').style.color = 'transparent';
    });
    
    // Set active button
    element.classList.add('active');
    element.querySelector('.check-icon').style.color = '#ffffff';
}
</script>
