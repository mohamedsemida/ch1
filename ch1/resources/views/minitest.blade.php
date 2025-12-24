<!DOCTYPE html>
<html>
<head>
    <title>MiniTest - Supermarket Bill</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2 class="mb-4">Supermarket Bill</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Item</th>
                <th>Price (EGP)</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>
            @php $grandTotal = 0; @endphp

            @foreach ($bill as $item)
                @php 
                    $total = $item['price'] * $item['quantity'];
                    $grandTotal += $total;
                @endphp

                <tr>
                    <td>{{ $item['item'] }}</td>
                    <td>{{ $item['price'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ $total }}</td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr class="table-secondary">
                <th colspan="3">Grand Total</th>
                <th>{{ $grandTotal }} EGP</th>
            </tr>
        </tfoot>
    </table>

</body>
</html>
