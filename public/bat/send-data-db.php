<?php 


    require 'connection.php';

	$post_email 		= $_POST['email'];
    $post_phone 		= $_POST['phone'];
    $post_date 			= $_POST['date'];
    $start_time         = $_POST['start_time'];
    $end_time           = $_POST['end_time'];
    $post_choose_table  = $_POST['table'];

    $link = mysqli_connect($host, $user, $password, $database) 
        or die("Ошибка " . mysqli_error($link));
     
    $query ="INSERT INTO confirm_order VALUES (NULL,' $post_email ', ' $post_phone ', ' $post_date ', ' $start_time ', ' $end_time ', '$post_choose_table', false);";
    $result = mysqli_query($link, $query) or die("Ошибка " . mysqli_error($link));

    $query_for_id   = "SELECT * FROM confirm_order ORDER BY id DESC LIMIT 1";
    $result_with_id = mysqli_query($link, $query_for_id);

    for ($data = []; $row = mysqli_fetch_assoc($result_with_id); $data[] = $row);


    $template = str_replace("<!-- #{OrderConfirm} -->", "http://billiard-city.com/bat/activate-order.php?id=" . $data[0]['id'], $template);

    mysqli_close($link);
?>