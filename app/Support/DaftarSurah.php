<?php

namespace App\Support;

class DaftarSurah
{
    /**
     * Seluruh 114 Surah dalam Al-Qur'an dengan nomor, nama, dan jumlah ayat.
     *
     * @return array<int, array{nomor: int, nama: string, label: string, jumlah_ayat: int}>
     */
    public static function all(): array
    {
        return [
            ['nomor' => 1, 'nama' => 'Al-Fatihah', 'label' => '1. Al-Fatihah (7 Ayat)', 'jumlah_ayat' => 7],
            ['nomor' => 2, 'nama' => 'Al-Baqarah', 'label' => '2. Al-Baqarah (286 Ayat)', 'jumlah_ayat' => 286],
            ['nomor' => 3, 'nama' => 'Al-Imran', 'label' => '3. Ali \'Imran (200 Ayat)', 'jumlah_ayat' => 200],
            ['nomor' => 4, 'nama' => 'An-Nisa', 'label' => '4. An-Nisa\' (176 Ayat)', 'jumlah_ayat' => 176],
            ['nomor' => 5, 'nama' => 'Al-Ma\'idah', 'label' => '5. Al-Ma\'idah (120 Ayat)', 'jumlah_ayat' => 120],
            ['nomor' => 6, 'nama' => 'Al-An\'am', 'label' => '6. Al-An\'am (165 Ayat)', 'jumlah_ayat' => 165],
            ['nomor' => 7, 'nama' => 'Al-A\'raf', 'label' => '7. Al-A\'raf (206 Ayat)', 'jumlah_ayat' => 206],
            ['nomor' => 8, 'nama' => 'Al-Anfal', 'label' => '8. Al-Anfal (75 Ayat)', 'jumlah_ayat' => 75],
            ['nomor' => 9, 'nama' => 'At-Taubah', 'label' => '9. At-Taubah (129 Ayat)', 'jumlah_ayat' => 129],
            ['nomor' => 10, 'nama' => 'Yunus', 'label' => '10. Yunus (109 Ayat)', 'jumlah_ayat' => 109],
            ['nomor' => 11, 'nama' => 'Hud', 'label' => '11. Hud (123 Ayat)', 'jumlah_ayat' => 123],
            ['nomor' => 12, 'nama' => 'Yusuf', 'label' => '12. Yusuf (111 Ayat)', 'jumlah_ayat' => 111],
            ['nomor' => 13, 'nama' => 'Ar-Ra\'d', 'label' => '13. Ar-Ra\'d (43 Ayat)', 'jumlah_ayat' => 43],
            ['nomor' => 14, 'nama' => 'Ibrahim', 'label' => '14. Ibrahim (52 Ayat)', 'jumlah_ayat' => 52],
            ['nomor' => 15, 'nama' => 'Al-Hijr', 'label' => '15. Al-Hijr (99 Ayat)', 'jumlah_ayat' => 99],
            ['nomor' => 16, 'nama' => 'An-Nahl', 'label' => '16. An-Nahl (128 Ayat)', 'jumlah_ayat' => 128],
            ['nomor' => 17, 'nama' => 'Al-Isra\'', 'label' => '17. Al-Isra\' (111 Ayat)', 'jumlah_ayat' => 111],
            ['nomor' => 18, 'nama' => 'Al-Kahf', 'label' => '18. Al-Kahf (110 Ayat)', 'jumlah_ayat' => 110],
            ['nomor' => 19, 'nama' => 'Maryam', 'label' => '19. Maryam (98 Ayat)', 'jumlah_ayat' => 98],
            ['nomor' => 20, 'nama' => 'Ta-Ha', 'label' => '20. Ta-Ha (135 Ayat)', 'jumlah_ayat' => 135],
            ['nomor' => 21, 'nama' => 'Al-Anbiya\'', 'label' => '21. Al-Anbiya\' (112 Ayat)', 'jumlah_ayat' => 112],
            ['nomor' => 22, 'nama' => 'Al-Hajj', 'label' => '22. Al-Hajj (78 Ayat)', 'jumlah_ayat' => 78],
            ['nomor' => 23, 'nama' => 'Al-Mu\'minun', 'label' => '23. Al-Mu\'minun (118 Ayat)', 'jumlah_ayat' => 118],
            ['nomor' => 24, 'nama' => 'An-Nur', 'label' => '24. An-Nur (64 Ayat)', 'jumlah_ayat' => 64],
            ['nomor' => 25, 'nama' => 'Al-Furqan', 'label' => '25. Al-Furqan (77 Ayat)', 'jumlah_ayat' => 77],
            ['nomor' => 26, 'nama' => 'Asy-Syu\'ara\'', 'label' => '26. Asy-Syu\'ara\' (227 Ayat)', 'jumlah_ayat' => 227],
            ['nomor' => 27, 'nama' => 'An-Naml', 'label' => '27. An-Naml (93 Ayat)', 'jumlah_ayat' => 93],
            ['nomor' => 28, 'nama' => 'Al-Qashash', 'label' => '28. Al-Qashash (88 Ayat)', 'jumlah_ayat' => 88],
            ['nomor' => 29, 'nama' => 'Al-\'Ankabut', 'label' => '29. Al-\'Ankabut (69 Ayat)', 'jumlah_ayat' => 69],
            ['nomor' => 30, 'nama' => 'Ar-Rum', 'label' => '30. Ar-Rum (60 Ayat)', 'jumlah_ayat' => 60],
            ['nomor' => 31, 'nama' => 'Luqman', 'label' => '31. Luqman (34 Ayat)', 'jumlah_ayat' => 34],
            ['nomor' => 32, 'nama' => 'As-Sajdah', 'label' => '32. As-Sajdah (30 Ayat)', 'jumlah_ayat' => 30],
            ['nomor' => 33, 'nama' => 'Al-Ahzab', 'label' => '33. Al-Ahzab (73 Ayat)', 'jumlah_ayat' => 73],
            ['nomor' => 34, 'nama' => 'Saba\'', 'label' => '34. Saba\' (54 Ayat)', 'jumlah_ayat' => 54],
            ['nomor' => 35, 'nama' => 'Fathir', 'label' => '35. Fathir (45 Ayat)', 'jumlah_ayat' => 45],
            ['nomor' => 36, 'nama' => 'Ya-Sin', 'label' => '36. Ya-Sin (83 Ayat)', 'jumlah_ayat' => 83],
            ['nomor' => 37, 'nama' => 'Ash-Shaffat', 'label' => '37. Ash-Shaffat (182 Ayat)', 'jumlah_ayat' => 182],
            ['nomor' => 38, 'nama' => 'Shad', 'label' => '38. Shad (88 Ayat)', 'jumlah_ayat' => 88],
            ['nomor' => 39, 'nama' => 'Az-Zumar', 'label' => '39. Az-Zumar (75 Ayat)', 'jumlah_ayat' => 75],
            ['nomor' => 40, 'nama' => 'Ghafir', 'label' => '40. Ghafir (85 Ayat)', 'jumlah_ayat' => 85],
            ['nomor' => 41, 'nama' => 'Fushshilat', 'label' => '41. Fushshilat (54 Ayat)', 'jumlah_ayat' => 54],
            ['nomor' => 42, 'nama' => 'Asy-Syura', 'label' => '42. Asy-Syura (53 Ayat)', 'jumlah_ayat' => 53],
            ['nomor' => 43, 'nama' => 'Az-Zukhruf', 'label' => '43. Az-Zukhruf (89 Ayat)', 'jumlah_ayat' => 89],
            ['nomor' => 44, 'nama' => 'Ad-Dukhan', 'label' => '44. Ad-Dukhan (59 Ayat)', 'jumlah_ayat' => 59],
            ['nomor' => 45, 'nama' => 'Al-Jatsiyah', 'label' => '45. Al-Jatsiyah (37 Ayat)', 'jumlah_ayat' => 37],
            ['nomor' => 46, 'nama' => 'Al-Ahqaf', 'label' => '46. Al-Ahqaf (35 Ayat)', 'jumlah_ayat' => 35],
            ['nomor' => 47, 'nama' => 'Muhammad', 'label' => '47. Muhammad (38 Ayat)', 'jumlah_ayat' => 38],
            ['nomor' => 48, 'nama' => 'Al-Fath', 'label' => '48. Al-Fath (29 Ayat)', 'jumlah_ayat' => 29],
            ['nomor' => 49, 'nama' => 'Al-Hujurat', 'label' => '49. Al-Hujurat (18 Ayat)', 'jumlah_ayat' => 18],
            ['nomor' => 50, 'nama' => 'Qaf', 'label' => '50. Qaf (45 Ayat)', 'jumlah_ayat' => 45],
            ['nomor' => 51, 'nama' => 'Adz-Dzariyat', 'label' => '51. Adz-Dzariyat (60 Ayat)', 'jumlah_ayat' => 60],
            ['nomor' => 52, 'nama' => 'Ath-Thur', 'label' => '52. Ath-Thur (49 Ayat)', 'jumlah_ayat' => 49],
            ['nomor' => 53, 'nama' => 'An-Najm', 'label' => '53. An-Najm (62 Ayat)', 'jumlah_ayat' => 62],
            ['nomor' => 54, 'nama' => 'Al-Qamar', 'label' => '54. Al-Qamar (55 Ayat)', 'jumlah_ayat' => 55],
            ['nomor' => 55, 'nama' => 'Ar-Rahman', 'label' => '55. Ar-Rahman (78 Ayat)', 'jumlah_ayat' => 78],
            ['nomor' => 56, 'nama' => 'Al-Waqi\'ah', 'label' => '56. Al-Waqi\'ah (96 Ayat)', 'jumlah_ayat' => 96],
            ['nomor' => 57, 'nama' => 'Al-Hadid', 'label' => '57. Al-Hadid (29 Ayat)', 'jumlah_ayat' => 29],
            ['nomor' => 58, 'nama' => 'Al-Mujadilah', 'label' => '58. Al-Mujadilah (22 Ayat)', 'jumlah_ayat' => 22],
            ['nomor' => 59, 'nama' => 'Al-Hasyr', 'label' => '59. Al-Hasyr (24 Ayat)', 'jumlah_ayat' => 24],
            ['nomor' => 60, 'nama' => 'Al-Mumtahanah', 'label' => '60. Al-Mumtahanah (13 Ayat)', 'jumlah_ayat' => 13],
            ['nomor' => 61, 'nama' => 'Ash-Shaff', 'label' => '61. Ash-Shaff (14 Ayat)', 'jumlah_ayat' => 14],
            ['nomor' => 62, 'nama' => 'Al-Jumu\'ah', 'label' => '62. Al-Jumu\'ah (11 Ayat)', 'jumlah_ayat' => 11],
            ['nomor' => 63, 'nama' => 'Al-Munafiqun', 'label' => '63. Al-Munafiqun (11 Ayat)', 'jumlah_ayat' => 11],
            ['nomor' => 64, 'nama' => 'At-Taghabun', 'label' => '64. At-Taghabun (18 Ayat)', 'jumlah_ayat' => 18],
            ['nomor' => 65, 'nama' => 'Ath-Thalaq', 'label' => '65. Ath-Thalaq (12 Ayat)', 'jumlah_ayat' => 12],
            ['nomor' => 66, 'nama' => 'At-Tahrim', 'label' => '66. At-Tahrim (12 Ayat)', 'jumlah_ayat' => 12],
            ['nomor' => 67, 'nama' => 'Al-Mulk', 'label' => '67. Al-Mulk (30 Ayat)', 'jumlah_ayat' => 30],
            ['nomor' => 68, 'nama' => 'Al-Qalam', 'label' => '68. Al-Qalam (52 Ayat)', 'jumlah_ayat' => 52],
            ['nomor' => 69, 'nama' => 'Al-Haqqah', 'label' => '69. Al-Haqqah (52 Ayat)', 'jumlah_ayat' => 52],
            ['nomor' => 70, 'nama' => 'Al-Ma\'arij', 'label' => '70. Al-Ma\'arij (44 Ayat)', 'jumlah_ayat' => 44],
            ['nomor' => 71, 'nama' => 'Nuh', 'label' => '71. Nuh (28 Ayat)', 'jumlah_ayat' => 28],
            ['nomor' => 72, 'nama' => 'Al-Jinn', 'label' => '72. Al-Jinn (28 Ayat)', 'jumlah_ayat' => 28],
            ['nomor' => 73, 'nama' => 'Al-Muzzammil', 'label' => '73. Al-Muzzammil (20 Ayat)', 'jumlah_ayat' => 20],
            ['nomor' => 74, 'nama' => 'Al-Muddatstsir', 'label' => '74. Al-Muddatstsir (56 Ayat)', 'jumlah_ayat' => 56],
            ['nomor' => 75, 'nama' => 'Al-Qiyamah', 'label' => '75. Al-Qiyamah (40 Ayat)', 'jumlah_ayat' => 40],
            ['nomor' => 76, 'nama' => 'Al-Insan', 'label' => '76. Al-Insan (31 Ayat)', 'jumlah_ayat' => 31],
            ['nomor' => 77, 'nama' => 'Al-Mursalat', 'label' => '77. Al-Mursalat (50 Ayat)', 'jumlah_ayat' => 50],
            ['nomor' => 78, 'nama' => 'An-Naba\'', 'label' => '78. An-Naba\' (40 Ayat)', 'jumlah_ayat' => 40],
            ['nomor' => 79, 'nama' => 'An-Nazi\'at', 'label' => '79. An-Nazi\'at (46 Ayat)', 'jumlah_ayat' => 46],
            ['nomor' => 80, 'nama' => '\'Abasa', 'label' => '80. \'Abasa (42 Ayat)', 'jumlah_ayat' => 42],
            ['nomor' => 81, 'nama' => 'At-Takwir', 'label' => '81. At-Takwir (29 Ayat)', 'jumlah_ayat' => 29],
            ['nomor' => 82, 'nama' => 'Al-Infithar', 'label' => '82. Al-Infithar (19 Ayat)', 'jumlah_ayat' => 19],
            ['nomor' => 83, 'nama' => 'Al-Muthaffifin', 'label' => '83. Al-Muthaffifin (36 Ayat)', 'jumlah_ayat' => 36],
            ['nomor' => 84, 'nama' => 'Al-Insyiqaq', 'label' => '84. Al-Insyiqaq (25 Ayat)', 'jumlah_ayat' => 25],
            ['nomor' => 85, 'nama' => 'Al-Buruj', 'label' => '85. Al-Buruj (22 Ayat)', 'jumlah_ayat' => 22],
            ['nomor' => 86, 'nama' => 'Ath-Thariq', 'label' => '86. Ath-Thariq (17 Ayat)', 'jumlah_ayat' => 17],
            ['nomor' => 87, 'nama' => 'Al-A\'la', 'label' => '87. Al-A\'la (19 Ayat)', 'jumlah_ayat' => 19],
            ['nomor' => 88, 'nama' => 'Al-Ghasyiyah', 'label' => '88. Al-Ghasyiyah (26 Ayat)', 'jumlah_ayat' => 26],
            ['nomor' => 89, 'nama' => 'Al-Fajr', 'label' => '89. Al-Fajr (30 Ayat)', 'jumlah_ayat' => 30],
            ['nomor' => 90, 'nama' => 'Al-Balad', 'label' => '90. Al-Balad (20 Ayat)', 'jumlah_ayat' => 20],
            ['nomor' => 91, 'nama' => 'Asy-Syams', 'label' => '91. Asy-Syams (15 Ayat)', 'jumlah_ayat' => 15],
            ['nomor' => 92, 'nama' => 'Al-Lail', 'label' => '92. Al-Lail (21 Ayat)', 'jumlah_ayat' => 21],
            ['nomor' => 93, 'nama' => 'Adh-Dhuha', 'label' => '93. Adh-Dhuha (11 Ayat)', 'jumlah_ayat' => 11],
            ['nomor' => 94, 'nama' => 'Asy-Syarh', 'label' => '94. Asy-Syarh (8 Ayat)', 'jumlah_ayat' => 8],
            ['nomor' => 95, 'nama' => 'At-Tin', 'label' => '95. At-Tin (8 Ayat)', 'jumlah_ayat' => 8],
            ['nomor' => 96, 'nama' => 'Al-\'Alaq', 'label' => '96. Al-\'Alaq (19 Ayat)', 'jumlah_ayat' => 19],
            ['nomor' => 97, 'nama' => 'Al-Qadr', 'label' => '97. Al-Qadr (5 Ayat)', 'jumlah_ayat' => 5],
            ['nomor' => 98, 'nama' => 'Al-Bayyinah', 'label' => '98. Al-Bayyinah (8 Ayat)', 'jumlah_ayat' => 8],
            ['nomor' => 99, 'nama' => 'Az-Zalzalah', 'label' => '99. Az-Zalzalah (8 Ayat)', 'jumlah_ayat' => 8],
            ['nomor' => 100, 'nama' => 'Al-\'Adiyat', 'label' => '100. Al-\'Adiyat (11 Ayat)', 'jumlah_ayat' => 11],
            ['nomor' => 101, 'nama' => 'Al-Qari\'ah', 'label' => '101. Al-Qari\'ah (11 Ayat)', 'jumlah_ayat' => 11],
            ['nomor' => 102, 'nama' => 'At-Takatsur', 'label' => '102. At-Takatsur (8 Ayat)', 'jumlah_ayat' => 8],
            ['nomor' => 103, 'nama' => 'Al-\'Ashr', 'label' => '103. Al-\'Ashr (3 Ayat)', 'jumlah_ayat' => 3],
            ['nomor' => 104, 'nama' => 'Al-Humazah', 'label' => '104. Al-Humazah (9 Ayat)', 'jumlah_ayat' => 9],
            ['nomor' => 105, 'nama' => 'Al-Fil', 'label' => '105. Al-Fil (5 Ayat)', 'jumlah_ayat' => 5],
            ['nomor' => 106, 'nama' => 'Quraisy', 'label' => '106. Quraisy (4 Ayat)', 'jumlah_ayat' => 4],
            ['nomor' => 107, 'nama' => 'Al-Ma\'un', 'label' => '107. Al-Ma\'un (7 Ayat)', 'jumlah_ayat' => 7],
            ['nomor' => 108, 'nama' => 'Al-Kautsar', 'label' => '108. Al-Kautsar (3 Ayat)', 'jumlah_ayat' => 3],
            ['nomor' => 109, 'nama' => 'Al-Kafirun', 'label' => '109. Al-Kafirun (6 Ayat)', 'jumlah_ayat' => 6],
            ['nomor' => 110, 'nama' => 'An-Nashr', 'label' => '110. An-Nashr (3 Ayat)', 'jumlah_ayat' => 3],
            ['nomor' => 111, 'nama' => 'Al-Lahab', 'label' => '111. Al-Lahab (5 Ayat)', 'jumlah_ayat' => 5],
            ['nomor' => 112, 'nama' => 'Al-Ikhlash', 'label' => '112. Al-Ikhlash (4 Ayat)', 'jumlah_ayat' => 4],
            ['nomor' => 113, 'nama' => 'Al-Falaq', 'label' => '113. Al-Falaq (5 Ayat)', 'jumlah_ayat' => 5],
            ['nomor' => 114, 'nama' => 'An-Nas', 'label' => '114. An-Nas (6 Ayat)', 'jumlah_ayat' => 6],
        ];
    }

    /**
     * Cari surah berdasarkan nama (case-insensitive & toleran karakter).
     */
    public static function findByName(string $name): ?array
    {
        $normalized = strtolower(trim(str_replace(["'", '’', '`', '-', ' '], '', $name)));

        foreach (static::all() as $item) {
            $itemNormalized = strtolower(trim(str_replace(["'", '’', '`', '-', ' '], '', $item['nama'])));
            if ($itemNormalized === $normalized) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Dapatkan jumlah ayat berdasarkan nama surah.
     */
    public static function maxAyat(string $name, int $default = 286): int
    {
        $found = static::findByName($name);

        return $found ? $found['jumlah_ayat'] : $default;
    }

    /**
     * Hitung total ayat antara rentang surah mulai & selesai.
     */
    public static function hitungJumlahAyat(string $surahMulai, int $ayatMulai, ?string $surahSelesai = null, ?int $ayatSelesai = null): int
    {
        $surahSelesai = $surahSelesai ?: $surahMulai;
        $ayatSelesai = $ayatSelesai ?: $ayatMulai;

        if ($surahMulai === $surahSelesai) {
            return max(1, $ayatSelesai - $ayatMulai + 1);
        }

        $all = static::all();
        $startIdx = null;
        $endIdx = null;

        foreach ($all as $idx => $s) {
            if ($s['nama'] === $surahMulai) {
                $startIdx = $idx;
            }
            if ($s['nama'] === $surahSelesai) {
                $endIdx = $idx;
            }
        }

        if ($startIdx === null || $endIdx === null || $startIdx > $endIdx) {
            return max(1, $ayatSelesai - $ayatMulai + 1);
        }

        $total = 0;
        for ($i = $startIdx; $i <= $endIdx; $i++) {
            $surahMax = $all[$i]['jumlah_ayat'];
            if ($i === $startIdx) {
                $total += max(0, $surahMax - $ayatMulai + 1);
            } elseif ($i === $endIdx) {
                $total += min($surahMax, $ayatSelesai);
            } else {
                $total += $surahMax;
            }
        }

        return max(1, $total);
    }
}
