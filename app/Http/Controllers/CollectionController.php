<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\LaravelIgnition\Recorders\DumpRecorder\Dump;

class CollectionController extends Controller
{
    public function collectionSatu()
    {
        $collection = collect (['1','9','3','4','5','7']);

        echo $collection[0];
         echo "<br>";
        echo $collection[2];
         echo "<br>";

        foreach ($collection as $Renn) {
            echo "$Renn ";
        }

    }
    public function collectionDua()
    {
        $collection = collect(['nama'=>'Rendy','kelas'=>'9A','umur'=>15]);
        echo $collection;

        echo "<br>";

        $dai = [1,2,3];
        $day = ["0" =>1,"1" =>2,"2" =>3];
        echo $dai;
        echo $day;

    }
    public function collectionTiga()
    {
        $collection = collect([21,9,3,4,5,3,7]);
        $Darex = collect (['nama'=>'Rendy','kelas'=>'XI','umur'=>17]);

        dump($collection->random());
        // CONCAT
        echo $collection->concat([10,11,12]);
        // countain
        dump($collection->contains(3));
        dump($collection->contains(100));
        // unique
        echo $collection->unique();
        // all
        dump($collection->all());
        // method first and last
        dump( ($collection->first()));
        dump( ($collection->last()));
        // count
        dump($collection->count());
        // sort
        echo $collection->sort();
        // get
        dump($Darex->get('kelas'));
        // has
        dump($Darex->has('alamat'));
        dump($Darex->has('umur'));
        // replace
        $Renren = $Darex->replace(['nama'=>'Darex','kelas'=>'XII','umur'=>18]);
        dump($Renren);
        // Forget
        dump($Renren->forget('umur'));
        // flip
        dump($Renren->flip());
        // keys() and values()
        dump($Darex->keys());
        dump($Darex->values());
        // search
        dump($Darex->search('Rendy'));
        // each
        $Darex->each(function($value, $key){
            echo "$key : $value ";
        });
    }

    public function collectionlima()
    {
        $Rennin = collect([

        ['namaBarang' => 'TV', 'harga' => 3000000],
        ['namaBarang' => 'Kulkas', 'harga' => 2000000],
        ['namaBarang' => 'Mesin Cuci', 'harga' => 4000000],
        ['namaBarang' => 'AC', 'harga' => 3500000],
        ['namaBarang' => 'Dispenser', 'harga' => 1000000],
        ]);

        dump($Rennin);

        // sortBy() and sortByDesc()
        dump($Rennin->sortBy('harga'));
        dump($Rennin->sortByDesc('harga'));

        dump($Rennin->sortBy('harga')->all() );

        $Rennin->sortBy('harga')->each(function($value, $key) {
            echo $value['namaBarang']."<br>";
        });

        // filter()
        $hasil = $Rennin->filter(function($val, $key){
            return $val['harga'] > 3000000;
        });

        Dump($hasil);

        // WHERE AND FIRSTWHERE()
        dump($Rennin->where('harga', 3500000));
        dump($Rennin->firstWhere('harga','>=',500000));

        // whereBetween() and whereNotBetween()
        dump($Rennin->whereBetween('harga',[2000000,3500000]));
        dump($Rennin->whereNotBetween('harga',[500000,3000000]));

        // whereIn() and whereNotIn()
        dump($Rennin->whereIn('harga',[1000000,4000000]));
        dump($Rennin->whereNotIn('harga',[1000000,4000000]));

        // pluck()
        dump($Rennin->pluck('namaBarang'));
        dump($Rennin->pluck('harga'));


    }

    public function collectionEnam()
    {
        $siswa00 = new \stdClass();
        $siswa00->nama = "Rendy";
        $siswa00->kelas = "XI";
        $siswa00->umur = 17;

        $siswa01 = new \stdClass();
        $siswa01->nama = "Yendra";
        $siswa01->kelas = "XI";
        $siswa01->umur = 18;

        $siswa02 = new \stdClass();
        $siswa02->nama = "Dion";
        $siswa02->kelas = "XI";
        $siswa02->umur = 14;


        $siswas = collect([$siswa00, $siswa01, $siswa02]);

        dump($siswas);

        echo $siswas[1]->nama;
        echo "<br>";
        echo $siswas[2]->kelas;



        echo "<hr>";

        foreach($siswas as $Renn) {
            echo $Renn->nama; echo "<br>";
        }

        // groupBy()
        $hasil1 = $siswas->groupBy('nama');
        dump($hasil1);

    }

    public function collectionExercise()
    {
        $matkul00 = new \stdClass();
        $matkul00->nama = "Pemrograman Web";
        $matkul00->sks = 3;
        $matkul00->semester = 5;


        $matkul01 = new \stdClass();
        $matkul01->nama = "Basis Data";
        $matkul01->sks = 4;
        $matkul01->semester = 3;

        $matkul02 = new \stdClass();
        $matkul02->nama = "Jaringan Komputer";
        $matkul02->sks = 3;
        $matkul02->semester = 3;



        $matkuls = collect([$matkul00, $matkul01, $matkul02]);

        $matkulsm3 = $matkuls->groupBy('semester')->get(3)
                    ->pluck('nama')->all();
        echo 'Nama mata kuliah di semester 3:'  .implode(', ', $matkulsm3);

        $matkulsort = $matkuls->sortByDesc('sks');
        $stringmatkul = "";
        foreach($matkulsort as $matkul) {
            $stringmatkul .= $matkul->nama . ' (' . $matkul->sks . ' SKS), ';
        }
        echo 'Nama mata kuliah : '.substr($stringmatkul, 0, -2);


    }
}
