<?php

namespace App\Libraries;

class Penilaian
{
    public static function batas(): array
    {
        $rows = db_connect()->table('pengaturan')
            ->select('key, value')
            ->whereIn('key', ['nilai_min', 'nilai_max'])
            ->get()->getResultArray();
        $map = array_column($rows, 'value', 'key');

        return [(float) ($map['nilai_min'] ?? 0), (float) ($map['nilai_max'] ?? 100)];
    }
}