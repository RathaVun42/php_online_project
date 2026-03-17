<?php
require_once "../init/init.php";
if(isset($_POST['submit'])){
    $token = $_POST['token'];
    $chat_id = $_POST['chat_id'];
    $group_id = $_POST['group_id'];
    $status = $_POST['status'];
    if(insertTelegram($token, $chat_id, $group_id, $status)){
        $_SESSION['status'] = "Inserted successfully";
    }else{
        $_SESSION['status'] = "Failed";
    }
}
header("Location: ../../index.php?page=setting&tap=telegramSetting");
exit();
?>