{{-- ---- YOUTUBE LIVE FORM ---- --}}
<div id="yt-tab-live" class="yt-tab-content">
    <div class="platform-form-card">
        <div class="platform-form-header">
            <div class="platform-form-icon" style="background: #ff0000;">
                <i class="ph-bold ph-broadcast"></i>
            </div>
            <div>
                <h2 style="font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 0.25rem;">YouTube Live</h2>
                <p style="font-size: 0.8rem; color: #64748b;">Input data performa siaran langsung YouTube.</p>
            </div>
        </div>

        <form action="{{ route('dashboard.metrics.store') }}" method="POST">
            @csrf
            <input type="hidden" name="platform" value="youtube">
            <input type="hidden" name="content_type" value="Live Stream">

            <div class="form-row">
                <div class="form-group">
                    <label>Kategori Konten</label>
                    <div class="kategori-wrapper">
                        <select name="category" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris->where('platform', 'yt-live') as $kat)
                                <option value="{{ $kat->nama_kategori }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                        <a href="{{ route('kategori.index') }}" class="btn-tambah-kategori" title="Kelola Kategori" style="text-decoration:none; display:flex; align-items:center;"><i class="ph-bold ph-gear" style="margin-right:4px;"></i> Kelola</a>
                    </div>
                </div>
                <div class="form-group">
                    <label>Tanggal Penayangan</label>
                    <input type="date" name="publish_date" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Judul Konten</label>
                    <input type="text" name="title" class="form-control" placeholder="Contoh: Live Q&A Session" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Link</label>
                    <input type="url" name="url" class="form-control" placeholder="https://youtube.com/watch?v=..." required>
                </div>
                <div class="form-group">
                    <label>Jumlah Penayangan</label>
                    <input type="number" name="views" class="form-control" placeholder="0" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Penambahan Subscriber</label>
                    <div style="position: relative;">
                        <i class="ph-bold ph-users" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #64748b;"></i>
                        <input type="number" name="subscribers" class="form-control" style="padding-left: 2.5rem;" placeholder="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Penonton Puncak</label>
                    <div style="position: relative;">
                        <i class="ph-bold ph-eye" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #64748b;"></i>
                        <input type="number" name="peak_viewers" class="form-control" style="padding-left: 2.5rem;" placeholder="0">
                    </div>
                </div>
            </div>

            <div class="form-row-3" style="margin-top: 1rem;">
                <div class="form-group">
                    <label>Like</label>
                    <input type="number" name="like" class="form-control" placeholder="0">
                </div>
                <div class="form-group">
                    <label>Comment</label>
                    <input type="number" name="comment" class="form-control" placeholder="0">
                </div>
                <div class="form-group">
                    <label>Share</label>
                    <input type="number" name="share" class="form-control" placeholder="0">
                </div>
            </div>

            <div class="form-row" style="margin-top: 1rem;">
                <div class="form-group" style="margin-bottom: 0;">
                    <button type="reset" class="btn" style="width: 100%; justify-content: center; background: #f8fafc; color: #64748b;">Reset Form</button>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; background: #ff0000; border-color: #ff0000;"><i class="ph-bold ph-floppy-disk"></i> Simpan Data</button>
                </div>
            </div>
        </form>
    </div>

    <!-- History Table Live -->
    <div class="card" style="margin-top: 2rem;">
        <div class="card-title" style="margin-bottom: 1rem;">Riwayat Data YouTube Live</div>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Judul</th>
                        <th>Tayangan</th>
                        <th>Subscriber +</th>
                        <th>Penonton Puncak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($metrics->where('platform', 'youtube')->where('content_type', 'Live Stream') as $metric)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($metric->publish_date)->format('d M, Y') }}</td>
                        <td style="font-weight: 500;">{{ $metric->title }}</td>
                        <td>{{ number_format($metric->views) }}</td>
                        <td><span style="color: #16a34a; font-weight: 600;">+{{ number_format($metric->subscribers) }}</span></td>
                        <td>{{ $metric->peak_viewers ? number_format($metric->peak_viewers) : '-' }}</td>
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
