<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RasaModel;

/** Ubah isi pertunjukan rasa: teks, spesifikasi, warna, gambar, urutan, tampil/sembunyi. */
class Rasa extends BaseController
{
    public function index()
    {
        return view('admin/rasa/index', [
            'title' => 'Rasa',
            'rasa'  => (new RasaModel())->orderBy('urutan')->orderBy('id')->findAll(),
        ]);
    }

    public function edit(int $id)
    {
        $r = (new RasaModel())->find($id);
        if ($r === null) {
            return redirect()->to(site_url('admin/rasa'))->with('error', 'Rasa tidak ditemukan.');
        }
        $r['spesifikasi'] = implode("\n", json_decode((string) $r['spesifikasi'], true) ?: []);

        return view('admin/rasa/form', ['title' => 'Ubah ' . $r['nama'], 'r' => $r, 'situs' => config('Situs')]);
    }

    public function update(int $id)
    {
        $m = new RasaModel();
        if ($m->find($id) === null) {
            return redirect()->to(site_url('admin/rasa'))->with('error', 'Rasa tidak ditemukan.');
        }
        $situs = config('Situs');
        $aturan = [
            'nama'        => 'required|max_length[28]',
            'kalimat'     => 'required|max_length[220]',
            'spesifikasi' => 'required|max_length[200]',
            'gambar'      => 'required|in_list[' . implode(',', $situs->gambar) . ']',
            'hiasan'      => 'required|in_list[' . implode(',', $situs->hiasan) . ']',
            'tata'        => 'required|in_list[' . implode(',', array_keys($situs->tata)) . ']',
            'latar'       => 'required|regex_match[/^#[0-9a-fA-F]{6}$/]',
            'aksen'       => 'required|regex_match[/^#[0-9a-fA-F]{6}$/]',
            'teks'        => 'required|regex_match[/^#[0-9a-fA-F]{6}$/]',
            'miring'      => 'required|integer|greater_than_equal_to[-25]|less_than_equal_to[25]',
            'urutan'      => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[999]',
        ];
        if (! $this->validate($aturan)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $spek = array_values(array_filter(array_map(
            static fn ($s) => teks_bersih($s, 40),
            explode("\n", (string) $this->request->getPost('spesifikasi'))
        ), 'strlen'));

        $m->update($id, [
            'nama'        => teks_bersih($this->request->getPost('nama'), 28),
            'kalimat'     => teks_bersih($this->request->getPost('kalimat'), 220),
            'spesifikasi' => json_encode(array_slice($spek, 0, 4), JSON_UNESCAPED_UNICODE),
            'gambar'      => $this->request->getPost('gambar'),
            'hiasan'      => $this->request->getPost('hiasan'),
            'tata'        => $this->request->getPost('tata'),
            'latar'       => strtoupper((string) $this->request->getPost('latar')),
            'aksen'       => strtoupper((string) $this->request->getPost('aksen')),
            'teks'        => strtoupper((string) $this->request->getPost('teks')),
            'miring'      => (int) $this->request->getPost('miring'),
            'urutan'      => (int) $this->request->getPost('urutan'),
            'aktif'       => $this->request->getPost('aktif') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/rasa'))->with('success', 'Rasa disimpan. Website memakai isi baru dalam satu menit.');
    }

    public function aktif(int $id)
    {
        $m = new RasaModel();
        $r = $m->find($id);
        if ($r === null) {
            return redirect()->back()->with('error', 'Rasa tidak ditemukan.');
        }
        if ($r['aktif'] && $m->where('aktif', 1)->countAllResults() <= 1) {
            return redirect()->back()->with('error', 'Minimal satu rasa harus tetap tampil.');
        }
        $m->update($id, ['aktif' => $r['aktif'] ? 0 : 1]);

        return redirect()->back()->with('success', $r['aktif'] ? 'Rasa disembunyikan.' : 'Rasa ditampilkan.');
    }
}
