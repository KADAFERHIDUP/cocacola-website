<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Membuat akun admin dari ADMIN_EMAIL dan ADMIN_PASSWORD di .env.
 * Tidak ada password bawaan: seeder menolak jalan kalau password kosong atau lemah.
 */
class AdminSeeder extends Seeder
{
    public function run()
    {
        $email = strtolower(trim((string) env('ADMIN_EMAIL', '')));
        $password = (string) env('ADMIN_PASSWORD', '');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \RuntimeException('Isi ADMIN_EMAIL di file .env dengan email yang valid.');
        }
        if (strlen($password) < 12 || ! preg_match('/[a-z]/i', $password) || ! preg_match('/\d/', $password)) {
            throw new \RuntimeException('ADMIN_PASSWORD di .env minimal 12 karakter dan berisi huruf serta angka.');
        }

        $tabel = $this->db->table('users');
        if ($tabel->where('email', $email)->countAllResults() > 0) {
            echo "Admin {$email} sudah ada, dilewati.\n";

            return;
        }

        $sekarang = date('Y-m-d H:i:s');
        $tabel->insert([
            'nama'          => (string) env('ADMIN_NAMA', 'Ahmad Umraithi'),
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'created_at'    => $sekarang,
            'updated_at'    => $sekarang,
        ]);
        echo "Admin {$email} dibuat. Hapus ADMIN_PASSWORD dari .env setelah ini.\n";
    }
}
