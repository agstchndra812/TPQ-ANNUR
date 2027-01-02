<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\OrangTua;
use App\Models\Presensi;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\Surah;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display SuperAdmin dashboard focused on daily attention & operational health.
     */
    public function index(): View
    {
        $today = Carbon::today('Asia/Jakarta');

        $santriAktif = Santri::where('status_aktif', true)->count();
        $presensiHariIni = Presensi::whereDate('tanggal', $today)->get();
        $sudahPresensiHariIni = $presensiHariIni->count();

        // Santri dengan Alpa >= 2 dalam 30 hari terakhir (SQLite-safe)
        $santriPerluPerhatian = Santri::where('status_aktif', true)
            ->withCount([
                'presensi as alpa_count' => function ($q) use ($today): void {
                    $q->where('status', 'Alpa')
                        ->whereDate('tanggal', '>=', $today->copy()->subDays(30));
                },
            ])
            ->get()
            ->filter(fn (Santri $s) => $s->alpa_count >= 2)
            ->sortByDesc('alpa_count')
            ->take(5)
            ->values();

        // Rekap setoran bulan berjalan
        $setoranBulanIni = SetoranHafalan::whereMonth('tanggal_setoran', $today->month)
            ->whereYear('tanggal_setoran', $today->year)
            ->get();

        $rekapSetoran = [
            'total' => $setoranBulanIni->count(),
            'mumtaz' => $setoranBulanIni->where('nilai', 'Mumtaz')->count(),
            'jayyid' => $setoranBulanIni->whereIn('nilai', ['Jayyid', 'Jayyid Jiddan'])->count(),
            'mengulang' => $setoranBulanIni->where('nilai', 'Mengulang')->count(),
        ];

        // Distribusi jilid santri aktif
        $daftarJilid = ['Jilid 1', 'Jilid 2', 'Jilid 3', 'Jilid 4', 'Jilid 5', 'Jilid 6', "Al-Qur'an", 'Tahfidz'];
        $rawDistribusi = Santri::where('status_aktif', true)
            ->selectRaw('jilid_kelas, count(*) as total')
            ->groupBy('jilid_kelas')
            ->pluck('total', 'jilid_kelas');

        $distribusiJilid = collect($daftarJilid)->map(function (string $jilid) use ($rawDistribusi, $santriAktif): array {
            $count = (int) ($rawDistribusi[$jilid] ?? 0);

            return [
                'label' => $jilid,
                'count' => $count,
                'percent' => $santriAktif > 0 ? round(($count / $santriAktif) * 100) : 0,
            ];
        })->filter(fn (array $row) => $row['count'] > 0)->values();

        // Tren kehadiran 4 minggu terakhir
        $trenKehadiran = collect(range(3, 0))->map(function (int $weeksAgo) use ($today): array {
            $end = $today->copy()->subWeeks($weeksAgo);
            $start = $end->copy()->subDays(6);

            $records = Presensi::whereDate('tanggal', '>=', $start)
                ->whereDate('tanggal', '<=', $end)
                ->get();

            $total = $records->count();
            $hadir = $records->where('status', 'Hadir')->count();

            return [
                'label' => $start->format('d/m').'–'.$end->format('d/m'),
                'percent' => $total > 0 ? round(($hadir / $total) * 100, 1) : null,
                'total' => $total,
            ];
        });

        $stats = [
            'total_santri' => Santri::count(),
            'santri_aktif' => $santriAktif,
            'total_orang_tua' => OrangTua::count(),
            'total_guru' => User::where('role', 'guru')->count(),
            'total_surah' => Surah::count() ?: 114,
            'presensi_hari_ini' => $sudahPresensiHariIni,
            'hadir_hari_ini' => $presensiHariIni->where('status', 'Hadir')->count(),
            'alpa_hari_ini' => $presensiHariIni->where('status', 'Alpa')->count(),
        ];

        return view('superadmin.dashboard', [
            'stats' => $stats,
            'tanggalHariIni' => $today->locale('id')->isoFormat('dddd, D MMMM Y'),
            'bulanIni' => $today->locale('id')->isoFormat('MMMM Y'),
            'santriPerluPerhatian' => $santriPerluPerhatian,
            'rekapSetoran' => $rekapSetoran,
            'distribusiJilid' => $distribusiJilid,
            'trenKehadiran' => $trenKehadiran,
        ]);
    }
}
