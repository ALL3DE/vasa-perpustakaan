<?php

namespace App\Livewire;

use App\Models\buku;
use App\Models\pengembalian;
use App\Models\pinjam;
use App\Models\User;
use Livewire\Component;

class HomeComponent extends Component
{
    public function render()
    {
       $x['title']= "Home perpustakaan";
       $data['member']= User::where('jenis','member')->count();
       $data['buku']= Buku::count();
       $data['pinjam']= pinjam::where ('status','pinjam')->count();
       $data['kembali']= pengembalian::count();

        return view('livewire.home-component',$data)->layoutData($x);
    }
}
