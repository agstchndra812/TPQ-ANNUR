<?php

namespace Tests\Feature;

use App\Models\OrangTua;
use App\Models\Presensi;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\Surah;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiAndDataConsistencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_initials_skip_titles_and_guru_greeting_avoids_duplication(): void
    {
        $haji = new User(['name' => 'H. Muhammad Ridwan']);
        $ustadzah = new User(['name' => 'Ustadzah Fatimah Az-Zahra']);
        $plain = new User(['name' => 'Ahmad']);

        $this->assertSame('MR', $haji->initials());
        $this->assertSame('FA', $ustadzah->initials());
        $this->assertSame('AH', $plain->initials());

        $this->assertSame('Assalamualaikum, Ustadzah Fatimah Az-Zahra', $ustadzah->guruGreeting());
        $this->assertSame('Assalamualaikum, Ustadz/ah Ahmad', $plain->guruGreeting());
    }

    public function test_setoran_nilai_consistency_between_guru_and_parent_dashboards(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);
        $parentUser = User::factory()->create(['role' => 'parent']);
        $orangTua = OrangTua::create(['user_id' => $parentUser->id]);

        $santri = Santri::create([
            'nis' => '2026999',
            'nama_lengkap' => 'Santri Uji',
            'jenis_kelamin' => 'L',
            'jilid_kelas' => 'Jilid 2',
            'orang_tua_id' => $orangTua->id,
            'status_aktif' => true,
        ]);

        $surah = Surah::create([
            'nomor_surah' => 114,
            'nama_surah' => 'An-Nas',
            'jumlah_ayat' => 6,
            'juz' => 30,
        ]);

        SetoranHafalan::create([
            'santri_id' => $santri->id,
            'surah_id' => $surah->id,
            'jenis' => 'ziyadah',
            'ayat_mulai' => 1,
            'ayat_selesai' => 6,
            'nilai' => 'Jayyid Jiddan',
            'tanggal_setoran' => Carbon::today('Asia/Jakarta'),
        ]);

        $this->actingAs($guru)
            ->get(route('guru.setoran.index'))
            ->assertStatus(200)
            ->assertSee('Jayyid Jiddan')
            ->assertDontSee('Mengulang');

        $this->actingAs($parentUser)
            ->get(route('parent.dashboard'))
            ->assertStatus(200)
            ->assertSee('Jayyid Jiddan (Baik Sekali)')
            ->assertDontSee('Mengulang');
    }

    public function test_orang_tua_table_summarizes_more_than_two_santri(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $parentUser = User::factory()->create(['role' => 'parent', 'name' => 'Wali Tiga Anak']);
        $orangTua = OrangTua::create(['user_id' => $parentUser->id]);

        foreach ([1, 2, 3] as $i) {
            Santri::create([
                'nis' => '202600'.$i,
                'nama_lengkap' => 'Anak Ke '.$i,
                'jenis_kelamin' => 'L',
                'jilid_kelas' => 'Jilid '.$i,
                'orang_tua_id' => $orangTua->id,
                'status_aktif' => true,
            ]);
        }

        $this->actingAs($superadmin)
            ->get(route('superadmin.orang_tua.index'))
            ->assertStatus(200)
            ->assertSee('Anak Ke 1')
            ->assertSee('Anak Ke 2')
            ->assertSee('+1 lainnya');
    }

    public function test_presensi_status_shows_draft_before_save_and_saved_after(): void
    {
        $guru = User::factory()->create(['role' => 'guru']);
        $santri = Santri::create([
            'nis' => '2026555',
            'nama_lengkap' => 'Santri Presensi',
            'jenis_kelamin' => 'P',
            'jilid_kelas' => 'Jilid 1',
            'status_aktif' => true,
        ]);

        $this->actingAs($guru)
            ->get(route('guru.presensi.index'))
            ->assertStatus(200)
            ->assertSee('Belum Disimpan (Default: Hadir)');

        Presensi::create([
            'santri_id' => $santri->id,
            'tanggal' => Carbon::today('Asia/Jakarta')->format('Y-m-d'),
            'status' => 'Hadir',
        ]);

        $this->actingAs($guru)
            ->get(route('guru.presensi.index'))
            ->assertStatus(200)
            ->assertSee('Sudah Disimpan');
    }

    public function test_surah_displays_multi_juz_range(): void
    {
        $alBaqarah = new Surah([
            'nomor_surah' => 2,
            'nama_surah' => 'Al-Baqarah',
            'jumlah_ayat' => 286,
            'juz' => 1,
        ]);

        $this->assertSame('Juz 1–3', $alBaqarah->juzDisplay());
    }

    public function test_parent_dashboard_does_not_show_100_percent_when_no_presensi_this_month(): void
    {
        $parentUser = User::factory()->create(['role' => 'parent']);
        $orangTua = OrangTua::create(['user_id' => $parentUser->id]);
        Santri::create([
            'nis' => '2026888',
            'nama_lengkap' => 'Santri Tanpa Presensi Bulan Ini',
            'jenis_kelamin' => 'L',
            'jilid_kelas' => 'Jilid 1',
            'orang_tua_id' => $orangTua->id,
            'status_aktif' => true,
        ]);

        $this->actingAs($parentUser)
            ->get(route('parent.dashboard'))
            ->assertStatus(200)
            ->assertSee('Belum ada data presensi bulan ini')
            ->assertDontSee('100%');
    }
}
