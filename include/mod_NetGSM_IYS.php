<?php
$gelendegerler = file_get_contents("php://input");

if ($gelendegerler) {
    $data             = json_decode($gelendegerler, true);
    if ($data['submitid']) {
        include('all.php');
        $value = ($data['status'] == 'ONAY' ? 1 : 2);
        $db = (filter_var($data['recipient'], FILTER_VALIDATE_EMAIL) ? 'ebulten' : 'ebultenSMS');
        my_mysql_query("update user set $db = $value where (ngeuid = '" . addslashes($data['submitid']) . "' OR  ngsuid='" . addslashes($data['submitid']) . "')");
        exit('OK');
    }
}

autoAddFormField('user', 'ngeuid', 'VAR-64');
autoAddFormField('user', 'ngsuid', 'VAR-64');

function netGSMInsert($set, $value, $userID)
{
    $db = (filter_var($set, FILTER_VALIDATE_EMAIL) ? 'ngeuid' : 'ngsuid');
    try {
        $arr_acc = array(
            "header" => array("username" => siteConfig('SMS_username'), "password" => siteConfig('SMS_password'), "brandCode" => siteConfig('SMS_originator')),
            "body" => array(
                "data" => [
                    array(
                        "type"           => "MESAJ",
                        "source"            => "HS_WEB",
                        "recipient"    => $set,
                        "status"              => ($value ? 'ONAY' : 'RET'),
                        "consentDate"  => date('Y-m-d H:i:s'),
                        "recipientType" => "BIREYSEL"
                    )
                ]
            )
        );
        $url_acc = "https://api.netgsm.com.tr/iys/add";
        $content_acc = json_encode($arr_acc);
        $send_acc = curlitjsonNetGSM($url_acc, $content_acc);
        $send_acc = json_decode($send_acc, 1);
        $uid = $send_acc['uid'];
        if ($uid)
            my_mysql_query("update user set $db='$uid' where ID='$userID'");
        return $uid;
    } catch (Exception $exc) {
        return $exc->getMessage();
    }
}

function curlitjsonNetGSM($url, $content)
{
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt(
        $curl,
        CURLOPT_HTTPHEADER,
        array("Content-type: application/json")
    );
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $content);
    $json_response = curl_exec($curl);
    //$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);
    return ($json_response);
}
