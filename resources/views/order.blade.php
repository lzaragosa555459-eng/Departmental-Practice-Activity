<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container mt-4">

    <h3>Create New Order</h3>

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <!-- Select Rice -->
        <div class="mb-3">
            <label>Rice Item</label>
            <select name="rice_product_id" class="form-control" id="riceSelect" required>
                <option value="">-- Select Rice --</option>

                @foreach($rices as $rice)
                    <option value="{{ $rice->id }}"
                            data-price="{{ $rice->price_per_kilo }}">
                        {{ $rice->rice_name }} - ₱{{ $rice->price_per_kilo }}/kg
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Quantity -->
        <div class="mb-3">
            <label>Quantity (kg)</label>
            <input type="number" name="quantity" id="qty" class="form-control" required>
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label>Price per kg</label>
            <input type="text" id="price" class="form-control" readonly>
        </div>

        <!-- Total -->
        <div class="mb-3">
            <label>Total Amount</label>
            <input type="text" name="total_amount" id="total" class="form-control" readonly>
        </div>

        <button type="submit" class="btn btn-success">
            Place Order
        </button>

    </form>
<script>
    let riceSelect = document.getElementById('riceSelect');
    let qty = document.getElementById('qty');
    let price = document.getElementById('price');
    let total = document.getElementById('total');

    function computeTotal() {
        let selectedOption = riceSelect.options[riceSelect.selectedIndex];
        let unitPrice = selectedOption.getAttribute('data-price') || 0;

        price.value = unitPrice;

        let quantity = qty.value || 0;

        total.value = unitPrice * quantity;
    }

    riceSelect.addEventListener('change', computeTotal);
    qty.addEventListener('input', computeTotal);
</script>
</div>
</body>
</html>