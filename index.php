<?php

    require_once __DIR__."/cofig/connection.php";
    require_once __DIR__."/action/functions/func.auth.php";
    include_once __DIR__."/pages/header.php";
    include_once __DIR__."/pages/navbar.php";
    $availbePages = ["setting/index","other"];


    $page ="";
    if(isset($_GET['page'])){
        $page = $_GET['page'];
    }
    if(!in_array($page, $availbePages) || empty($page)){
        $page = "setting/index";
    }
    
    include __DIR__."/pages/".$page.".php";
    
    


    include_once "./pages/footer.php";
?>