<?php
session_start();
session_unset(); // Xóa hết các biến session
session_destroy(); // Hủy session
header("Location: trangchu.php"); // Chuyển hướng về trang chủ
exit();
?>