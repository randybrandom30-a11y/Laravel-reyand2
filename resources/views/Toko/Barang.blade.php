<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    {{-- <div class="container text-center mt-3 pt-3 bg-orange">
        <h1 class="bg-dark px-3 py-1 text-white d-inline-block">{{ $nama }}</h1>
        <br>
        @foreach ( $umur as $val )
        <div class="alert alert-info d-inline-block">{{ $val }}</div>

        @endforeach
    </div> --}}

{{-- foreelse --}}

    {{-- <div class="container text-center mt-3 pt-3 bg-orange">
        <h1 class="bg-dark px-3 py-1 text-white d-inline-block">{{ $nama }}</h1>
        <br>
        @forelse ($umur as $vall )
        @if(($vall >= 0) && ($vall < 49))
        <div class="alert alert-danger d-inline-block">
            {{ $vall }}
        </div>
        @elseif (($vall >= 0) && ($vall <= 100))
        <div class="alert alert-success d-inline-block">
            {{ $vall }}
        </div>
        @endif
        @empty
        <div class="alert alert-dark d-inline-block">
            sonde ada data
        </div>
        @endforelse --}}
    {{-- </div> --}}


    {{-- <div class="container text-center mt-3 pt-3 bg-orange">
        <h1 class="bg-dark px-3 py-1 text-white d-inline-block">{{ $nama }}</h1>
        <br>
         @foreach ($umur as $rex )
        @if($rex < 50)
            @break
        @endif
        <div class="alert alert-succes d-inline-block">
            {{ $rex }}
        </div>
        @endforeach
        <div class=""></div> --}}


        {{-- Forelse --}}













     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
