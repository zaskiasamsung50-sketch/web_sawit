<?php namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) return redirect()->to('/auth');

        $db = \Config\Database::connect();

        // 1. Total Kebun
        $totalKebun = $db->table('kebun')->countAllResults();

        // 2. Total Luas Lahan
        $totalLuasRow = $db->table('kebun')->selectSum('luas_lahan')->get()->getRow();
        $totalLuas = $totalLuasRow->luas_lahan ?? 0;

        // 3. Total Produksi Bulan Ini
        $bulanIni = date('m');
        $tahunIni = date('Y');
        $panenRow = $db->table('hasil_panen')
            ->selectSum('jumlah_panen')
            ->where('MONTH(tanggal_panen)', $bulanIni)
            ->where('YEAR(tanggal_panen)', $tahunIni)
            ->get()->getRow();
        $panenBulanIni = $panenRow->jumlah_panen ?? 0;

        // 4. Data Grafik Hasil Panen Bulanan
        $queryGrafik = $db->query("
            SELECT MONTHNAME(tanggal_panen) as bulan, SUM(jumlah_panen) as total 
            FROM hasil_panen 
            GROUP BY MONTH(tanggal_panen), MONTHNAME(tanggal_panen) 
            ORDER BY MONTH(tanggal_panen) ASC 
            LIMIT 12
        ")->getResultArray();

        $data['total_kebun']       = $totalKebun;
        $data['total_luas']        = $totalLuas;
        $data['panen_bulan_ini']   = $panenBulanIni;
        $data['label_grafik']      = json_encode(array_column($queryGrafik, 'bulan'));
        $data['data_grafik']       = json_encode(array_column($queryGrafik, 'total'));

        return view('dashboard', $data);
    }
}