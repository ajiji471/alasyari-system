<?php

namespace App\Libraries;

class Poin
{
    public const MANUAL = [
        'siswa_bertanya'      => ['key' => 'poin_siswa_bertanya', 'label' => 'Aktif bertanya'],
        'siswa_maju'          => ['key' => 'poin_siswa_maju', 'label' => 'Maju menjawab'],
        'siswa_tugas'         => ['key' => 'poin_siswa_tugas', 'label' => 'Mengerjakan tugas'],
        'siswa_tidak_menulis' => ['key' => 'poin_siswa_tidak_menulis', 'label' => 'Tidak menulis'],
        'siswa_tidur'         => ['key' => 'poin_siswa_tidur', 'label' => 'Tidur di kelas'],
        'siswa_main_hp'       => ['key' => 'poin_siswa_main_hp', 'label' => 'Main HP'],
        'siswa_sulit_diatur'  => ['key' => 'poin_siswa_sulit_diatur', 'label' => 'Susah diatur'],
    ];

    private const LABELS = [
        'guru_hadir'           => 'Hadir mengajar',
        'guru_peduli'          => 'Peduli siswa',
        'siswa_hadir'          => 'Hadir tepat waktu',
        'siswa_bolos'          => 'Bolos',
        'siswa_bertanya'       => 'Aktif bertanya',
        'siswa_maju'           => 'Maju menjawab',
        'siswa_tugas'          => 'Mengerjakan tugas',
        'siswa_tidak_menulis'  => 'Tidak menulis',
        'siswa_tidur'          => 'Tidur di kelas',
        'siswa_main_hp'        => 'Main HP',
        'siswa_sulit_diatur'   => 'Susah diatur',
        'pembiasaan'           => 'Pembiasaan',
    ];

    public static function nilai(string $key): int
    {
        $row = db_connect()->table('pengaturan')->select('value')->where('key', $key)->get()->getRowArray();

        return $row === null ? 0 : (int) $row['value'];
    }

    public static function manualOptions(): array
    {
        $options = [];
        foreach (self::MANUAL as $jenis => $config) {
            $options[$jenis] = [
                'label' => $config['label'],
                'nilai' => self::nilai($config['key']),
            ];
        }

        return $options;
    }

    public static function label(string $jenis): string
    {
        return self::LABELS[$jenis] ?? $jenis;
    }

    public static function tahunAktif(): ?array
    {
        return db_connect()->table('tahun_ajaran')->where('aktif', 1)->orderBy('id', 'desc')->get()->getRowArray();
    }

    public static function catat(array $data): int
    {
        $db = db_connect();
        $db->table('point_log')->insert($data);

        return (int) $db->insertID();
    }

    public static function aktif(int $agendaId, string $targetType, int $targetId, string $jenis): ?array
    {
        return db_connect()->table('point_log')
            ->where([
                'agenda_id'   => $agendaId,
                'target_type' => $targetType,
                'target_id'   => $targetId,
                'jenis'       => $jenis,
                'dibatalkan'  => 0,
            ])->get()->getRowArray();
    }

    public static function hitungAktif(int $agendaId, string $targetType, int $targetId, string $jenis): int
    {
        return db_connect()->table('point_log')
            ->where([
                'agenda_id'   => $agendaId,
                'target_type' => $targetType,
                'target_id'   => $targetId,
                'jenis'       => $jenis,
                'dibatalkan'  => 0,
            ])->countAllResults();
    }

    public static function batalkan(int $pointId, int $userId, string $alasan): void
    {
        db_connect()->table('point_log')->where('id', $pointId)->update([
            'dibatalkan'     => 1,
            'dibatalkan_by'  => $userId,
            'dibatalkan_at'  => date('Y-m-d H:i:s'),
            'alasan_batal'   => $alasan,
        ]);
    }
}