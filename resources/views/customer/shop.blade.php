<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rice Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">


    <h3 class="text-center mb-4">Select Rice Products</h3>
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-success"
                data-bs-toggle="modal"
                data-bs-target="#proceedOrderModal">
            Proceed Order
        </button>
    </div>
    

    <div class="row">

        @foreach($rices as $rice)
            <div class="col-md-4 mb-4">

                <div class="card shadow-sm h-100 border-0">

                    <!-- IMAGE -->
                    <img src="{{ asset('images/rice-default.jpg') }}"
                         class="card-img-top"
                         style="height: 200px; object-fit: cover;">

                    <!-- BODY -->
                    <div class="card-body text-center">

                        <h5 class="fw-bold">{{ $rice->rice_name }}</h5>

                        <p class="text-success mb-1">
                            ₱{{ $rice->price_per_kilo }} / kg
                        </p>

                        <p class="text-muted small">
                            Stock: {{ $rice->stock_quantity }} kg
                        </p>

                    </div>

                    <!-- BUTTON -->
                    <div class="card-footer bg-white border-0 text-center">

                        <button class="btn btn-primary btn-sm w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#orderModal{{ $rice->id }}">
                            Add Order
                        </button>

                    </div>

                </div>

            </div>

            <!-- ✅ MODAL -->
            <div class="modal fade" id="orderModal{{ $rice->id }}" tabindex="-1">

                <div class="modal-dialog">
                    <div class="modal-content">

                        <form action="{{ route('order.store', $rice->id) }}" method="POST">
                            @csrf

                            <div class="modal-header">
                                <h5 class="modal-title">
                                    Order {{ $rice->rice_name }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">



                                <!-- HIDDEN RICE ID -->
                                <input type="hidden" name="rice_product_id" value="{{ $rice->id }}">

                                <!-- PRICE -->
                                <div class="mb-3">
                                    <label>Price per kg</label>
                                    <input type="text" class="form-control"
                                           value="{{ $rice->price_per_kilo }}" readonly>
                                </div>

                                <!-- QUANTITY -->
                                <div class="mb-3">
                                    <label>Quantity (kg)</label>
                                    <input type="number" name="quantity"
                                           class="form-control"
                                           min="1"
                                           required>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Cancel
                                </button>

                                <button type="submit" class="btn btn-success">
                                    Place Order
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>

        @endforeach

    </div>

</div>
<div class="modal fade" id="proceedOrderModal" tabindex="-1">

    <div class="modal-dialog">
        <div class="modal-content">

            <form action="" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Proceed Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <!-- CUSTOMER NAME -->
                    <div class="mb-3">
                        <label>Customer Name</label>
                        <input type="text" name="customer_name"
                               class="form-control"
                               placeholder="Enter your name"
                               required>
                    </div>

                    @foreach($store as $st)
                        <p>{{ $st->rice_name ?? 'You are about to place your order.'}} <span>{{ $quantity }}</span></p>
                    @endforeach
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-success">
                        Confirm Order
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>