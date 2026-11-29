<?php

namespace App\Libraries;

class Accounts
{
    public static function hash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function usernameFromName(string $nama): string
    {
        $first = preg_split('/\s+/', trim($nama))[0] ?? '';
        $base  = strtolower(preg_replace('/[^a-z0-9]/i', '', $first) ?: 'wali');

        return self::uniqueUsername($base);
    }

    public static function uniqueUsername(string $base): string
    {
        $db      = db_connect();
        $candidate = $base;
        $n       = 1;

        while ($db->table('users')->where('username', $candidate)->countAllResults() > 0) {
            $n++;
            $candidate = $base . $n;
        }

        return $candidate;
    }
}