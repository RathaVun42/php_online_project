<div id="demo_info" class="container mt-5">
    <table id="example" class="table mb-5 table-hover table-striped" style="width: 80%; margin: 20px auto;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Payment method</th>
                <th>Unit</th>
                <th style="text-align: center;">Action</th>
            </tr>
        </thead>
        <tbody>
                <?php
                if (getSetting() != null) {
                    $settings = getSetting();
                    foreach ($settings as $setting) {
                        ?>
                        <tr>
                            <td><?= $setting['id'] ?></td>
                            <td><?= $setting['payment_method'] ?></td>
                            <td><?= $setting['unit'] ?></td>
                            <td style="text-align: center;">
                                <button class="btn bg-primary" id="editSetting" style="width: 70px;" data-id=<?= $setting['id'] ?>>Edit</button>
                                <button class="btn bg-danger" id="deleteSetting" style="width: 70px;" data-id=<?= $setting['id'] ?>>Delete</button>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>
        </tbody>
    </table>
</div>