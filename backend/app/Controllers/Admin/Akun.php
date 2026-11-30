<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

/** Ganti password admin (wajib memasukkan password lama). */
class Akun extends BaseController
{
    public function index()
    {
        return view('admin/akun', ['title' => 'Akun']);
    }

    public function update()
    {
        if (service('throttler')->check('akun-' . session('admin')['id'], 5, 15 * MINUTE) === false) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan. Tunggu 15 menit.');
        }
        if (! $this->validate([
            'lama'    => 'required|max_length[200]',
            'baru'    => 'required|min_length[12]|max_length[200]|regex_match[/(?=.*[A-Za-z])(?=.*\d)/]',
            'ulangi'  => 'required|matches[baru]',
        ], [
            'baru'   => ['min_length' => 'Password baru minimal 12 karakter.', 'regex_match' => 'Password baru harus berisi huruf dan angka.'],
            'ulangi' => ['matches' => 'Ulangi password baru dengan sama persis.'],
        ])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $m = new UserModel();
        $user = $m->find(session('admin')['id']);
        if ($user === null || ! password_verify((string) $this->request->getPost('lama'), $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }

        $m->update($user['id'], ['password_hash' => password_hash((string) $this->request->getPost('baru'), PASSWORD_DEFAULT)]);
        session()->regenerate(true);

        return redirect()->to(site_url('admin'))->with('success', 'Password diganti.');
    }
}
