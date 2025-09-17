<?php

namespace App\Livewire;

use App\Models\Pengembalian;
use App\Models\Pinjam;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithoutUrlPagination;

class KembaliComponent extends Component
{
    use WithPagination, WithoutUrlPagination;
    protected $paginationTheme = 'bootstrap';
    public $id, $judul, $member, $tglkembali, $selisih, $status, $lama;

    public function render()
    {
        $layout['title'] = 'Pengembalian Buku';
        $data['pinjam'] = Pinjam::where('status', 'pinjam')->paginate(10);
        $data['pengembalian'] = Pengembalian::paginate(10);
        return view('livewire.kembali-component', $data)->layoutData($layout);
    }

    public function pilih($id)
    {
        $pinjam = Pinjam::find($id);
        $this->judul = $pinjam->buku->judul;
        $this->member = $pinjam->user->nama;
        $this->tglkembali = $pinjam->tgl_kembali;
        $this->id = $pinjam->id;

        $kembali = new \DateTime($this->tglkembali);
        $today = new \DateTime();
        $selisih = $today->diff($kembali);
        $this->lama = $selisih->days;
        if ($today > $kembali) {
            $this->status = true;
        } else {
            $this->status = 'Tepat Waktu';
        }
    }

    public function update()
    {
        $pinjam = Pinjam::find($this->id);
        Pengembalian::create([
            'pinjam_id' => $this->id,
            'tgl_kembali' => date('Y-m-d'),
            'denda' => $this->lama * 1000,
        ]);
        $pinjam->update([
            'status' => 'kembali',
        ]);
        $this->reset();
        session()->flash('success', 'Berhasil Proses Data!');
        return redirect()->route('kembali');
    }
}
