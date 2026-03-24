<?php

// $url = "http://localhost/Absolute-Backend/hrms/index.php/admin/AutoUpdate/update_leave_balance/mysecurekey123";
$url = 'http://localhost/Absolute-Backend/hrms/index.php/admin/AutoUpdate/check_working_attandance/mysecurekey123';

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);

if ($result === false) {
    $error = curl_error($ch);
    echo "Curl error: $error\n";
    file_put_contents('cron_error.txt', $error."\n", FILE_APPEND);
} else {
    echo $result;
    file_put_contents('cron_log.txt', date('Y-m-d H:i:s').' → '.$result."\n", FILE_APPEND);
}

curl_close($ch);
