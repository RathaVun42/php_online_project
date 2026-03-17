<?php
    session_start();
    if(isset($_SESSION['status'])){
        echo $_SESSION['status'];
    }
    unset($_SESSION['status']);
?>

<h1>Telegram</h1>
<div class="container" id="container">
    <form class="form" method="post" action="./action/setting/telegram.php" id="form">
        <div id="telegramForm">
            <div class="formElement">
                <label for="token">Token</label>
                <input type="text" id="token" name="token">
            </div>
            <div class="formElement">
                <label for="chat_id">Chat id</label>
                <input type="text" id="chat_id" name="chat_id">
            </div>
            <div class="formElement">
                <label for="group_id">Group id</label>
                <input type="text" id="group_id" name="group_id">
            </div>
            <div class="formElement">
                <label for="status">Status</label>
                <input type="text" id="status" name="status">
            </div>
        </div>
        <div id="btnDiv">
            <input type="submit" name="submit" id="submit" value="Save">
        </div>
    </form>
</div>