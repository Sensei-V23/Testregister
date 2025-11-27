<?php
    // เชื่อมต่อฐานข้อมูล
    $conn = new mysqli("localhost", "root", "", "mydatainfo");

    // ถ้ามี error
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // รับค่าจากฟอร์ม
    $username = $_POST['username'];
    $password = $_POST['password'];

    // คำสั่งเช็คผู้ใช้
    $stmt = $conn->prepare("SELECT * FROM users WHERE Username=? AND Password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    $result = $stmt->get_result();

    // ถ้าเจอผู้ใช้
    if ($result->num_rows > 0) {

        // redirect ไปหน้า home หรือ dashboard
        header("Location: home.html");
        exit();

    } else {
        echo "<script>
            alert('ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!');
            window.location = 'login.html';
            </script>";
        exit();
    }


    $stmt->close();
    $conn->close();
?>
