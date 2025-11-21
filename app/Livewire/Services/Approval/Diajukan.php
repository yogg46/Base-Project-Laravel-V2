<?php

namespace App\Livewire\Services\Approval;

use Livewire\Component;

use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;

use Mail;
use App\Helpers\EncryptionTrait;
use App\Jobs\KirimWhatsappJob;

use App\Models\User;
use App\Models\Services\RoleModels;
use App\Models\Services\InstansiModels;
use App\Models\Services\GolonganPangkatModels;
use App\Models\Services\PegawaiModels;
use App\Models\Services\PinjamRuangModels;
use App\Models\Services\PinjamRuangDetailModels;
use App\Models\Services\MasterRuangModels;

class Diajukan extends Component
{
    use WithPagination, WithoutUrlPagination, EncryptionTrait;

    public $lowerSearch, $keterangan, $idKet, $status_permohonan;
    public $status_v, $kode_booking_v, $ruang_v, $lokasi_v, $tanggal_v, $waktu_v, $acara_v, $jml_peserta_v, $catatan_v, $instansi_v, $pemohon_v;

    protected $paginationTheme = 'bootstrap';
    #[Url(history: true)]
    public $page = 1;

    #[Url(history: true)]
    public $PerPage = 10;

    #[Url(history:true)]
    public $sortBy = 'tanggal_mulai';

    #[Url(history:true)]
    public $sortDir = 'ASC';

    #[Url(history:true)]
    public $search = '';

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function setSortBy($sortByField)
    {
        if($this->sortBy === $sortByField){
            $this->sortDir = ($this->sortDir == "ASC") ? 'DESC' : "ASC";
            return;
        }

        $this->sortBy = $sortByField;
        $this->sortDir = 'ASC';
    }

    public function updatedSearch()
    {
        $this->lowerSearch = strtolower($this->search);
    }

    public function aksi($id)
    {
        $this->idKet = $id;
        $getDetail      = PinjamRuangModels::with(['toMasterRuang', 'toInstansiPemohon', 'toPegawai'])->where('id', $this->idKet)->first();

        $this->status_v       = $getDetail->status;
        $this->kode_booking_v = $getDetail->kode_booking;
        $this->ruang_v        = $getDetail->toMasterRuang->nama_ruang;
        $this->lokasi_v       = $getDetail->toMasterRuang->alamat;

        if($getDetail->tanggal_selesai == $getDetail->tanggal_mulai) {
            $this->tanggal_v = Carbon::parse($getDetail->tanggal_mulai)->translatedFormat('d F Y');
        }else{
            $this->tanggal_v = Carbon::parse($getDetail->tanggal_mulai)->translatedFormat('d F Y') . ' sd ' . Carbon::parse($getDetail->tanggal_selesai)->translatedFormat('d F Y');
        }

        $this->waktu_v        = date('H:i', strtotime($getDetail->waktu_mulai)) . ' sd ' . date('H:i', strtotime($getDetail->waktu_selesai)) . ' WIB';
        $this->acara_v        = $getDetail->acara;
        $this->jml_peserta_v  = $getDetail->jml_peserta;
        $this->catatan_v      = $getDetail->ket_tambahan;
        $this->instansi_v     = $getDetail->toInstansiPemohon->instansi;
        $this->pemohon_v      = $this->decryptData($getDetail->toPegawai->nama);

        $this->resetValidation();
        $this->dispatch( 'showFormProses' );
    }
    public function HideModalProses() {
        $this->dispatch( 'closeFormProses' );
    }

    public function saveSetuju()
    {
        if($this->status_permohonan == 'Ditolak') {
            $rules      = ([
            'status_permohonan'  => 'required',
            'keterangan'         => 'required'
            ]);
            $messages   = ([
                'status_permohonan.required' => 'Status Permohonan Belum Diisi',
                'keterangan.required'        => 'Catatan Penolakan Belum Diisi'
            ]);
            $this->validate($rules, $messages);
        } else {
            $rules      = ([
            'status_permohonan'  => 'required'
            ]);
            $messages   = ([
                'status_permohonan.required' => 'Status Permohonan Belum Diisi'
            ]);
            $this->validate($rules, $messages);
        }

        $getVal             = PinjamRuangModels::with(['toMasterRuang', 'toInstansiPemohon', 'toPegawai'])->where('id', $this->idKet)->first();
        $kode               = $getVal->kode_booking;
        $gelarDepan         = $getVal->toPegawai->gelar_depan;
        $gelarBelakang      = $getVal->toPegawai->gelar_belakang;
        $getNama            = $this->decryptData($getVal->toPegawai->nama);
        $namaGelarPemohon   = ($gelarDepan ? $gelarDepan . ' ' : '') . $getNama . ($gelarBelakang ? ', ' . $gelarBelakang : '');
        $ruang              = $getVal->toMasterRuang->nama_ruang;
        $alamat             = $getVal->toMasterRuang->alamat;
        $wkt_mulai          = date('H:i', strtotime($getVal->waktu_mulai));
        $wkt_selesai        = date('H:i', strtotime($getVal->waktu_selesai));
        $acara              = $getVal->acara;
        $jml_peserta        = $getVal->jml_peserta;
        $catatan            = $getVal->catatan;
        $instansi           = $getVal->toInstansiPemohon->instansi;
        $phone              = $getVal->toPegawai->telp;

        if($getVal->tanggal_selesai == $getVal->tanggal_mulai) {
            $tanggal = Carbon::parse($getVal->tanggal_mulai)->translatedFormat('d F Y');
        }else{
            $tanggal = Carbon::parse($getVal->tanggal_mulai)->translatedFormat('d F Y') . ' sd ' . Carbon::parse($getVal->tanggal_selesai)->translatedFormat('d F Y');
        }

        $getIdBooking   = PinjamRuangModels::where('id', $this->idKet)->first();
        $getInstansi    = MasterRuangModels::where('id', $getIdBooking->fk_id_ruang)->first();

        if($getIdBooking->fk_id_instansi_user_input != $getInstansi->fk_id_instansi) {
            if ($this->status_permohonan == 'Disetujui') {
                $getStatus  = 'Silahkan upload surat permohonan pinjam ruang sebelum tanggal ' . $tanggal;
                $setNotif   = 2;
            }elseif($this->status_permohonan == 'Ditolak') {
                $getStatus  = 'Permohonan Pinjam Ruang Ditolak';
                $setNotif   = null;
            }

        }else{
            if ($this->status_permohonan == 'Disetujui') {
                $getStatus  = 'Internal';
                $setNotif   = null;
            }elseif($this->status_permohonan == 'Ditolak') {
                $getStatus  = 'Permohonan Pinjam Ruang Ditolak';
                $setNotif   = null;
            }
        }

        if($getStatus == 'Internal') {
            $keteranganText = '';
            if (!empty($this->keterangan)) {
                $keteranganText = "📋 *Keterangan* : {$this->keterangan}\n\n";
            }
            $message = "👋 *Halo, {$namaGelarPemohon}*\n\n" .
                        "Permohonan pinjam ruang anda dengan rincian sebagai berikut :\n\n" .
                        "🎫 *Kode Booking* : *{$kode}*\n" .
                        "🏢 *Nama Ruang* : {$ruang}\n" .
                        "📍 *Lokasi* : {$alamat}\n" .
                        "💡 *Tanggal* : {$tanggal}\n" .
                        "⏰ *Waktu* : {$wkt_mulai} sd {$wkt_selesai} WIB\n" .
                        "🎯 *Acara* : {$acara}\n" .
                        "👥 *Jumlah Peserta* : {$jml_peserta}\n" .
                        "📝 *Catatan Pemohon* : {$catatan}\n" .
                        "🏛️ *Instansi Pengguna* : {$instansi}\n\n" .
                        "🟢 *Status Permohonan* : *{$this->status_permohonan}*\n\n" .
                        $keteranganText .
                        "*Hormat Kami,*\n" .
                        "*Pengelola Layanan*";

            KirimWhatsappJob::dispatchSync($phone, $message);

        }else{
            $keteranganText = '';
            if (!empty($this->keterangan)) {
                $keteranganText = "📋 *Keterangan* : {$this->keterangan}\n\n";
            }
            $message = "👋 *Halo, {$namaGelarPemohon}*\n\n" .
                        "Permohonan pinjam ruang anda dengan rincian sebagai berikut :\n\n" .
                        "🎫 *Kode Booking* : *{$kode}*\n" .
                        "🏢 *Nama Ruang* : {$ruang}\n" .
                        "📍 *Lokasi* : {$alamat}\n" .
                        "💡 *Tanggal* : {$tanggal}\n" .
                        "⏰ *Waktu* : {$wkt_mulai} sd {$wkt_selesai} WIB\n" .
                        "🎯 *Acara* : {$acara}\n" .
                        "👥 *Jumlah Peserta* : {$jml_peserta}\n" .
                        "📝 *Catatan Pemohon* : {$catatan}\n" .
                        "🏛️ *Instansi Pengguna* : {$instansi}\n\n" .
                        "🟢 *Status Permohonan* : *{$this->status_permohonan}*\n" .
                        "📎 $getStatus \n\n" .
                        $keteranganText .
                        "*Hormat Kami,*\n" .
                        "*Pengelola Layanan*";

            KirimWhatsappJob::dispatchSync($phone, $message);
        }

        try {
            PinjamRuangModels::where('id', $this->idKet)->update([
                'notif_pengelola'       => null,
                'notif_pengguna'        => $setNotif,
                'status'                => $this->status_permohonan,
                'keterangan_status'     => $getStatus,
                'jawaban_ket_tambahan'  => $this->keterangan,
                'validator'             => Auth::user()->id
            ]);

            $getKodeBooking =  PinjamRuangModels::where('id', $this->idKet)->first();
            PinjamRuangDetailModels::where('fk_kode_booking', $getKodeBooking->kode_booking)->update([
                'status'    => $this->status_permohonan
            ]);

            $this->dispatch('msgSuksesSimpan');
            $this->dispatch( 'closeFormProses' );

        } catch(\Throwable $th) {
            $this->dispatch('msgError');
        }
    }

    public function render()
    {
        $getId              = Auth::user()->id;
        $idPengelola        = User::with(['toPegawaiModels'])->where('id', $getId)->first();

        if(Auth::user()->roles == 2 || Auth::user()->roles == 7) {
            $find = '%' . $this->lowerSearch . '%';
            $getData = PinjamRuangModels::with(['toMasterRuang','toInstansiPemohon', 'toPegawai'])
            ->where('id_instansi_ruang', $idPengelola->toPegawaiModels->fk_id_instansi)
            ->where('acara', 'like', "%{$find}%")
            ->where('status', 'Diajukan')
            ->orderBy($this->sortBy, $this->sortDir)
            ->paginate($this->PerPage);

            return view('livewire.services.approval.diajukan', [
                'data'  => $getData
            ])->layout('layouts.services.app');

        }
    }
}
