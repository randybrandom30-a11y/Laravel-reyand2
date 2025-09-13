
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="public/css/style.css">
    <title>Document</title>
</head>
<body>
<h1>Daftar Barang </h1>
<ol>

    {{-- bab 7.1 - 7.7 --}}
     {{-- {{-- {{-- <li><?php echo $barang[0]; ?></li> --}}
    {{-- <li><?php echo $barang[1]; ?></li> --}}
    {{-- <li><?php echo $barang[2]; ?></li> --}}
    {{-- <li><?php echo $barang[3]; ?></li> --}}
    {{-- <li><?php echo $barang[4]; ?></li> --}}
{{--
    {{-- <?php --}}
    // foreach ($barang as $nama) {
    //     echo "<li>$nama</li>";
    // }




    // {{-- <?php
    // $Barang01 = "Shampo";
    // $Barang02 = "Sabun";
    // $Barang03 = "Pasta gigi";
    // $Barang04 = "Sandal";

    // $Ber = compact("Barang01","Barang02","Barang03","Barang04");

    // echo $Ber ['Barang01'];
    // echo $Ber ['Barang02'];
    // echo $Ber ['Barang03'];
    // echo $Ber ['Barang04'];

    ?> --}}




    {{-- Ini bab  7.8--}}
    {{-- <div class="container text-center mt-4">
    <h1>SMK BAGIMU NEGERIKU</h1>
    </div>
 <div class="container text-center mt-4">
{{--
    // foreach ($Sembako as $NamaBarang) {
    //     echo "<li class=\"list-grup=item\">$NamaBarang</li>";

    // } --}}
    {{-- // //
 </div>

    <div>
        <img class ="rounded-circle img-thumbnail m-2" src="IMG/g.jpg">
    </div> --}}

{{--
     <div class="container text-center mt-3 py-3 bg-white">
        <h1 class="bg-dark px-3 py-1 text-white d-inline-block">
            <?php echo $nama; ?>
        </h1>
         <h1 class="bg-dark px-3 py-1 text-white d-inline-block">
            <?php echo $umur; ?>
        </h1>


            <?php
                if (($umur >= 0) && ($umur <17))
                {
            ?>
                <div class="alert alert-danger d-inline-block">
                    Maaf Umur anda tidak cukup
                </div>
                <?php
                }


                 elseif (($umur >= 17) && ($umur <=22))
                {
                ?>
                <div class="alert alert-success d-inline-block">
                    selamat anda boleh bergabung
                </div>
                <?php
                }
                ?>




                {{-- switch --}}
                      {{-- <div class="container text-center mt-3 py-3 bg-white">
        <h1 class="bg-dark px-3 py-1 text-white d-inline-block">
            <?php echo $nama; ?>
        </h1>
         <h1 class="bg-dark px-3 py-1 text-white d-inline-block">
            <?php echo $umur; ?>
        </h1>

        @switch($umur)
        @case(0)
        <div class="alert alert-danger d-inline-block">Tidak boleh merokok</div>

        @break
        @case(17)
        <div class="alert alert-success d-inline-block">Sudah Boleh Merokok</div>

        @break
        @default
        <div class="alert alert-dark d-inline-block">Nilai tidak valid</div>
         @endswitch --}}

    {{-- </div> --}} --}}






    </div>
Randy Brandom Yandeday  <?php echo date("Y"); ?>
</body>
</html>
