<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div class="container mt-4">

    <h3 class="mb-3">Select Rice Products</h3>

    <div class="row">

        @foreach($rices as $rice)
            <div class="col-md-4 mb-4">

                <!-- BOX AS BUTTON -->
                <a href="{{ route('order.select', $rice->id) }}"
                   class="text-decoration-none text-dark">

                    <div class="card shadow-sm text-center"
                         style="border-radius: 12px; overflow: hidden; transition: 0.2s; cursor: pointer;">

                        <!-- IMAGE -->
                        <img src="{{ asset('images/rice-default.jpg') }}"
                             style="height: 180px; object-fit: cover;"
                             class="card-img-top">

                        <!-- CONTENT -->
                        <div class="card-body">

                            <h5>{{ $rice->rice_name }}</h5>

                            <p class="mb-1">₱{{ $rice->price_per_kilo }} / kg</p>

                            <small class="text-muted">
                                Stock: {{ $rice->stock_quantity }}
                            </small>

                        </div>

                    </div>

                </a>

            </div>
        @endforeach

    </div>

</div>
</body>
</html>