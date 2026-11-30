<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (is_array(session()->get('admin'))) {
            return redirect()->to(site_url('admin'));
        }

        return view('auth/login', ['title' => 'Login admin']);
    }

    public function attempt()
    {
        $ip = md5((string) $this->request->getIPAddress());
        $email = strtolower(trim((string) $this->request->getPost('email')));

        // Batas percobaan: 5 per menit per IP, dan 10 per 15 menit per email (menahan tebakan dari banyak IP).
        $throttler = service('throttler');
        if ($throttler->check('login-ip-' . $ip, 5, MINUTE) === false
            || $throttler->check('login-email-' . md5($email), 10, 15 * MINUTE) === false) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan. Tunggu sebentar lalu coba lagi.');
        }

        if (! $this->validate(['email' => 'required|valid_email|max_length[120]', 'password' => 'required|max_length[200]'])) {
            return redirect()->back()->withInput()->with('error', 'Isi email dan password dengan benar.');
        }

        $user = (new UserModel())->where('email', $email)->first();
        $password = (string) $this->request->getPost('password');

        // Selalu jalankan password_verify supaya waktu jawaban sama, ada atau tidak akunnya.
        $hash = $user['password_hash'] ?? '$2y$10$lOW02QoCZUDjBKuFGAqQHuPuP04IRJeFZLgL16ZxoXQ2rsBtlTM2y';
        $cocok = password_verify($password, $hash);

        if ($user === null || ! $cocok) {
            log_message('notice', 'Login admin gagal untuk {email}', ['email' => $email]);

            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            (new UserModel())->update($user['id'], ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        session()->regenerate(true);
        session()->set('admin', ['id' => (int) $user['id'], 'nama' => $user['nama'], 'aktif' => time()]);

        return redirect()->to(site_url('admin'));
    }

    public function logout()
    {
        session()->remove('admin');
        session()->regenerate(true);

        return redirect()->to(site_url('admin/login'))->with('success', 'Kamu sudah keluar.');
    }
}
