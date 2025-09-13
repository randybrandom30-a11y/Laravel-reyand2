<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Http\Controllers\test\ren;

class PageController extends Controller
{
    public function index()
    {
        return view('welcome');
    }
    public function Hasil()
    {
            return 'hasil';
}
    public function cobafacade()
    {
        echo \Illuminate\Support\Str::snake('rendy ganteng bgt');
        echo '<br>';
        echo \Illuminate\Support\Str::kebab('rendy ganteng bgt');
    }

    use ren;

    public function renClass()
    {
        echo $this->index();
    }




}
