<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use App\Models\Santri;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PresensiController extends Controller
{
    /**
     * Display presensi form.
     */
    public function index(Request $request): View
    {
        $tanggalInput = $request->query('tanggal');
        try {
            $tanggal = $tanggalInput ? Carbon::parse($tanggalInput)->format('Y-m-d') : Carbon::today()->format('Y-m-d');
        } catch (\Throwable) {
            $tanggal = Carbon::today()->format('Y-m-d');
        }

        $jilid = $request->query('jilid');

        $santriQuery = Santri::where('status_aktif', true);

        if ($jilid) {
            $santriQuery->where('jilid_kelas', $jilid);
        }

        $santriList = $santriQuery->orderBy('nama_lengkap')->get();

        // Load existing presensi
        $existingPresensi = Presensi::whereDate('tanggal', $tanggal)
            ->whereIn('santri_id', $santriList->pluck('id'))
            ->get()
            ->keyBy('santri_id');

        $daftarJilid = ['Jilid 1', 'Jilid 2', 'Jilid 3', 'Jilid 4', 'Jilid 5', 'Jilid 6', "Al-Qur'an", 'Tahfidz'];
        $sudahDiisi = $existingPresensi->isNotEmpty();
        $waktuSimpan = $sudahDiisi
            ? Carbon::parse($existingPresensi->max('updated_at'))->timezone('Asia/Jakarta')->format('H:i')
            : null;

        return view('guru.presensi.index', [
            'santriList' => $santriList,
            'existingPresensi' => $existingPresensi,
            'sudahDiisi' => $sudahDiisi,
            'waktuSimpan' => $waktuSimpan,
            'tanggal' => $tanggal,
            'daftarJilid' => $daftarJilid,
            'selectedJilid' => $jilid,
        ]);
    }

    /**
     * Store or update presensi.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'presensi' => ['required', 'array'],
            'presensi.*.santri_id' => ['required', 'exists:santri,id'],
            'presensi.*.status' => ['required', 'in:Hadir,Izin,Sakit,Alpa'],
            'presensi.*.keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated['presensi'] as $item) {
            $existing = Presensi::where('santri_id', $item['santri_id'])
                ->whereDate('tanggal', $validated['tanggal'])
                ->first();

            if ($existing) {
                $existing->update([
                    'status' => $item['status'],
                    'keterangan' => $item['keterangan'] ?? null,
                ]);
            } else {
                Presensi::create([
                    'santri_id' => $item['santri_id'],
                    'tanggal' => $validated['tanggal'],
                    'status' => $item['status'],
                    'keterangan' => $item['keterangan'] ?? null,
                ]);
            }
        }

        $redirectParams = ['tanggal' => $validated['tanggal']];
        if ($request->filled('jilid')) {
            $redirectParams['jilid'] = $request->input('jilid');
        }

        return redirect()->route('guru.presensi.index', $redirectParams)
            ->with('success', 'Data presensi berhasil disimpan.');
    }

    /**
     * Display presensi recap.
     */
    public function rekap(Request $request): View
    {
        $bulan = max(1, min(12, (int) $request->query('bulan', Carbon::now()->month)));
        $tahun = max(2000, min(2100, (int) $request->query('tahun', Carbon::now()->year)));
        $jilid = $request->query('jilid');

        $santriQuery = Santri::with(['presensi' => function ($q) use ($bulan, $tahun): void {
            $q->whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan);
        }]);

        if ($jilid) {
            $santriQuery->where('jilid_kelas', $jilid);
        }

        $santriList = $santriQuery->where('status_aktif', true)
            ->orderBy('nama_lengkap')
            ->get();

        $daftarJilid = ['Jilid 1', 'Jilid 2', 'Jilid 3', 'Jilid 4', 'Jilid 5', 'Jilid 6', "Al-Qur'an", 'Tahfidz'];

        return view('guru.presensi.rekap', [
            'santriList' => $santriList,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'daftarJilid' => $daftarJilid,
            'selectedJilid' => $jilid,
        ]);
    }
}
