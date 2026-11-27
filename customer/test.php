<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary</title>
    <link href="../system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../system/custom-style.css" rel="stylesheet">
    <style>
        /* CSS สำหรับซ่อนปุ่มตอนพิมพ์ */
        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <!-- Header -->
        <div class="text-center mb-4">
            <h1 class="display-5">Order Summary</h1>
            <p class="lead">Thank you for your purchase!</p>
        </div>

        <!-- Order Details -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Order #12345</h5>
                <p class="card-text">Placed on: <strong>November 22, 2024</strong></p>
                <hr>

                <!-- Table for order items -->
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">Item</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Product A</td>
                            <td>2</td>
                            <td>$20.00</td>
                        </tr>
                        <tr>
                            <td>Product B</td>
                            <td>1</td>
                            <td>$15.00</td>
                        </tr>
                        <tr>
                            <td>Product C</td>
                            <td>3</td>
                            <td>$45.00</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-end">Total</th>
                            <th>$80.00</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Delivery Information -->
        <div class="card shadow-sm my-4">
            <div class="card-body">
                <h5 class="card-title">Delivery Details</h5>
                <p><strong>Name:</strong> John Doe</p>
                <p><strong>Address:</strong> 123 Main Street, Cityville</p>
                <p><strong>Delivery Date:</strong> November 25, 2024</p>
            </div>
        </div>

        <!-- Footer with buttons -->
        <div class="text-center">
            <button class="btn btn-primary print-btn" onclick="window.print()">Print Summary</button>
            <a href="home.html" class="btn print-btn btn-secondary">Back to Home</a>
        </div>
    </div>

    <script src="../system/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
