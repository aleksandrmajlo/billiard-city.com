<?php
$recipients = 'fixuhay@key-mail.net';

//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
//$recipients = 'aleksandrmajlo@gmail.com';

try {
    require __DIR__ . '/phpmailer/config.php'; //Файл конфигурации для вашего smtp сервера
    require __DIR__ . '/phpmailer/PHPMailerAutoload.php';


    preg_match_all("/([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)/", $recipients, $addresses, PREG_OFFSET_CAPTURE);


    if (!count($addresses[0])) {
        die('MF001');
    }

//    if (preg_match('/^(127\.|192\.168\.)/', $_SERVER['REMOTE_ADDR'])) {
//        die('MF002');
//    }

    $template = file_get_contents('rd-mailform.tpl');
    if (isset($_POST['form-type'])) {
        switch ($_POST['form-type']) {
            case 'contact':
                $subject = 'Повідомлення від відвідувача вашого сайту';
                break;
            case 'subscribe':
                $subject = 'Запит на підписку';
                break;
            case 'order':
                $subject = 'Запит на замовлення';
                break;
            default:
                $subject = 'Повідомлення від відвідувача вашого сайту';
                break;
        }
    } else {
        die('MF004');
    }
    if (isset($_POST['email'])) {
        $template = str_replace(
            array("<!-- #{FromState} -->", "<!-- #{FromEmail} -->"),
            array("Пошта:", $_POST['email']),
            $template);
    } else {
        die('MF003');
    }
    if (isset($_POST['date'])) {
        $template = str_replace(
            array("<!-- #{date} -->", "<!-- #{dateInfo} -->"),
            array("День броні:", $_POST['date']),
            $template);
    } else {
        die('MF003');
    }

    if (isset($_POST['start_time'])) {
        $template = str_replace(
            array("<!-- #{start_time} -->", "<!-- #{start_time_info} -->"),
            array("Час початку броні:", $_POST['start_time']),
            $template);
    } else {
        die('MF003');
    }

    if (isset($_POST['end_time'])) {
        $template = str_replace(
            array("<!-- #{end_time} -->", "<!-- #{end_time_info} -->"),
            array("Час закінчення броні:", $_POST['end_time']),
            $template);
    } else {
        die('MF003');
    }

    if (isset($_POST['phone'])) {
        $template = str_replace(
            array("<!-- #{phone} -->", "<!-- #{phoneNumber} -->"),
            array("Телефон:", $_POST['phone']),
            $template);
    } else {
        die('MF003');
    }

    if (isset($_POST['table'])) {
        $template = str_replace(
            array("<!-- #{table} -->", "<!-- #{tableType} -->"),
            array("Стiл:", $_POST['table']),
            $template);
    } else {
        die('MF003');
    }

    if (isset($_POST['message'])) {
        $template = str_replace(
            array("<!-- #{MessageState} -->", "<!-- #{MessageDescription} -->"),
            array("Message:", $_POST['message']),
            $template);
    }

    preg_match("/(<!-- #{BeginInfo} -->)(.|\n)+(<!-- #{EndInfo} -->)/", $template, $tmp, PREG_OFFSET_CAPTURE);
    foreach ($_POST as $key => $value) {
        if ($key != "email" && $key != "message" && $key != "form-type" && $key != "date" && $key != "start_time" && $key != "end_time" && $key != "table" && $key != "phone" && !empty($value)) {
            $info = str_replace(
                array("<!-- #{BeginInfo} -->", "<!-- #{InfoState} -->", "<!-- #{InfoDescription} -->"),
                array("", ucfirst($key) . ':', $value),
                $tmp[0][0]);

            $template = str_replace("<!-- #{EndInfo} -->", $info, $template);
        }
    }
    // отправка на сайт  брони
    require __DIR__.'/curl.php';

    $template = str_replace(
        array("<!-- #{Subject} -->", "<!-- #{SiteName} -->"),
        array($subject, $_SERVER['SERVER_NAME']),
        $template);

    $mail = new PHPMailer();

    $mail->IsSMTP(); // Указываем режим работы с SMTP сервером
    $mail->addAddress($__smtp['username']);
    $mail->Host = $__smtp['host'];  // Host SMTP сервера: ip или доменное имя
    $mail->SMTPDebug = 0;
    $mail->SMTPAuth = $__smtp['auth'];  // Наличие авторизации на SMTP сервере
    $mail->Port = $__smtp['port'];  // Порт SMTP сервера
    $mail->SMTPSecure = $__smtp['secure'];  // Тип шифрования. Например ssl или tls
    $mail->Username = $__smtp['username']; // Имя пользователя на SMTP сервере 
    $mail->Password = $__smtp['password']; // Пароль от учетной записи на SMTP сервере

    $mail->From = $_POST['email'];

    # Attach file
    if (isset($_FILES['file']) &&
        $_FILES['file']['error'] == UPLOAD_ERR_OK) {
        $mail->AddAttachment($_FILES['file']['tmp_name'],
            $_FILES['file']['name']);
    }

    if (isset($_POST['name'])) {
        $mail->FromName = $_POST['name'];
    } else {
        $mail->FromName = "Відвідувач сайту";
    }
    // Отправка данных в БД
    require_once __DIR__.'/send-data-db.php';
    // --------------------
    $mail->CharSet = 'utf-8';
    $mail->Subject = $subject;
    $mail->MsgHTML($template);
    $r = $mail->send();

    die('MF000');

} catch (phpmailerException $e) {
    die('MF254');
} catch (Exception $e) {
//    die('MF255');
    die('MF000');
}
