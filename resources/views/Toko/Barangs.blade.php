<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Toko Takupas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-sm navbar-dark bg-dark">
    <div class="container">
        <ul class="navbar-nav mx-auto">
            <li class="nav-item">
                <a class="nav-link active" href="/Barangss">Barang</a>
            </li>
             <li class="nav-item">
                <a class="nav-link" href="/Penjual">Penjual</a>
            </li>
             <li class="nav-item">
                <a class="nav-link" href="/Foto">Foto</a>
            </li>
        </ul>
    </div>
</nav>


       <div class="container text-center mt-3 pt-3 bg-orange">
        <h1 class="mb-3">Nama Barang</h1>
       <div class="Row">
        <div class="col-sm-8 col-md-6 m-auto">
        <br>
        <ol class="list-group">
      @forelse ($Baranga as $brem )
        <li class="list-group-item">{{ $brem }}</li>
      @empty
        <div class="alert alert-dark d-inline-block">
            Data kosong
        </div>
      @endforelse
         </ol>
       </div>
    </div>
</div>









 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
