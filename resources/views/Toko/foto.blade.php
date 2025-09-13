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
                <a class="nav-link " href="/Barangss">Barang</a>
            </li>
             <li class="nav-item">
                <a class="nav-link" href="/Penjual">Penjual</a>
            </li>
             <li class="nav-item">
                <a class="nav-link active" href="/Foto">Foto</a>
            </li>
        </ul>
    </div>
</nav>


    <div class="container text-center mt-3 pt-3 bg-orange">
    <h1 class="mb-3">Foto</h1>
    <div class="row">
        <div class="col-3">
            <img src="{{ asset('IMG/foto1.jpg') }}" class="img-thumbnail img-fluid">
        </div>
        <div class="col-3">
             <img src="{{ asset('IMG/foto2.jpg') }}" class="img-thumbnail img-fluid">
        </div>
        <div class="col-3">
            <img src="{{ asset('IMG/foto3.jpg') }}" class="img-thumbnail img-fluid">
        </div>
        <div class="col-3">
            <img src="{{ asset('IMG/foto4.jpg') }}" class="img-thumbnail img-fluid">
        </div>
    </div>
    </div>

>







 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
