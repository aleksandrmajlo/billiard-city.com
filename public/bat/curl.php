<?php
$postRequest = array(
    'booking_from'=>$_POST['date'].' '.$_POST['start_time'],
    'booking_before'=>$_POST['date'].' '.$_POST['end_time'],
    'phone' => $_POST['phone'],
    'email' => $_POST['email'],
    'note' => $_POST['table']
);
$cURLConnection = curl_init('https://p.bb-crm.com/booking/Lending');
// закоментировать
//$cURLConnection = curl_init('http://bb.crm.hard/booking/Lending');

curl_setopt($cURLConnection, CURLOPT_POSTFIELDS, $postRequest);
curl_setopt($cURLConnection, CURLOPT_RETURNTRANSFER, true);
$apiResponse = curl_exec($cURLConnection);
curl_close($cURLConnection);
$jsonArrayResponse =json_decode($apiResponse);



