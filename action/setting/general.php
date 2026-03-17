<?php
    require_once "../init/init.php";
    if(isset($_POST['submit'])){
        $payment_method = $_POST['payment_method'];
        $unit = $_POST['unit'];
        if(insertSetting($payment_method,$unit)){
            $_SESSION['status'] = "Insert successfully";
        }else{
            $_SESSION['status'] = "Failed";
        }
    }
    header("Location: ../../index.php?page=setting&tap=generalSetting");
    exit();
?>