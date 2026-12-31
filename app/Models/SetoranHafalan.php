<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SetoranHafalan extends Model
{
    use HasFactory;

    protected $table = 'setoran_hafalan';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'santri_id',
        'surah_id',
        'jenis',
        'ayat_mulai',
        'ayat_selesai',
        'nilai',
        'catatan',
        'tanggal_setoran',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_setoran' => 'date',
        ];
    }

    /**
     * Santri who submitted the memorization.
     */
    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }

    /**
     * Surah that was memorized.
     */
    public function surah(): BelongsTo
    {
        return $this->belongsTo(Surah::class, 'surah_id');
    }

    /**
     * Return consistent display metadata for penilaian (nilai) across all panels.
     *
     * @return array{label: string, parent_label: string, tone: string}
     */
    public function nilaiMeta(): array
    {
        return match (trim((string) $this->nilai)) {
            'Mumtaz' => [
                'label' => 'Mumtaz',
                'parent_label' => 'Mumtaz (Sangat Lancar)',
                'tone' => 'success',
            ],
            'Jayyid Jiddan' => [
                'label' => 'Jayyid Jiddan',
                'parent_label' => 'Jayyid Jiddan (Baik Sekali)',
                'tone' => 'primary',
            ],
            'Jayyid' => [
                'label' => 'Jayyid',
                'parent_label' => 'Jayyid (Lancar)',
                'tone' => 'neutral',
            ],
            'Mengulang' => [
                'label' => 'Mengulang',
                'parent_label' => 'Mengulang',
                'tone' => 'warning',
            ],
            default => [
                'label' => '-',
                'parent_label' => '-',
                'tone' => 'muted',
            ],
        };
    }

    /**
     * Return consistent semantic tone for attendance percentage.
     *
     * @return array{tone: string, label: string}
     */
    public static function attendanceMeta(float $percentage): array
    {
        if ($percentage >= 90) {
            return ['tone' => 'success', 'label' => 'Sangat Baik'];
        }
        if ($percentage >= 75) {
            return ['tone' => 'primary', 'label' => 'Baik'];
        }
        if ($percentage >= 60) {
            return ['tone' => 'warning', 'label' => 'Perlu Perhatian'];
        }

        return ['tone' => 'danger', 'label' => 'Kurang'];
    }
}

