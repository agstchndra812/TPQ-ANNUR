<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display Guru dashboard focused on daily teaching actions.
     */
    public function index(): View
    {
        $today = Carbon::today('Asia/Jakarta');

        $santriAktif = Santri::where('status_aktif', true)
            ->with(['setoranHafalan' => fn ($q) => $q->with('surah')->latest('tanggal_setoran')->latest('id')])
            ->orderBy('nama_lengkap')
            ->get();

        $presensiHariIni = Presensi::whereDate('tanggal', $today)->get();
        $presensiSudahDisimpan = $presensiHariIni->isNotEmpty();
        $waktuSimpanPresensi = $presensiSudahDisimpan
            ? Carbon::parse($presensiHariIni->max('updated_at'))->timezone('Asia/Jakarta')->format('H:i')
            : null;

        $setoranHariIni = SetoranHafalan::with(['santri', 'surah'])
            ->whereDate('tanggal_setoran', $today)
            ->latest('id')
            ->get();

        // Santri yang perlu perhatian: setoran terakhir Mengulang ATAU belum setor > 7 hari
        $batasHari = $today->copy()->subDays(7);
        $santriPerluPerhatian = $santriAktif->map(function (Santri $santri) use ($batasHari): ?array {
            $latest = $santri->setoranHafalan->first();

            if ($latest && $latest->nilai === 'Mengulang') {
                return [
                    'santri' => $santri,
                    'alasan' => 'Perlu Mengulang',
                    'detail' => $latest->surah?->nama_surah.' (Ayat '.$latest->ayat_mulai.'–'.$latest->ayat_selesai.')',
                    'tone' => 'warning',
                ];
            }

            if (! $latest || $latest->tanggal_setoran->lt($batasHari)) {
                return [
                    'santri' => $santri,
                    'alasan' => $latest ? 'Belum setor > 7 hari' : 'Belum ada setoran',
                    'detail' => $latest ? 'Terakhir '.$latest->tanggal_setoran->locale('id')->diffForHumans() : 'Perlu setoran perdana',
                    'tone' => 'neutral',
                ];
            }

            return null;
        })->filter()->take(6)->values();

        $stats = [
            'total_santri' => $santriAktif->count(),
            'presensi_hari_ini' => $presensiHariIni->count(),
            'hadir_hari_ini' => $presensiHariIni->where('status', 'Hadir')->count(),
            'setoran_hari_ini' => $setoranHariIni->count(),
            'ziyadah_hari_ini' => $setoranHariIni->where('jenis', 'ziyadah')->count(),
            'murajaah_hari_ini' => $setoranHariIni->where('jenis', 'murajaah')->count(),
        ];

        return view('guru.dashboard', [
            'stats' => $stats,
            'tanggalHariIni' => $today->locale('id')->isoFormat('dddd, D MMMM Y'),
            'presensiSudahDisimpan' => $presensiSudahDisimpan,
            'waktuSimpanPresensi' => $waktuSimpanPresensi,
            'setoranHariIni' => $setoranHariIni->take(5),
            'santriPerluPerhatian' => $santriPerluPerhatian,
        ]);
    }
}
