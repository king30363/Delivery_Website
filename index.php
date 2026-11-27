<?php 
    session_start();
    include ('system/server.php');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRTC Food Delivery : Rider</title>
    <link href="system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="system/custom-style.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

    <div class="p-4 bg-white border rounded shadow" style="width: 100%; max-width: 400px;" >
        <div class="text-center mb-3">
            <h3 class="fw-bold text-primary">SRTC Food Delivery</h3>
            <img src="image/Logo.jpg" alt="Logo" class="img-fluid rounded-circle w-25">
        </div>
        <h2 class="text-center mb-4"></h2> 
        <label for="pageSelect" class="form-label">เลือกผู้ใช้:</label>
        <select id="pageSelect" class="form-select" onchange="goToPage()">
            <option value="">-- เลือก --</option>
            <option value="/Delivery_Website_Final/admin">Admin</option>
            <option value="/Delivery_Website_Final/owner">Owner</option>
            <option value="/Delivery_Website_Final/customer">Customer</option>
            <option value="/Delivery_Website_Final/rider">Rider</option>
            <option value="/Delivery_Website_Final/image">Image</option>
        </select>
    </div>

<script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
    function goToPage() {
        var url = document.getElementById("pageSelect").value;
        if (url) {
            window.location.href = url;
        }
    }
</script>
</body>
</html>