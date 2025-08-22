<?php
// Bắt đầu session
session_start();

// Khi người dùng ấn Submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu từ form
    $_SESSION['first_name'] = $_POST['first_name'];
    $_SESSION['last_name']  = $_POST['last_name'];
    $_SESSION['email']      = $_POST['email'];
    $_SESSION['invoice_id'] = $_POST['invoice_id'];
    $_SESSION['info']       = $_POST['info'];
    $_SESSION['payfor']     = isset($_POST['payfor']) ? $_POST['payfor'] : [];

    // Upload file
    if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] == 0) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES["receipt"]["name"]);
        $targetFile = $targetDir . $fileName;

        if ($_FILES["receipt"]["size"] <= 1048576) { // 1MB
            move_uploaded_file($_FILES["receipt"]["tmp_name"], $targetFile);
            $_SESSION['receipt'] = $targetFile;
        } else {
            echo "<p style='color:red'>File quá lớn! Giới hạn 1MB.</p>";
        }
    }

    // Lưu cookie email (1 phút)
    setcookie("user_email", $_POST['email'], time() + 60, "/");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment Receipt Upload Form</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f8f8; }
        .container { width: 800px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 8px #ccc; }
        h2 { text-align: center; margin-bottom: 20px; }
        .row { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .col { flex: 0 0 48%; }
        label { font-weight: bold; display: block; margin-bottom: 5px; }
        input[type=text], input[type=email], textarea, input[type=file] { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        textarea { resize: none; }
        .checkbox-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 5px; margin-top: 10px; }
        .submit-btn { display: block; margin: auto; padding: 10px 20px; background: black; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .submit-btn:hover { background: #444; }
        .result { margin-top: 30px; border: 1px solid #ccc; padding: 20px; border-radius: 8px; background: #fafafa; }
        img { max-width: 200px; margin-top: 10px; border: 1px solid #ccc; }
    </style>
</head>
<body>
<div class="container">
    <h2>Payment Receipt Upload Form</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col">
                <label>First Name</label>
                <input type="text" name="first_name" required>
            </div>
            <div class="col">
                <label>Last Name</label>
                <input type="text" name="last_name" required>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label>Email</label>
                <input type="email" name="email" required placeholder="example@example.com">
            </div>
            <div class="col">
                <label>Invoice ID</label>
                <input type="text" name="invoice_id" required>
            </div>
        </div>
        <label>Pay For</label>
        <div class="checkbox-grid">
            <label><input type="checkbox" name="payfor[]" value="15K Category"> 15K Category</label>
            <label><input type="checkbox" name="payfor[]" value="35K Category"> 35K Category</label>
            <label><input type="checkbox" name="payfor[]" value="55K Category"> 55K Category</label>
            <label><input type="checkbox" name="payfor[]" value="75K Category"> 75K Category</label>
            <label><input type="checkbox" name="payfor[]" value="116K Category"> 116K Category</label>
            <label><input type="checkbox" name="payfor[]" value="Shuttle One Way"> Shuttle One Way</label>
            <label><input type="checkbox" name="payfor[]" value="Shuttle Two Ways"> Shuttle Two Ways</label>
            <label><input type="checkbox" name="payfor[]" value="Training Cap Merchandise"> Training Cap Merchandise</label>
            <label><input type="checkbox" name="payfor[]" value="Compressport T-Shirt Merchandise"> Compressport T-Shirt Merchandise</label>
            <label><input type="checkbox" name="payfor[]" value="Buf Merchandise"> Buf Merchandise</label>
            <label><input type="checkbox" name="payfor[]" value="Other"> Other</label>
        </div>
        <br>
        <label>Please upload your payment receipt</label>
        <input type="file" name="receipt" accept="image/*" required>
        <br><br>
        <label>Additional Information</label>
        <textarea name="info" rows="4"></textarea>
        <br><br>
        <input type="submit" value="Submit" class="submit-btn">
    </form>

    <?php
    // Hiển thị lại thông tin sau khi submit
    if (!empty($_SESSION['first_name'])) {
        echo "<div class='result'>";
        echo "<h3>Thông tin bạn đã nhập:</h3>";
        echo "<p><b>First Name:</b> " . $_SESSION['first_name'] . "</p>";
        echo "<p><b>Last Name:</b> " . $_SESSION['last_name'] . "</p>";
        echo "<p><b>Email:</b> " . $_SESSION['email'] . "</p>";
        echo "<p><b>Invoice ID:</b> " . $_SESSION['invoice_id'] . "</p>";
        echo "<p><b>Pay For:</b> " . implode(", ", $_SESSION['payfor']) . "</p>";
        echo "<p><b>Additional Info:</b> " . $_SESSION['info'] . "</p>";
        if (isset($_SESSION['receipt'])) {
            echo "<p><b>Receipt Uploaded:</b></p>";
            echo "<img src='" . $_SESSION['receipt'] . "' alt='Receipt'>";
        }
        echo "<p><b>Email lưu trong Cookie:</b> " . 
             (isset($_COOKIE['user_email']) ? $_COOKIE['user_email'] : "Chưa có") . "</p>";
        echo "</div>";
    }
    ?>
</div>
</body>
</html>
