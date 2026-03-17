<?php
function getSetting(): array|null
{
    global $con;
    $query = "select * from tbl_setting";
    $execute = $con->query($query);
    if ($execute) {
        $data = [];
        while ($row = $execute->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    } else {
        return null;
    }

}
function readSettign($id){
    global $con;
    $query = $con->prepare("select * from tbl_setting where id = ?");
    $query->bind_param("i",$id);
    $query->execute();
    $result = $query->get_result();
    if ($result->num_rows > 0) {
        return $result->fetch_object();
    }else {
        return null;
    }
}
function insertSetting($payment_method,$unit){
    global $con;
    $query = $con->prepare('INSERT INTO tbl_setting(payment_method, unit) VALUES (?,?)');
    $query->bind_param("ss",$payment_method,$unit);
    $query->execute();
    if($query->affected_rows){
        return true;
    }else{
        return false;
    }
}
function deletetSetting($id){
    global $con;
    $query = $con->prepare("DELETE FROM tbl_setting WHERE id = ? ");
    $query->bind_param('i',$id);
    $query->execute();
    if($query->affected_rows){
        return true;
    }else{
        return false;
    }
}
function insertTelegram($token, $chatid, $groupid, $status){
    global $con;
    $query = $con->prepare('INSERT INTO `tbl_telegram`(`token`, `chatid`, `groupid`, `status`) VALUES (?,?,?,?)');
    $query->bind_param("ssss",$token,$chatid, $groupid, $status);
    $query->execute();
    if($query->affected_rows){
        return true;
    }else{
        return false;
    }
}
?>