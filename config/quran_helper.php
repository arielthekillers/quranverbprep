<?php

if (!function_exists('normalisasi_arab')) {
    /**
     * Menghapus harakat, tanwin, syaddah, sukun, dan tatweel,
     * serta menormalkan variasi alif untuk pencarian Arab tanpa harakat.
     */
    function normalisasi_arab(string $text): string
    {
        $plain = preg_replace('/[\x{064B}-\x{065F}\x{0670}\x{0640}]/u', '', $text);
        if ($plain === null) {
            $plain = $text;
        }
        return str_replace(['أ', 'إ', 'آ', 'ٱ'], 'ا', trim($plain));
    }
}

if (!function_exists('get_surah_ayah_counts')) {
    /**
     * Jumlah ayat maksimal untuk masing-masing dari 114 surah Al-Qur'an.
     */
    function get_surah_ayah_counts(): array
    {
        return [
            1 => 7, 2 => 286, 3 => 200, 4 => 176, 5 => 120, 6 => 165, 7 => 206, 8 => 75, 9 => 129, 10 => 109,
            11 => 123, 12 => 111, 13 => 43, 14 => 52, 15 => 99, 16 => 128, 17 => 111, 18 => 110, 19 => 98, 20 => 135,
            21 => 112, 22 => 78, 23 => 118, 24 => 64, 25 => 77, 26 => 227, 27 => 93, 28 => 88, 29 => 69, 30 => 60,
            31 => 34, 32 => 30, 33 => 73, 34 => 54, 35 => 45, 36 => 83, 37 => 182, 38 => 88, 39 => 75, 40 => 85,
            41 => 54, 42 => 53, 43 => 89, 44 => 59, 45 => 37, 46 => 35, 47 => 38, 48 => 29, 49 => 18, 50 => 45,
            51 => 60, 52 => 49, 53 => 62, 54 => 55, 55 => 78, 56 => 96, 57 => 29, 58 => 22, 59 => 24, 60 => 13,
            61 => 14, 62 => 11, 63 => 11, 64 => 18, 65 => 12, 66 => 12, 67 => 30, 68 => 52, 69 => 52, 70 => 44,
            71 => 28, 72 => 28, 73 => 20, 74 => 56, 75 => 40, 76 => 31, 77 => 50, 78 => 40, 79 => 46, 80 => 42,
            81 => 29, 82 => 19, 83 => 36, 84 => 25, 85 => 22, 86 => 17, 87 => 19, 88 => 26, 89 => 30, 90 => 20,
            91 => 15, 92 => 21, 93 => 11, 94 => 8, 95 => 8, 96 => 19, 97 => 5, 98 => 8, 99 => 8, 100 => 11,
            101 => 11, 102 => 8, 103 => 3, 104 => 9, 105 => 5, 106 => 4, 107 => 7, 108 => 3, 109 => 6, 110 => 3,
            111 => 5, 112 => 4, 113 => 5, 114 => 6,
        ];
    }
}

if (!function_exists('is_valid_surah_ayah')) {
    function is_valid_surah_ayah(int $surah, int $ayat): bool
    {
        $counts = get_surah_ayah_counts();
        return isset($counts[$surah]) && $ayat >= 1 && $ayat <= $counts[$surah];
    }
}

if (!function_exists('fetch_ayah_from_api')) {
    /**
     * Mengambil teks Arab, terjemahan Indonesia, dan URL audio murottal dari api.alquran.cloud.
     */
    function fetch_ayah_from_api(int $surat, int $ayat, string $translation = 'id.indonesian'): array
    {
        $fetchJson = static function (string $url): ?array {
            if (function_exists('curl_init')) {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 5);
                $response = curl_exec($ch);
                $err = curl_errno($ch);
                curl_close($ch);
                if ($err !== 0 || $response === false) {
                    return null;
                }
                return json_decode($response, true);
            }
            $ctx = stream_context_create(['http' => ['timeout' => 5]]);
            $response = @file_get_contents($url, false, $ctx);
            return $response !== false ? json_decode($response, true) : null;
        };

        // Ambil teks Arab + audio dalam 1 endpoint multi-edisi jika memungkinkan, atau endpoint terpisah
        $dataMulti = $fetchJson("https://api.alquran.cloud/v1/ayah/{$surat}:{$ayat}/editions/quran-uthmani,{$translation},ar.alafasy");
        if ($dataMulti && ($dataMulti['code'] ?? 0) == 200 && !empty($dataMulti['data']) && is_array($dataMulti['data'])) {
            $arab = $dataMulti['data'][0]['text'] ?? '-';
            $terjemah = $dataMulti['data'][1]['text'] ?? '-';
            $audio = $dataMulti['data'][2]['audio'] ?? '';
            return ['text' => $arab, 'translation' => $terjemah, 'audio' => $audio];
        }

        return ['text' => '-', 'translation' => '-', 'audio' => ''];
    }
}

if (!function_exists('ensure_linguazuban_schema')) {
    /**
     * Memastikan kolom-kolom baru tersedia di database produksi (idempotent).
     */
    function ensure_linguazuban_schema(mysqli $conn): void
    {
        if (!empty($_SESSION['schema_v2_checked'])) {
            return;
        }

        $existing = [];
        $res = $conn->query("
            SELECT TABLE_NAME, COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME IN ('verbs', 'preposisi', 'masukan')
        ");
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $existing[$r['TABLE_NAME'] . '.' . $r['COLUMN_NAME']] = true;
            }
        }

        $migrations = [
            ['verbs', 'kata_plain', "ALTER TABLE verbs ADD COLUMN kata_plain VARCHAR(100) NULL AFTER kata"],
            ['verbs', 'akar_kata', "ALTER TABLE verbs ADD COLUMN akar_kata VARCHAR(50) NULL AFTER arti"],
            ['verbs', 'wazan', "ALTER TABLE verbs ADD COLUMN wazan VARCHAR(50) NULL AFTER akar_kata"],
            ['verbs', 'madhi', "ALTER TABLE verbs ADD COLUMN madhi VARCHAR(100) NULL AFTER wazan"],
            ['verbs', 'mudhari', "ALTER TABLE verbs ADD COLUMN mudhari VARCHAR(100) NULL AFTER madhi"],
            ['verbs', 'mashdar', "ALTER TABLE verbs ADD COLUMN mashdar VARCHAR(100) NULL AFTER mudhari"],
            ['preposisi', 'teks_ayat', "ALTER TABLE preposisi ADD COLUMN teks_ayat TEXT NULL AFTER arti_kalimat"],
            ['preposisi', 'terjemahan_ayat', "ALTER TABLE preposisi ADD COLUMN terjemahan_ayat TEXT NULL AFTER teks_ayat"],
            ['preposisi', 'audio_url', "ALTER TABLE preposisi ADD COLUMN audio_url VARCHAR(255) NULL AFTER terjemahan_ayat"],
            ['masukan', 'status', "ALTER TABLE masukan ADD COLUMN status ENUM('baru','dibaca') NOT NULL DEFAULT 'baru' AFTER pesan"],
        ];

        foreach ($migrations as [$table, $col, $sql]) {
            if (!isset($existing[$table . '.' . $col])) {
                try {
                    $conn->query($sql);
                } catch (\Throwable $e) {
                    error_log("Schema migration skip {$table}.{$col}: " . $e->getMessage());
                }
            }
        }

        // Backfill kata_plain jika masih ada yang NULL
        try {
            $resNull = $conn->query("SELECT id, kata FROM verbs WHERE kata_plain IS NULL OR kata_plain = ''");
            if ($resNull && $resNull->num_rows > 0) {
                $upd = $conn->prepare("UPDATE verbs SET kata_plain = ? WHERE id = ?");
                while ($row = $resNull->fetch_assoc()) {
                    $plain = normalisasi_arab($row['kata']);
                    $upd->bind_param("si", $plain, $row['id']);
                    $upd->execute();
                }
                $upd->close();
            }
        } catch (\Throwable $e) {
            error_log("Backfill kata_plain skip: " . $e->getMessage());
        }

        $_SESSION['schema_v2_checked'] = true;
    }
}
