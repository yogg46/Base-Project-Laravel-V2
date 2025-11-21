<?php

namespace App\Helpers;

trait AngkaKeTeksTrait
{
    public function angkaKeTeks($angka)
    {
        $angka = (int)$angka;
        $satuan = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan"];
        $belasan = ["sepuluh", "sebelas", "dua belas", "tiga belas", "empat belas", "lima belas", "enam belas", "tujuh belas", "delapan belas", "sembilan belas"];
        $puluhan = ["", "", "dua puluh", "tiga puluh", "empat puluh", "lima puluh", "enam puluh", "tujuh puluh", "delapan puluh", "sembilan puluh"];

        if ($angka == 0) {
            return "nol";
        } elseif ($angka < 10) {
            return $satuan[$angka];
        } elseif ($angka < 20) {
            return $belasan[$angka - 10];
        } elseif ($angka < 100) {
            return $puluhan[floor($angka / 10)] . ($angka % 10 != 0 ? " " . $satuan[$angka % 10] : "");
        } elseif ($angka < 1000) {
            return ($angka < 200 ? "seratus" : $satuan[floor($angka / 100)] . " ratus") . ($angka % 100 != 0 ? " " . $this->angkaKeTeks($angka % 100) : "");
        } elseif ($angka < 1000000) {
            return ($angka < 2000 ? "seribu" : $this->angkaKeTeks(floor($angka / 1000)) . " ribu") . ($angka % 1000 != 0 ? " " . $this->angkaKeTeks($angka % 1000) : "");
        }

        return "angka terlalu besar";
    }
}
