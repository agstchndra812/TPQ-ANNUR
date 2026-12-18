<?php

namespace Tests\Feature;

use App\Models\OrangTua;
use App\Models\Presensi;
use App\Models\Santri;
use App\Models\SetoranHafalan;
use App\Models\Surah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TpqAnnurSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $superadmin;
    protected User $guru;
    protected Surah $surahAnNaba;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superadmin = User::factory()->create([
            'role' => 'superadmin',
        ]);

        $this->guru = User::factory()->create([
            'role' => 'guru',
        ]);

        $this->surahAnNaba = Surah::create([
            'nomor_surah' => 78,
            'nama_surah' => "An-Naba'",
            'jumlah_ayat' => 40,
            'juz' => 30,
        ]);
    }

    public function test_superadmin_dashboard_and_surah_index_work(): void
    {
        $this->actingAs($this->superadmin)
            ->get(route('superadmin.dashboard'))
            ->assertStatus(200);

        $this->actingAs($this->superadmin)
            ->get(route('superadmin.surah.index', ['search' => 'Naba', 'juz' => 30]))
            ->assertStatus(200)
            ->assertSee("An-Naba'");
    }

    public function test_superadmin_full_crud_for_guru(): void
    {
        // Index & Create view
        $this->actingAs($this->superadmin)->get(route('superadmin.guru.index'))->assertStatus(200);
        $this->actingAs($this->superadmin)->get(route('superadmin.guru.create'))->assertStatus(200);

        // Store
        $storeResponse = $this->actingAs($this->superadmin)->post(route('superadmin.guru.store'), [
            'name' => "Ustadz Syafi'i",
            'email' => 'syafii@tpqannur.com',
            'password' => 'rahasia123',
        ]);
        $storeResponse->assertRedirect(route('superadmin.guru.index'));

        $createdGuru = User::where('email', 'syafii@tpqannur.com')->firstOrFail();
        $this->assertEquals('guru', $createdGuru->role);
        $this->assertTrue(Hash::check('rahasia123', $createdGuru->password));

        // Edit view & Update (without changing password, then with password)
        $this->actingAs($this->superadmin)->get(route('superadmin.guru.edit', $createdGuru))->assertStatus(200);

        $updateResponse = $this->actingAs($this->superadmin)->put(route('superadmin.guru.update', $createdGuru), [
            'name' => 'Ustadz Ahmad Syafii',
            'email' => 'syafii@tpqannur.com',
            'password' => '',
        ]);
        $updateResponse->assertRedirect(route('superadmin.guru.index'));
        $this->assertDatabaseHas('users', [
            'id' => $createdGuru->id,
            'name' => 'Ustadz Ahmad Syafii',
        ]);

        // Cannot edit or delete non-guru users via guru resource
        $this->actingAs($this->superadmin)->get(route('superadmin.guru.edit', $this->superadmin))->assertStatus(404);
        $this->actingAs($this->superadmin)->delete(route('superadmin.guru.destroy', $this->superadmin))->assertStatus(404);

        // Destroy
        $deleteResponse = $this->actingAs($this->superadmin)->delete(route('superadmin.guru.destroy', $createdGuru));
        $deleteResponse->assertRedirect(route('superadmin.guru.index'));
        $this->assertDatabaseMissing('users', ['id' => $createdGuru->id]);
    }

    public function test_superadmin_full_crud_for_santri(): void
    {
        $parentUser = User::factory()->create(['role' => 'parent']);
        $orangTua = OrangTua::create(['user_id' => $parentUser->id, 'no_hp' => '0811111111']);

        // Index & Create view
        $this->actingAs($this->superadmin)->get(route('superadmin.santri.index'))->assertStatus(200);
        $this->actingAs($this->superadmin)->get(route('superadmin.santri.create'))->assertStatus(200);

        // Store inactive santri (e.g. checkbox unchecked sending status_aktif = 0)
        $storeResponse = $this->actingAs($this->superadmin)->post(route('superadmin.santri.store'), [
            'nis' => '2026101',
            'nama_lengkap' => 'Ahmad Bilal',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bogor',
            'tanggal_lahir' => '2016-01-01',
            'jilid_kelas' => 'Jilid 3',
            'orang_tua_id' => $orangTua->id,
            'status_aktif' => '0',
        ]);

        $storeResponse->assertRedirect(route('superadmin.santri.index'));
        $santri = Santri::where('nis', '2026101')->firstOrFail();
        $this->assertFalse($santri->status_aktif);

        // Edit view & Update
        $this->actingAs($this->superadmin)->get(route('superadmin.santri.edit', $santri))->assertStatus(200);
        $updateResponse = $this->actingAs($this->superadmin)->put(route('superadmin.santri.update', $santri), [
            'nis' => '2026101',
            'nama_lengkap' => 'Ahmad Bilal Updated',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Depok',
            'tanggal_lahir' => '2016-01-01',
            'jilid_kelas' => 'Jilid 4',
            'orang_tua_id' => $orangTua->id,
            'status_aktif' => '1',
        ]);
        $updateResponse->assertRedirect(route('superadmin.santri.index'));
        $this->assertDatabaseHas('santri', [
            'id' => $santri->id,
            'nama_lengkap' => 'Ahmad Bilal Updated',
            'jilid_kelas' => 'Jilid 4',
            'status_aktif' => 1,
        ]);

        // Destroy
        $deleteResponse = $this->actingAs($this->superadmin)->delete(route('superadmin.santri.destroy', $santri));
        $deleteResponse->assertRedirect(route('superadmin.santri.index'));
        $this->assertDatabaseMissing('santri', ['id' => $santri->id]);
    }

    public function test_superadmin_full_crud_for_orang_tua(): void
    {
        // Index & Create view
        $this->actingAs($this->superadmin)->get(route('superadmin.orang_tua.index'))->assertStatus(200);
        $this->actingAs($this->superadmin)->get(route('superadmin.orang_tua.create'))->assertStatus(200);

        // Store
        $storeResponse = $this->actingAs($this->superadmin)->post(route('superadmin.orang_tua.store'), [
            'name' => 'Pak Usman',
            'email' => 'usman@gmail.com',
            'password' => 'password123',
            'no_hp' => '081234567899',
            'alamat' => 'Bogor Barat',
        ]);

        $storeResponse->assertRedirect(route('superadmin.orang_tua.index'));
        $user = User::where('email', 'usman@gmail.com')->firstOrFail();
        $orangTua = OrangTua::where('user_id', $user->id)->firstOrFail();

        // Search
        $this->actingAs($this->superadmin)
            ->get(route('superadmin.orang_tua.index', ['search' => 'Usman']))
            ->assertStatus(200)
            ->assertSee('Pak Usman');

        // Edit & Update
        $this->actingAs($this->superadmin)->get(route('superadmin.orang_tua.edit', $orangTua))->assertStatus(200);
        $updateResponse = $this->actingAs($this->superadmin)->put(route('superadmin.orang_tua.update', $orangTua), [
            'name' => 'H. Usman',
            'email' => 'usman@gmail.com',
            'password' => '',
            'no_hp' => '089999999999',
            'alamat' => 'Bogor Timur',
        ]);
        $updateResponse->assertRedirect(route('superadmin.orang_tua.index'));
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'H. Usman']);
        $this->assertDatabaseHas('orang_tua', ['id' => $orangTua->id, 'no_hp' => '089999999999']);

        // Destroy
        $deleteResponse = $this->actingAs($this->superadmin)->delete(route('superadmin.orang_tua.destroy', $orangTua));
        $deleteResponse->assertRedirect(route('superadmin.orang_tua.index'));
        $this->assertDatabaseMissing('orang_tua', ['id' => $orangTua->id]);
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_guru_can_save_update_and_recap_bulk_presensi(): void
    {
        $santri = Santri::create([
            'nis' => '2026102',
            'nama_lengkap' => 'Siti Aisyah',
            'jenis_kelamin' => 'P',
            'jilid_kelas' => 'Jilid 2',
            'status_aktif' => true,
        ]);

        $tanggal = '2026-10-28';

        // View presensi index
        $this->actingAs($this->guru)->get(route('guru.presensi.index'))->assertStatus(200);

        // Store presensi
        $response = $this->actingAs($this->guru)->post(route('guru.presensi.store'), [
            'tanggal' => $tanggal,
            'jilid' => 'Jilid 2',
            'presensi' => [
                0 => [
                    'santri_id' => $santri->id,
                    'status' => 'Hadir',
                    'keterangan' => 'Tepat waktu',
                ],
            ],
        ]);

        $response->assertRedirect(route('guru.presensi.index', ['tanggal' => $tanggal, 'jilid' => 'Jilid 2']));
        $this->assertTrue(Presensi::where('santri_id', $santri->id)->whereDate('tanggal', $tanggal)->exists());
        $this->assertDatabaseHas('presensi', [
            'santri_id' => $santri->id,
            'status' => 'Hadir',
            'keterangan' => 'Tepat waktu',
        ]);

        // Update presensi on same date (updateOrCreate)
        $this->actingAs($this->guru)->post(route('guru.presensi.store'), [
            'tanggal' => $tanggal,
            'presensi' => [
                0 => [
                    'santri_id' => $santri->id,
                    'status' => 'Izin',
                    'keterangan' => 'Acara keluarga',
                ],
            ],
        ])->assertRedirect(route('guru.presensi.index', ['tanggal' => $tanggal]));

        $this->assertDatabaseHas('presensi', [
            'santri_id' => $santri->id,
            'status' => 'Izin',
            'keterangan' => 'Acara keluarga',
        ]);

        // Reload presensi index for same date and confirm existing status & keterangan render
        $this->actingAs($this->guru)
            ->get(route('guru.presensi.index', ['tanggal' => $tanggal]))
            ->assertStatus(200)
            ->assertSee('Acara keluarga');

        // Rekap presensi
        $this->actingAs($this->guru)
            ->get(route('guru.presensi.rekap', ['bulan' => 10, 'tahun' => 2026]))
            ->assertStatus(200)
            ->assertSee('Siti Aisyah');
    }

    public function test_guru_full_crud_and_validation_for_setoran_hafalan(): void
    {
        $santri = Santri::create([
            'nis' => '2026103',
            'nama_lengkap' => 'Umar Wirahadi',
            'jenis_kelamin' => 'L',
            'jilid_kelas' => 'Jilid 4',
            'status_aktif' => true,
        ]);

        // Index & Create view
        $this->actingAs($this->guru)->get(route('guru.setoran.index'))->assertStatus(200);
        $this->actingAs($this->guru)->get(route('guru.setoran.create'))->assertStatus(200);

        // Validation: ayat_mulai & ayat_selesai required
        $this->actingAs($this->guru)->post(route('guru.setoran.store'), [
            'santri_id' => $santri->id,
            'surah_id' => $this->surahAnNaba->id,
            'jenis' => 'ziyadah',
            'ayat_mulai' => null,
            'ayat_selesai' => null,
            'nilai' => 'Mumtaz',
            'tanggal_setoran' => '2026-10-28',
        ])->assertSessionHasErrors(['ayat_mulai', 'ayat_selesai']);

        // Validation: ayat_selesai cannot exceed surah jumlah_ayat (40)
        $this->actingAs($this->guru)->post(route('guru.setoran.store'), [
            'santri_id' => $santri->id,
            'surah_id' => $this->surahAnNaba->id,
            'jenis' => 'ziyadah',
            'ayat_mulai' => 1,
            'ayat_selesai' => 50,
            'nilai' => 'Mumtaz',
            'tanggal_setoran' => '2026-10-28',
        ])->assertSessionHasErrors('ayat_selesai');

        // Validation: ayat_selesai must be >= ayat_mulai
        $this->actingAs($this->guru)->post(route('guru.setoran.store'), [
            'santri_id' => $santri->id,
            'surah_id' => $this->surahAnNaba->id,
            'jenis' => 'ziyadah',
            'ayat_mulai' => 15,
            'ayat_selesai' => 10,
            'nilai' => 'Mumtaz',
            'tanggal_setoran' => '2026-10-28',
        ])->assertSessionHasErrors('ayat_selesai');

        // Store valid setoran
        $storeResponse = $this->actingAs($this->guru)->post(route('guru.setoran.store'), [
            'santri_id' => $santri->id,
            'surah_id' => $this->surahAnNaba->id,
            'jenis' => 'ziyadah',
            'ayat_mulai' => 1,
            'ayat_selesai' => 10,
            'nilai' => 'Mumtaz',
            'catatan' => 'Sangat fasih',
            'tanggal_setoran' => '2026-10-28',
        ]);

        $storeResponse->assertRedirect(route('guru.setoran.index'));
        $setoran = SetoranHafalan::where('santri_id', $santri->id)->firstOrFail();

        // Edit & Update
        $this->actingAs($this->guru)->get(route('guru.setoran.edit', $setoran))->assertStatus(200);
        $updateResponse = $this->actingAs($this->guru)->put(route('guru.setoran.update', $setoran), [
            'santri_id' => $santri->id,
            'surah_id' => $this->surahAnNaba->id,
            'jenis' => 'murajaah',
            'ayat_mulai' => 1,
            'ayat_selesai' => 20,
            'nilai' => 'Jayyid',
            'catatan' => 'Lancar',
            'tanggal_setoran' => '2026-10-29',
        ]);
        $updateResponse->assertRedirect(route('guru.setoran.index'));
        $this->assertDatabaseHas('setoran_hafalan', [
            'id' => $setoran->id,
            'jenis' => 'murajaah',
            'ayat_selesai' => 20,
            'nilai' => 'Jayyid',
        ]);

        // Destroy
        $deleteResponse = $this->actingAs($this->guru)->delete(route('guru.setoran.destroy', $setoran));
        $deleteResponse->assertRedirect(route('guru.setoran.index'));
        $this->assertDatabaseMissing('setoran_hafalan', ['id' => $setoran->id]);
    }

    public function test_superadmin_can_view_laporan_and_generate_pdf_rapor(): void
    {
        $santri = Santri::create([
            'nis' => '2026105',
            'nama_lengkap' => 'Ali Zainal',
            'jenis_kelamin' => 'L',
            'jilid_kelas' => 'Jilid 3',
            'status_aktif' => true,
        ]);

        $this->actingAs($this->superadmin)
            ->get(route('superadmin.laporan.index'))
            ->assertStatus(200)
            ->assertSee('Ali Zainal');

        $response = $this->actingAs($this->superadmin)->get(route('superadmin.laporan.rapor', [
            'santri' => $santri->id,
            'bulan' => 10,
            'tahun' => 2026,
        ]));

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_parent_can_view_dashboard_and_generate_own_child_rapor(): void
    {
        $parentUser = User::factory()->create(['role' => 'parent']);
        $orangTua = OrangTua::create(['user_id' => $parentUser->id]);

        $child = Santri::create([
            'orang_tua_id' => $orangTua->id,
            'nis' => '2026106',
            'nama_lengkap' => 'Anak Kandung',
            'jenis_kelamin' => 'L',
            'jilid_kelas' => 'Jilid 2',
            'status_aktif' => true,
        ]);

        $response = $this->actingAs($parentUser)->get(route('parent.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Anak Kandung');

        $raporResponse = $this->actingAs($parentUser)->get(route('parent.rapor', [
            'santri' => $child->id,
            'bulan' => 10,
            'tahun' => 2026,
        ]));

        $raporResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $raporResponse->headers->get('content-type'));
    }

    public function test_parent_cannot_generate_other_parents_child_rapor(): void
    {
        $parentUser1 = User::factory()->create(['role' => 'parent']);
        OrangTua::create(['user_id' => $parentUser1->id]);

        $parentUser2 = User::factory()->create(['role' => 'parent']);
        $orangTua2 = OrangTua::create(['user_id' => $parentUser2->id]);

        $otherChild = Santri::create([
            'orang_tua_id' => $orangTua2->id,
            'nis' => '2026107',
            'nama_lengkap' => 'Anak Orang Lain',
            'jenis_kelamin' => 'P',
            'jilid_kelas' => 'Jilid 1',
            'status_aktif' => true,
        ]);

        $response = $this->actingAs($parentUser1)->get(route('parent.rapor', [
            'santri' => $otherChild->id,
            'bulan' => 10,
            'tahun' => 2026,
        ]));

        $response->assertStatus(403);
    }
}
