<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Surah extends Model
{
    use HasFactory;

    protected $table = 'surah';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'nomor_surah',
        'nama_surah',
        'jumlah_ayat',
        'juz',
    ];

    /**
     * Get setoran records referencing this surah.
     */
    public function setoranHafalan(): HasMany
    {
        return $this->hasMany(SetoranHafalan::class, 'surah_id');
    }

    /**
     * Return Juz range string for multi-juz surahs, or single Juz.
     */
    public function juzDisplay(): string
    {
        $multiJuzRanges = [
            2 => '1–3',
            3 => '3–4',
            4 => '4–6',
            5 => '6–7',
            6 => '7–8',
            7 => '8–9',
            8 => '9–10',
            9 => '10–11',
            10 => '11',
            11 => '11–12',
            12 => '12–13',
            14 => '13',
            15 => '14',
            16 => '14',
            17 => '15',
            18 => '15–16',
            19 => '16',
            20 => '16',
            21 => '17',
            22 => '17',
            23 => '18',
            24 => '18',
            25 => '18–19',
            26 => '19',
            27 => '19–20',
            28 => '20',
            29 => '20–21',
            30 => '21',
            33 => '21–22',
            34 => '22',
            35 => '22',
            36 => '22–23',
            37 => '23',
            38 => '23',
            39 => '23–24',
            40 => '24',
            41 => '24–25',
            42 => '25',
            45 => '25',
            46 => '26',
            51 => '26–27',
            57 => '27',
            58 => '28',
            67 => '29',
            78 => '30',
        ];

        $range = $multiJuzRanges[(int) $this->nomor_surah] ?? (string) $this->juz;

        return 'Juz '.$range;
    }
}

