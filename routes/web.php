<?php

use App\Http\Controllers\Admin\Pagecontroller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangsController;
use App\Http\Controllers\CollectionController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/helo', function () {
//     echo '<h1>Rendy Ganteng</h1>';
//     echo '<p>Memang ganteng kok</h1>';
// });

// Route::get('/gacor',function () {
//     echo '<h2 style="text-align: center"><u>Welcome Semuanya</u></h2>';
// });

// Route::get('/siswa/{Alex}', function ($Alex) {
//     return "Tampilkan data siswa dengan nama $Alex";
// });


// Route::get('/Stock_Barang/{Laptop}/{ROG}', function ($Jenis_Barang,$Nama_Barang) {
//     return "Tampilkan data $Jenis_Barang $Nama_Barang";
// });

// Route::get('Stock_Barang/{Jenis?}/{Barang?}',
// function ($Jenis_Barang = 'Mobil' ,$Nama_Barang = 'Supra'){
//     return "Data dari Jenis Dari Barang Tersebut = $Jenis_Barang. Merek Dari Barang Tersebut = $Nama_Barang";

// });

// Route::get('/user/{id}', function ($id) {
//     return "tampilkan User dari id ini = $id";

// })->where('id','[0-12]+');

// Route::get('/user/{id}', function ($id) {
//     return "tampilkan User dari id ini = $id";

// })->where('id','[A-Z]{2}[0-9]+');

// // ROUTE REDIRECT

// Route::get('/hubungi-kami', function () {
//     return '<h1>Hubungi Kami</h1>';
// });
// Route::redirect('/contact-us','/hubungi-kami');

// // ROUTE GROUP

// Route::prefix('Pengusaha',)->group(function(){
//     Route::get('/Barang', function (){
//         return 'Daftar barang';
//     });
//     Route::get('/Uang', function (){
//         return '120juta';
//     });
//     Route::get('/Keluar-Masuk barang', function (){
//         return 'Keceee om';
//     });
// });

// // ROUTE FALLBACK
// Route::fallback(function(){
//     return 'Halaman trada yaa mo cari apa??';
// });

// // ROUTE PRIORITY
// Route::get('/hp/{a}', function ($a){
//     return "Hp Ke $a";
// });
// Route::get('/hp/{b}', function ($b){
//     return "Hp gue Ke $b";
// });
// Route::get('/hp/{c}', function ($c){
//     return "Hp kite Ke $c";
// });

// // Route::get('/Daftar-Barang', function () {
// //     return view('Toko/Barang',[
// //     'barang01' => "Sabun",
// //     'barang02' => "Shampo",
// //     'barang03' => "Odol",
// //     'barang04' => "Sikat gigi",
// //     'barang05' => "Lontea"
// // ]);
// // });

// // Route::get('/Daftar-Barang', function () {
// //     $BarangYangAda =[
// //     'barang01' => "Sabun",
// //     'barang02' => "Shampo",
// //     'barang03' => "Odol",
// //     'barang04' => "Sikat gigi",
// //     'barang05' => "Lontea"
// //     ];

// //     return view ('Toko/Barang',$BarangYangAda);
// // });


// Route::get('/Daftar-Barang', function () {
//     $BarangYangAda =["Sabun","Shampo","Odol","Sikat gigi","Lontea"];

//     return view ('Toko/Barang',["barang"=> $BarangYangAda]);
// });

// Route::get('/Daftar-Barang', function () {
//     return view('Toko.Barang') -> with('barang01','Sabun');
// });

// Route::get('Parang', function (){
//     $barang = ["Risa Lestari","Rudi Herman","Bambang Kususmo","Shampo"];
//     return view('Toko/Barang')-> with('Sembako',$barang);
// });

// Route::get('/Barang', function () {
//     return view('Toko/Barang')->with('barang','Sabun');

// });

// Route::get('/Barang', function () {
//     $Barang01 = "Sabun";
//     $Barang02 = "Shampo";
//     $Barang03 = "Sandal";
//     $Barang04 = "Tokek";

//     return view('Toko.Barang', compact("Barang01","Barang02","Barang03","Barang04"));
// });

// Route::get('/Barang/{Nama}/{Harga}', function ($Nama,$Harga) {
//     return view('Toko.Barang')
//     -> with('nama', $Nama)
//     -> with('harga',$Harga);
// });


// Menampilkan data blade
// Route::get('/Pelajar', function () {
//     $nama = "Yendra kana kaha";
//     $umur = [80,34,13,50,12];

//     return view('Toko.Barang', compact("nama","umur"));
// });


// Route::get('/Barangss', function () {
//     $Namabarangs2 = ["Shampo","Sabun Mandi","Sikat Gigi","Pasta Gigi"];
//     return view('Toko.Barangs')->with('Namabarang', $Namabarangs2);
// });

// Route::get('/Penjual', function () {
//     $Penjual = ["Rendy","Yendra","Memet","Valen"];
//     return view('Toko.Penjual')->with('NamaPenjual', $Penjual);
// });

// Route::get('/Foto', function () {
//     return view('Toko.foto');
// });

// Route::get('/coba-ren',[Pagecontroller::class,'renClass']);

Route::get('/Barangss',[BarangsController::class,'Barangs'])
      ->name ('Barangs');
Route::get('/Penjual',[BarangsController::class,'Penjual'])
      ->name ('Penjual');
Route::get('/Foto',[BarangsController::class,'Foto'])
      ->name ('Foto');


Route::get('/satu',[CollectionController::class,'collectionSatu']);
Route::get('/dua',[CollectionController::class,'collectionDua']);
Route::get('/tiga',[CollectionController::class,'collectionTiga']);
Route::get('/empat',[CollectionController::class,'collectionEmpat']);
Route::get('/lima',[CollectionController::class,'collectionLima']);
Route::get('/enam',[CollectionController::class,'collectionEnam']);
Route::get('/exercise',[CollectionController::class,'collectionExercise']);
