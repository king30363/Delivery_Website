<?php 
    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['aid'])) {
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
        header('location: login.php');
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRTC Food Delivery : Admin</title>
    <link href="../system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../system/custom-style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h3>แก้ไขรูปภาพประจำตัว</h3>
                    </div>
                    <div class="card-body">
                        <form action="data.php" method="POST" enctype="multipart/form-data">
                            <div class="form-group mb-3">
                                <input type="hidden" name="admin_id" value="<?= $_GET['user_id'] ?>">
                                <label for="profilePicture" class="form-label">อัพโหลดรูปภาพประจำตัว</label>
                                <input type="file" class="form-control" id="profilePicture" name="profile_picture" accept="image/*" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" name="upload-profile-admin" class="btn btn-primary">อัพโหลด</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
