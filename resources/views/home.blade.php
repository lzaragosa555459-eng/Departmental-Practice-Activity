<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div class="container mt-4">
    <h3>Rice Menu</h3>

    <a href="{{ route('rice.create') }}" class="btn btn-success mb-3">
        Add Rice
    </a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Price / KG</th>
                <th>Stock</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($rices as $rice)
                <tr>
                    <td>{{ $rice->rice_name }}</td>
                    <td>{{ $rice->price_per_kilo }}</td>
                    <td>{{ $rice->stock_quantity }}</td>
                    <td>{{ $rice->description }}</td>
                    <td>
                        <a href="{{ route('rice.edit', $rice->id) }}" class="btn btn-primary btn-sm">Edit</a>

                        <form action="{{ route('rice.delete', $rice->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>