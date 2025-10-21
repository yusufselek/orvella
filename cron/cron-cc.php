<?php
include('../include/all.php');
$out = '';
$ch = curl_init();
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 300);

$q = my_mysql_query("select * from siparis where payID like 'EST%' AND durum <= 0 order by ID desc limit 0,100");

while($d = my_mysql_fetch_array($q))
{
    $out.='*-----------------------------------------------------------------------------------*<br />';
    $out.= 'ID : '.$d['ID'].' - No : '.$d['randStr'].' Kontrol ediliyor.<br />';
    list($base,$bankID,$oid) = explode('-',$d['payID']);
    $url = hq("select modData3 from banka where ID='$bankID'");
    $username = hq("select username from banka where ID='$bankID'");
    $password = hq("select password from banka where ID='$bankID'");
    $clientID = hq("select clientID from banka where ID='$bankID'");


    if(!$url)
    {
        $url = hq("select postURL from banka where ID='$bankID'");
        $url = str_replace(array('fim/est3Dgate','servlet/est3Dgate'),'servlet/cc5ApiServer',$url);
    }
    $out.= $url.'<br />';
    curl_setopt($ch, CURLOPT_URL, $url);
    $xml = '<?xml version="1.0" encoding="ISO-8859-9"?>
            <CC5Request>
                <Name>'.$username.'</Name>
                <Password>'.$password.'</Password>
                <ClientId>'.$clientID.'</ClientId>
                <OrderId>'.$oid.'</OrderId>
                <Extra><ORDERHISTORY>QUERY</ORDERHISTORY></Extra>
            </CC5Request>';
    curl_setopt($ch, CURLOPT_POSTFIELDS, $xml);
    
    $data = curl_exec($ch);
    $response = new SimpleXMLElement($data);
    if(strlen($response->ErrMsg))
        $out.='<strong>Onaylanmadı :</strong> '.$response->ErrMsg.'<br />';
    else if($response->ProcReturnCode == '00' && $response->Response == 'Approved')
    { 
        $ta = explode( "\t",$response->Extra->TRX1);
        if((string)$ta[9] == '00')
        {
            $out.='<strong>İşlem onayland.</strong><br />';
            $odemeDurum = 2;
            spPayment::finalizeDB($d['randStr'], 1);
            my_mysql_query("update sepet set durum = 2 where randStr = '".$d['randStr']."'");
            my_mysql_query("update siparis set durum = 2 where randStr = '".$d['randStr']."'");
        }        
    }
    $out.='*-----------------------------------------------------------------------------------*<br /><br />';
        
}
curl_close($ch);

if($_SESSION['admin_isAdmin'])
echo '<html>
    <head>
    <link rel="stylesheet" href="../assets/css/cron.css" />
    </head>
    <body>
    <div id="cron-log">
        <h1>EST3D Cron-Job Log</h1>
        <hr />
        '.$out.'</div>
    </body>
    </html>';
else
    echo "EST 3D Cron-Job başarıyla çalıştı.";
?>