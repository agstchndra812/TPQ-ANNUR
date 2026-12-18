<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Santri;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Display list of santri for report generation.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $jilid = $request->query('jilid');

        $query = Santri::with(['orangTua.user']);

        if ($search) {
            $query->where(function ($q) use ($search): void {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        if ($jilid) {
            $query->where('jilid_kelas', $jilid);
        }

        $santriList = $query->orderBy('nama_lengkap')->paginate(12)->withQueryString();
        $daftarJilid = ['Jilid 1', 'Jilid 2', 'Jilid 3', 'Jilid 4', 'Jilid 5', 'Jilid 6', "Al-Qur'an", 'Tahfidz'];

        $bulan = (int) $request->query('bulan', Carbon::now()->month);
        $tahun = (int) $request->query('tahun', Carbon::now()->year);
        $bulan = max(1, min(12, $bulan));
        $tahun = max(2000, min(2100, $tahun));

        return view('superadmin.laporan.index', [
            'santriList' => $santriList,
            'daftarJilid' => $daftarJilid,
            'search' => $search,
            'selectedJilid' => $jilid,
            'currentMonth' => $bulan,
            'currentYear' => $tahun,
        ]);
    }

    /**
     * Generate & Download / Stream PDF Rapor Perkembangan Santri.
     */
    public function cetakRapor(Santri $santri, Request $request): Response
    {
        $bulan = max(1, min(12, (int) $request->query('bulan', Carbon::now()->month)));
        $tahun = max(2000, min(2100, (int) $request->query('tahun', Carbon::now()->year)));

        $santri->load(['orangTua.user']);

        // Presensi in the selected period
        $presensiList = $santri->presensi()
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal')
            ->get();

        $totalHari = $presensiList->count();
        $totalHadir = $presensiList->where('status', 'Hadir')->count();
        $totalIzin = $presensiList->where('status', 'Izin')->count();
        $totalSakit = $presensiList->where('status', 'Sakit')->count();
        $totalAlpa = $presensiList->where('status', 'Alpa')->count();
        $persentaseHadir = $totalHari > 0 ? round(($totalHadir / $totalHari) * 100, 1) : 0;

        // Setoran Ziyadah
        $setoranZiyadah = $santri->setoranHafalan()
            ->with('surah')
            ->where('jenis', 'ziyadah')
            ->whereYear('tanggal_setoran', $tahun)
            ->whereMonth('tanggal_setoran', $bulan)
            ->orderBy('tanggal_setoran')
            ->get();

        // Setoran Muraja'ah
        $setoranMurajaah = $santri->setoranHafalan()
            ->with('surah')
            ->where('jenis', 'murajaah')
            ->whereYear('tanggal_setoran', $tahun)
            ->whereMonth('tanggal_setoran', $bulan)
            ->orderBy('tanggal_setoran')
            ->get();

        $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->isoFormat('MMMM Y');

        $data = [
            'santri' => $santri,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'namaBulan' => $namaBulan,
            'presensiList' => $presensiList,
            'totalHari' => $totalHari,
            'totalHadir' => $totalHadir,
            'totalIzin' => $totalIzin,
            'totalSakit' => $totalSakit,
            'totalAlpa' => $totalAlpa,
            'persentaseHadir' => $persentaseHadir,
            'setoranZiyadah' => $setoranZiyadah,
            'setoranMurajaah' => $setoranMurajaah,
            'tanggalCetak' => Carbon::now()->isoFormat('D MMMM Y'),
        ];

        $pdf = Pdf::loadView('pdf.rapor_santri', $data)->setPaper('a4', 'portrait');

        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $santri->nama_lengkap);
        $filename = "Rapor_{$safeName}_{$bulan}_{$tahun}.pdf";

        return $pdf->stream($filename);
    }
}
