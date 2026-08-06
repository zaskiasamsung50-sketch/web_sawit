<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KebunModel;

class Kebun extends BaseController
{
    protected $kebunModel;

    public function __construct()
    {
        $this->kebunModel = new KebunModel();
    }

    public function index()
    {
        $data['kebun'] = $this->kebunModel->findAll();
        return view('kebun/index', $data); // Sesuaikan dengan path view Anda
    }

    public function store()
    {
        $this->kebunModel->save([
            'kode_kebun'  => $this->request->getPost('kode_kebun'),
            'nama_kebun'  => $this->request->getPost('nama_kebun'),
            'lokasi'      => $this->request->getPost('lokasi'),
            'luas_lahan'  => $this->request->getPost('luas_lahan'),
            'tahun_tanam' => $this->request->getPost('tahun_tanam'),
            'keterangan'  => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/kebun')->with('success', 'Data kebun berhasil disimpan');
    }

    // Menampilkan halaman atau data untuk edit
    public function edit($kode_kebun)
    {
        $data['kebun'] = $this->kebunModel->where('kode_kebun', $kode_kebun)->first();

        if (empty($data['kebun'])) {
            return redirect()->to('/kebun')->with('error', 'Data tidak ditemukan');
        }

        return view('kebun/edit', $data); // Pastikan Anda memiliki file view kebun/edit.php
    }

    // Memproses update data
    public function update($kode_kebun)
    {
        $this->kebunModel->where('kode_kebun', $kode_kebun)->set([
            'nama_kebun'  => $this->request->getPost('nama_kebun'),
            'lokasi'      => $this->request->getPost('lokasi'),
            'luas_lahan'  => $this->request->getPost('luas_lahan'),
            'tahun_tanam' => $this->request->getPost('tahun_tanam'),
            'keterangan'  => $this->request->getPost('keterangan'),
        ])->update();

        return redirect()->to('/kebun')->with('success', 'Data kebun berhasil diubah');
    }

    public function delete($kode_kebun)
    {
        $this->kebunModel->where('kode_kebun', $kode_kebun)->delete();
        return redirect()->to('/kebun')->with('success', 'Data kebun berhasil dihapus');
    }
}