<?php
    require_once "../init/init.php";
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        if(deletetSetting($id)){
            $_SESSION['status'] = "Deleted successfully";
        }else{
            $_SESSION['status'] = "Deleted failed";
        }
    }
    header("Location: ../../index.php?page=setting&tap=generalSetting");
    exit();
?>