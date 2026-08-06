<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BlokModel;

class Blok extends BaseController
{
    protected $blokModel;

    public function __construct()
    {
        $this->blokModel = new BlokModel();
    }

    public function index()
    {
        $data['blok'] = $this->blokModel->findAll();
        return view('blok/index', $data);
    }

    public function store()
    {
        $this->blokModel->save([
            'kode_blok'    => $this->request->getPost('kode_blok'),
            'nama_blok'    => $this->request->getPost('nama_blok'),
            'kode_kebun'   => $this->request->getPost('kode_kebun'),
            'luas_blok'    => $this->request->getPost('luas_blok'),
            'jumlah_pohon' => $this->request->getPost('jumlah_pohon'),
            'status_blok'  => $this->request->getPost('status_blok'),
        ]);

        return redirect()->to('/blok')->with('success', 'Data blok berhasil disimpan');
    }

    public function edit($kode_blok)
    {
        $kode_blok = urldecode($kode_blok);
        $data['blok'] = $this->blokModel->where('kode_blok', $kode_blok)->first();

        if (empty($data['blok'])) {
            return redirect()->to('/blok')->with('error', 'Data tidak ditemukan');
        }

        return view('blok/edit', $data);
    }

    public function update($kode_blok)
    {
        $kode_blok = urldecode($kode_blok);

        $this->blokModel->where('kode_blok', $kode_blok)->set([
            'nama_blok'    => $this->request->getPost('nama_blok'),
            'kode_kebun'   => $this->request->getPost('kode_kebun'),
            'luas_blok'    => $this->request->getPost('luas_blok'),
            'jumlah_pohon' => $this->request->getPost('jumlah_pohon'),
            'status_blok'  => $this->request->getPost('status_blok'),
        ])->update();

        return redirect()->to('/blok')->with('success', 'Data blok berhasil diubah');
    }

    public function delete($kode_blok)
    {
        $kode_blok = urldecode($kode_blok);
        $this->blokModel->where('kode_blok', $kode_blok)->delete();
        return redirect()->to('/blok')->with('success', 'Data blok berhasil dihapus');
    }
}