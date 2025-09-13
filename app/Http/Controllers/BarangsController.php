<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarangsController extends Controller
{
    public function Barangs()
    {
        $Baranga = ['TV','Kulkas','Mesin Cuci'];
        return view('Toko.barangs', compact('Baranga'));
    }
    public function Penjual()
    {
        $Penjual = ['Rendy','Valen','Memet'];
        return view('Toko.penjual', compact('Penjual'));
    }
    public function Foto()
    {
        return view('Toko.foto');
    }
}
