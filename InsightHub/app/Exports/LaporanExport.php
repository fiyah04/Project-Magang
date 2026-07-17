<?php

namespace App\Exports;

use App\Models\PlatformMetric;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithTitle;

class LaporanExport implements FromView, ShouldAutoSize, WithStyles, WithTitle
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function getViewData()
    {
        $lapPlatform = $this->request->get('lap_platform', 'all');
        $lapPeriodeType = $this->request->get('lap_periode_type', ''); 
        $lapDateStart = $this->request->get('lap_date_start', '');
        $lapDateEnd = $this->request->get('lap_date_end', '');
        $lapBulan = $this->request->get('lap_bulan', '');
        $lapTahunBulan = $this->request->get('lap_tahun_bulan', '');
        $lapTahun = $this->request->get('lap_tahun', '');
        
        $lapSearch = $this->request->get('lap_search', '');
        $lapSort = $this->request->get('lap_sort', 'publish_date');
        $lapDir = $this->request->get('lap_dir', 'desc');

        $query = PlatformMetric::query();

        if ($lapPlatform && $lapPlatform !== 'all') {
            $query->where('platform', $lapPlatform);
        }

        // Filter by periode
        if ($lapPeriodeType === 'range' && $lapDateStart && $lapDateEnd) {
            $query->whereBetween('publish_date', [$lapDateStart, $lapDateEnd]);
        } elseif ($lapPeriodeType === 'bulan' && $lapBulan && $lapTahunBulan) {
            $query->whereYear('publish_date', $lapTahunBulan)
                  ->whereMonth('publish_date', $lapBulan);
        } elseif ($lapPeriodeType === 'tahun' && $lapTahun) {
            $query->whereYear('publish_date', $lapTahun);
        }

        if ($lapSearch) {
            $query->where(function($q) use ($lapSearch) {
                $q->where('title', 'like', "%{$lapSearch}%")
                  ->orWhere('category', 'like', "%{$lapSearch}%")
                  ->orWhere('platform', 'like', "%{$lapSearch}%");
            });
        }

        $query->orderBy($lapSort, $lapDir);
        $data = $query->get();

        $laporanAgg = [
            'total_konten' => $data->count(),
            'total_reach' => $data->sum('views'),
            'total_eng' => $data->sum('like') + $data->sum('comment') + $data->sum('share'),
        ];
        $laporanAgg['avg_er'] = $laporanAgg['total_reach'] > 0 ? ($laporanAgg['total_eng'] / $laporanAgg['total_reach']) * 100 : 0;

        $activeLabel = ($lapPlatform === 'all' ? 'Semua Platform' : ucfirst($lapPlatform));
        $activePeriode = 'Semua Waktu';
        if ($lapPeriodeType === 'range' && $lapDateStart) {
            $activePeriode = $lapDateStart . ' s/d ' . $lapDateEnd;
        } elseif ($lapPeriodeType === 'bulan' && $lapBulan) {
            $bulanNames = ['01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'Mei','06'=>'Jun','07'=>'Jul','08'=>'Agu','09'=>'Sep','10'=>'Okt','11'=>'Nov','12'=>'Des'];
            $activePeriode = ($bulanNames[$lapBulan] ?? $lapBulan) . ' ' . $lapTahunBulan;
        } elseif ($lapPeriodeType === 'tahun' && $lapTahun) {
            $activePeriode = 'Tahun ' . $lapTahun;
        }

        return [
            'metrics' => $data,
            'laporanAgg' => $laporanAgg,
            'filterInfo' => [
                'platform' => $activeLabel,
                'periode' => $activePeriode,
                'search' => $lapSearch ?: '-'
            ]
        ];
    }

    public function view(): View
    {
        return view('pages.Report.export_excel', $this->getViewData());
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            6 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Laporan Performa Konten';
    }
}
