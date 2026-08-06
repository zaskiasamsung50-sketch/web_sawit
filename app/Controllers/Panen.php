<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PanenModel;

class Panen extends BaseController
{
    protected $panenModel;

    public function __construct()
    {
        $this->panenModel = new PanenModel();
    }

    public function index()
    {
        $data['panen'] = $this->panenModel->findAll();
        return view('panen/index', $data);
    }

    public function store()
    {
        $this->panenModel->save([
            'tanggal_panen' => $this->request->getPost('tanggal_panen'),
            'kode_kebun'    => $this->request->getPost('kode_kebun'),
            'kode_blok'     => $this->request->getPost('kode_blok'),
            'jumlah_panen'  => $this->request->getPost('jumlah_panen'),
        ]);

        return redirect()->to('/panen')->with('success', 'Data panen berhasil disimpan');
    }

    public function edit($id)
    {
        $id = urldecode($id);
        $data['panen'] = $this->panenModel->where('id_panen', $id)->first();

        if (empty($data['panen'])) {
            return redirect()->to('/panen')->with('error', 'Data tidak ditemukan');
        }

        return view('panen/edit', $data);
    }

    public function update($id)
    {
        $id = urldecode($id);

        $this->panenModel->where('id_panen', $id)->set([
            'tanggal_panen' => $this->request->getPost('tanggal_panen'),
            'kode_kebun'    => $this->request->getPost('kode_kebun'),
            'kode_blok'     => $this->request->getPost('kode_blok'),
            'jumlah_panen'  => $this->request->getPost('jumlah_panen'),
        ])->update();

        return redirect()->to('/panen')->with('success', 'Data panen berhasil diubah');
    }

    public function delete($id)
    {
        $id = urldecode($id);
        $this->panenModel->where('id_panen', $id)->delete();
        return redirect()->to('/panen')->with('success', 'Data panen berhasil dihapus');
    }
}