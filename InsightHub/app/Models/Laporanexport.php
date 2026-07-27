<?php

namespace App\Exports;

use App\Models\RekapKonten;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromView;

class LaporanExport implements FromView
{
    protected Request $request;

    // Sama persis dengan DashboardController::FILTER_PLATFORM_SUMBER,
    // supaya hasil export identik dengan yang lagi ditampilkan di tabel Laporan.
    private const FILTER_PLATFORM_SUMBER = [
        'facebook'  => 'facebook',
        'instagram' => 'instagram',
        'tiktok'    => 'tiktok',
        'yt-live'   => 'youtube_live',
        'yt-video'  => 'youtube_video',
        'yt-shorts' => 'youtube_shorts',
    ];

    private const PLATFORM_LABEL = [
        'all'       => 'Semua Platform',
        'facebook'  => 'Facebook',
        'instagram' => 'Instagram',
        'tiktok'    => 'TikTok',
        'yt-live'   => 'YouTube Live',
        'yt-video'  => 'YouTube Video',
        'yt-shorts' => 'YouTube Shorts',
    ];

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Dipakai Maatwebsite\Excel::download() -> export ke .xlsx
     */
    public function view(): View
    {
        return view('pages.Report.export_excel', $this->getViewData());
    }

    /**
     * Dipakai juga langsung oleh DashboardController::exportPdf()
     * (bukan lewat interface FromView, tapi dipanggil manual).
     */
    public function getViewData(): array
    {
        $metrics = $this->buildQuery()
            ->orderBy('tgl_upload', 'desc')
            ->get();

        $totalReach = (float) $metrics->sum('reach');
        $totalEng   = (float) $metrics->sum('likes') + (float) $metrics->sum('comments') + (float) $metrics->sum('shares');

        $laporanAgg = [
            'total_konten' => $metrics->count(),
            'total_reach'  => $totalReach,
            'total_eng'    => $totalEng,
            'avg_er'       => $totalReach > 0 ? ($totalEng / $totalReach) * 100 : 0,
        ];

        return [
            'metrics'    => $metrics,
            'laporanAgg' => $laporanAgg,
            'filterInfo' => $this->buildFilterInfo(),
        ];
    }

    private function buildQuery()
    {
        $query = RekapKonten::query();

        $platform = $this->request->get('lap_platform', 'all');
        if ($platform && $platform !== 'all') {
            if (isset(self::FILTER_PLATFORM_SUMBER[$platform])) {
                $query->where('sumber_tabel', self::FILTER_PLATFORM_SUMBER[$platform]);
            } else {
                $query->where('platform', $platform);
            }
        }

        $periodeType = $this->request->get('lap_periode_type', '');
        $dateStart   = $this->request->get('lap_date_start', '');
        $dateEnd     = $this->request->get('lap_date_end', '');
        $bulan       = $this->request->get('lap_bulan', '');
        $tahunBulan  = $this->request->get('lap_tahun_bulan', '');
        $tahun       = $this->request->get('lap_tahun', '');

        if ($periodeType === 'range' && $dateStart && $dateEnd) {
            $query->whereBetween('tgl_upload', [$dateStart, $dateEnd]);
        } elseif ($periodeType === 'bulan' && $bulan && $tahunBulan) {
            $query->whereYear('tgl_upload', $tahunBulan)
                  ->whereMonth('tgl_upload', $bulan);
        } elseif ($periodeType === 'tahun' && $tahun) {
            $query->whereYear('tgl_upload', $tahun);
        }

        $search = $this->request->get('lap_search', '');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul_konten', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('platform', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    private function buildFilterInfo(): array
    {
        $platform = $this->request->get('lap_platform', 'all');

        $periodeType = $this->request->get('lap_periode_type', '');
        $periode = 'Semua Waktu';

        if ($periodeType === 'range') {
            $start = $this->request->get('lap_date_start') ?: '-';
            $end   = $this->request->get('lap_date_end') ?: '-';
            $periode = "{$start} s/d {$end}";
        } elseif ($periodeType === 'bulan') {
            $periode = 'Bulan ' . $this->request->get('lap_bulan') . ' / ' . $this->request->get('lap_tahun_bulan');
        } elseif ($periodeType === 'tahun') {
            $periode = 'Tahun ' . $this->request->get('lap_tahun');
        }

        return [
            'platform' => self::PLATFORM_LABEL[$platform] ?? ucfirst($platform),
            'periode'  => $periode,
            'search'   => $this->request->get('lap_search') ?: '-',
        ];
    }
}