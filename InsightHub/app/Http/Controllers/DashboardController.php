<?php

namespace App\Http\Controllers;

use App\Models\PlatformMetric;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Fetch all metrics ordered by latest (for Ringkasan)
        $metrics = PlatformMetric::orderBy('created_at', 'desc')->get();
        // Fetch kategori konten
        $kategoris = \App\Models\KategoriKonten::orderBy('nama_kategori')->get();

        // ---- Analitik Filters ----
        $filterPlatform = $request->get('analitik_platform', 'all');
        $filterPeriodeType = $request->get('analitik_periode_type', ''); // 'range', 'bulan', 'tahun'
        $filterDateStart = $request->get('analitik_date_start', '');
        $filterDateEnd = $request->get('analitik_date_end', '');
        $filterBulan = $request->get('analitik_bulan', '');
        $filterTahunBulan = $request->get('analitik_tahun_bulan', '');
        $filterTahun = $request->get('analitik_tahun', '');

        // Start with all metrics for analitik, filter by platform
        $metricsAnalitik = PlatformMetric::query();

        if ($filterPlatform && $filterPlatform !== 'all') {
            // YouTube includes yt-live, yt-video, yt-shorts
            if ($filterPlatform === 'youtube') {
                $metricsAnalitik->where(function($q) {
                    $q->where('platform', 'youtube')
                      ->orWhere('platform', 'like', 'yt%');
                });
            } else {
                $metricsAnalitik->where('platform', $filterPlatform);
            }
        }

        // Filter by periode
        if ($filterPeriodeType === 'range' && $filterDateStart && $filterDateEnd) {
            $metricsAnalitik->whereBetween('publish_date', [$filterDateStart, $filterDateEnd]);
        } elseif ($filterPeriodeType === 'bulan' && $filterBulan && $filterTahunBulan) {
            $metricsAnalitik->whereYear('publish_date', $filterTahunBulan)
                            ->whereMonth('publish_date', $filterBulan);
        } elseif ($filterPeriodeType === 'tahun' && $filterTahun) {
            $metricsAnalitik->whereYear('publish_date', $filterTahun);
        }

        $metricsAnalitik = $metricsAnalitik->orderBy('publish_date', 'desc')->get();

        // Pass filter values back to view for repopulating the form
        $analitikFilters = [
            'platform'      => $filterPlatform,
            'periode_type'  => $filterPeriodeType,
            'date_start'    => $filterDateStart,
            'date_end'      => $filterDateEnd,
            'bulan'         => $filterBulan,
            'tahun_bulan'   => $filterTahunBulan,
            'tahun'         => $filterTahun,
        ];

        // ---- Laporan Filters ----
        $lapPlatform = $request->get('lap_platform', 'all');
        $lapPeriodeType = $request->get('lap_periode_type', ''); 
        $lapDateStart = $request->get('lap_date_start', '');
        $lapDateEnd = $request->get('lap_date_end', '');
        $lapBulan = $request->get('lap_bulan', '');
        $lapTahunBulan = $request->get('lap_tahun_bulan', '');
        $lapTahun = $request->get('lap_tahun', '');
        
        $lapSearch = $request->get('lap_search', '');
        $lapSort = $request->get('lap_sort', 'publish_date');
        $lapDir = $request->get('lap_dir', 'desc');

        $metricsLaporanQuery = PlatformMetric::query();

        if ($lapPlatform && $lapPlatform !== 'all') {
            $metricsLaporanQuery->where('platform', $lapPlatform);
        }

        // Filter by periode
        if ($lapPeriodeType === 'range' && $lapDateStart && $lapDateEnd) {
            $metricsLaporanQuery->whereBetween('publish_date', [$lapDateStart, $lapDateEnd]);
        } elseif ($lapPeriodeType === 'bulan' && $lapBulan && $lapTahunBulan) {
            $metricsLaporanQuery->whereYear('publish_date', $lapTahunBulan)
                            ->whereMonth('publish_date', $lapBulan);
        } elseif ($lapPeriodeType === 'tahun' && $lapTahun) {
            $metricsLaporanQuery->whereYear('publish_date', $lapTahun);
        }

        if ($lapSearch) {
            $metricsLaporanQuery->where(function($q) use ($lapSearch) {
                $q->where('title', 'like', "%{$lapSearch}%")
                  ->orWhere('category', 'like', "%{$lapSearch}%")
                  ->orWhere('platform', 'like', "%{$lapSearch}%");
            });
        }

        $metricsLaporanQuery->orderBy($lapSort, $lapDir);

        $metricsLaporan = $metricsLaporanQuery->paginate(10)->appends($request->all());

        $metricsLaporanSum = clone $metricsLaporanQuery;
        
        $laporanAgg = [
            'total_konten' => $metricsLaporanSum->count(),
            'total_reach' => $metricsLaporanSum->sum('views'),
            'total_eng' => $metricsLaporanSum->sum('like') + $metricsLaporanSum->sum('comment') + $metricsLaporanSum->sum('share'),
        ];
        $laporanAgg['avg_er'] = $laporanAgg['total_reach'] > 0 ? ($laporanAgg['total_eng'] / $laporanAgg['total_reach']) * 100 : 0;

        $lapFilters = [
            'platform' => $lapPlatform,
            'periode_type' => $lapPeriodeType,
            'date_start' => $lapDateStart,
            'date_end' => $lapDateEnd,
            'bulan' => $lapBulan,
            'tahun_bulan' => $lapTahunBulan,
            'tahun' => $lapTahun,
            'search' => $lapSearch,
            'sort' => $lapSort,
            'dir' => $lapDir,
        ];

        return view('pages.Dashboard.index', compact('metrics', 'kategoris', 'metricsAnalitik', 'analitikFilters', 'metricsLaporan', 'laporanAgg', 'lapFilters'));
    }

    public function storeMetric(Request $request)
    {

        $validated = $request->validate([
            'platform' => 'required|string',
            'category' => 'nullable|string',
            'title' => 'nullable|string',
            'publish_date' => 'nullable|date',
            'content_type' => 'nullable|string',
            'url' => 'nullable|url',
            'views' => 'nullable|numeric',
            'interactions' => 'nullable|numeric',
            'like' => 'nullable|numeric',
            'comment' => 'nullable|numeric',
            'share' => 'nullable|numeric',
            'subscribers' => 'nullable|numeric',
        ]);

        // Convert nulls to 0 for numeric fields
        $validated['views'] = $validated['views'] ?? 0;
        $validated['interactions'] = $validated['interactions'] ?? 0;
        $validated['like'] = $validated['like'] ?? 0;
        $validated['comment'] = $validated['comment'] ?? 0;
        $validated['share'] = $validated['share'] ?? 0;
        $validated['subscribers'] = $validated['subscribers'] ?? 0;

        PlatformMetric::create($validated);

        return redirect()->route('dashboard')->with('success', ucfirst($validated['platform']) . ' metrics have been updated in the database.');
    }

    public function exportExcel(Request $request)
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\LaporanExport($request), 'Laporan_Performa_Konten_' . date('Ymd_His') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $export = new \App\Exports\LaporanExport($request);
        $data = $export->getViewData();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pages.Report.export_pdf', $data)->setPaper('a4', 'landscape');
        return $pdf->download('Laporan_Performa_Konten_' . date('Ymd_His') . '.pdf');
    }
}
