<style>
	.title {
		font-family: Arial;
    	padding: 136px 0;
    	text-align: center;
	}
	.success {
		color: green;
	}
	.error {
		color: red;
	}
</style>
<?php 
	ob_start(); //добавил
	require './phpmailer/config.php'; //Файл конфигурации для вашего smtp сервера
    require './phpmailer/PHPMailerAutoload.php';
	require 'connection.php';

	$post_id = $_GET['id'];
	
	$link = mysqli_connect($host, $user, $password, $database) 
        or die("Ошибка " . mysqli_error($link));

    $query_for_id   = "SELECT * FROM confirm_order WHERE id = ". $post_id ;
    $result_with_id = mysqli_query($link, $query_for_id);
    for ($data = []; $row = mysqli_fetch_assoc($result_with_id); $data[] = $row);

    if ($data[0]['send'] == false) {

		$template = file_get_contents('confirm-email-client.tpl');

		$headers = "Content-type: text/html; charset=\"base64_encode(UTF-8)\"";
		$headers .= "From: От кого письмо <from@example.com>\r\n"; 
		$headers .= "Reply-To: reply-to@example.com\r\n"; 

		$template = str_replace("<!-- #{number} -->", $data[0]['number'], $template);
		$template = str_replace("<!-- #{email} -->", $data[0]['email'], $template);
		$template = str_replace("<!-- #{time} -->", $data[0]['date'], $template);
		$template = str_replace("<!-- #{start_time_info} -->", $data[0]['start_time'], $template);
		$template = str_replace("<!-- #{end_time_info} -->", $data[0]['end_time'], $template);
		$template = str_replace("<!-- #{table} -->", $data[0]['table_type'], $template);

		$mail = new PHPMailer();
    	$mail->CharSet = 'utf-8';


	    $mail->IsSMTP(); // Указываем режим работы с SMTP сервером
	    $mail->addAddress($data[0]['email']);
	    $mail->Host       = $__smtp['host'];  // Host SMTP сервера: ip или доменное имя
	    $mail->SMTPDebug  = 0;
	    $mail->SMTPAuth   = $__smtp['auth'];  // Наличие авторизации на SMTP сервере
	    $mail->Port       = $__smtp['port'];  // Порт SMTP сервера
	    $mail->SMTPSecure = $__smtp['secure'];  // Тип шифрования. Например ssl или tls
	    $mail->Username = $__smtp['username']; // Имя пользователя на SMTP сервере 
	    $mail->Password = $__smtp['password']; // Пароль от учетной записи на SMTP сервере
	    $mail->MsgHTML($template);
	    $mail->Subject = 'Підтверждення броні';




	    if ($mail->send()) {
	    	?>
	    		<div class="title success">
	    			<h1>
	    				Письмо было успешно отправлено клиенту!<br>
	    				Бронь принята!
	    			</h1>
	    		</div>
	    	<?php
	    	$update_col_send = "UPDATE confirm_order SET send = true WHERE id =". $post_id ;
	    	$update_query 	 = mysqli_query($link, $update_col_send);
	    } else {
	    	?>
	    		<div class="title error">
	    			<h1>
	    				Проблема с отправкой сообщения! Попробуйте еще раз
	    			</h1>
	    		</div>
	    	<?php	
	    }
    } else {
    	?>
    		<div class="title error">
    			<h1>
    				Сообщение уже отправлялось клиенту. Повтор невозможен!
    			</h1>
	    	</div>
    	<?php
    }


    header("refresh: 5; url=/")
    
?>