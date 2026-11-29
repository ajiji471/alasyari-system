<?php

namespace App\Libraries;

class ActivityLog
{
    public static function record(string $aksi, string $entitas, ?int $entitasId = null, ?string $detail = null): void
    {
        db_connect()->table('activity_log')->insert([
            'user_id'    => session()->get('user_id'),
            'aksi'       => $aksi,
            'entitas'    => $entitas,
            'entitas_id' => $entitasId,
            'detail'     => $detail,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}