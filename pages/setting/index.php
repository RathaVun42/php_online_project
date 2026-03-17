<h2>Setting</h2>
<ul class="nav nav-tabs" style="margin-top: 5%; position: sticky; top: 0px">
  <li class="nav-item">
    <a class="nav-link" href="?page=setting&tap=generalSetting">General settings</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="?page=setting&tap=telegramSetting">Telegram</a>
  </li>

</ul>

<?php
$availableTaps = ['generalSetting', 'telegramSetting'];
$tap = '';
if (isset($_GET['tap'])) {
  $tap = $_GET['tap'];
} else {
  header("Location: ?page=setting/index&tap=generalSetting");
  exit();
}
if (!in_array($tap, $availableTaps)) {
  $tap = 'generalSetting';
}
include __DIR__ . "/$tap.php";
?>