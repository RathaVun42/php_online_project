<?php
require_once "../init/init.php";
if (isset($_GET['id'])) {
    if(isset($_POST['cancel'])){
        header("Location: ../../index.php?page=setting&tap=generalSetting");
        exit();
    }
    if(isset($_POST['save'])){
        $payment_method = $_POST['payment_method'];
        $unit = $_POST['unit'];
        header("Location: ../../index.php?page=setting&tap=generalSetting");
        exit();
    }

    $setting = readSettign($_GET['id']);
    if ($setting) {
        ?>
        <div id="myModal" class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit setting</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="justify-content: center;">
                        <form action="edit.php?id=<?= $_GET['id'] ?>" method="post">
                            <div class="mb-3">
                                <label for="payment" class="form-label">Payment method</label>
                                <input type="text" id="payment" name="payment_method" class="form-control" value="<?= $setting->payment_method ?>">
                            </div>

                            <div class="mb-3">
                                <label for="unit" class="form-label">Unit</label>
                                <input type="text" id="unit" name="unit" class="form-control" value="<?= $setting->unit ?>">
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="cancel" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" name="save" class="btn btn-primary">Save changes</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
?>

<!-- Modal -->


<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Select the modal element
        const myModalEl = document.getElementById('myModal');
        // Initialize Bootstrap modal object
        const myModal = new bootstrap.Modal(myModalEl);
        myModal.show();

    });
</script>