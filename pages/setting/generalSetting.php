<?php
session_start();
if (isset($_SESSION['status'])) {
    ?>
    <script>
        Swal.fire({
            title: "<?= $_SESSION['status']; ?>",
            icon: "success",
            draggable: true
        });
    </script>
    <?php
}
unset($_SESSION['status']);
?>

<h1>General</h1>
<div class="container" id="container">
    <form class="form" action="./action/setting/general.php" id="form" method="post">
        <div id="telegramForm">
            <div class="formElement">
                <label for="payment_method">Payment method</label>
                <input type="text" id="payment" name="payment_method">
            </div>
            <div class="formElement">
                <label for="unit">Unit</label>
                <input type="text" id="unit" name="unit">
            </div>
        </div>
        <div id="btnDiv">
            <input type="submit" name="submit" id="submit" value="Save">
        </div>
    </form>
</div>

<?php
include "./pages/table.php"
    ?>