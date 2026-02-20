<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

header('Content-Type: application/json');

$name    = htmlspecialchars($_POST['name']);
$email   = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$subject = htmlspecialchars($_POST['subject']);
$message = nl2br(htmlspecialchars($_POST['message']));

if (!$email) {
  echo json_encode(["success" => false, "error" => "Email inválido"]);
  exit;
}

$mail = new PHPMailer(true);

try {
  $mail->isSMTP();
  $mail->Host       = "smtp.gmail.com";
  $mail->SMTPAuth   = true;
  $mail->Username   = "mindoShelton55@gmail.com";
  $mail->Password   = "SENHA_DE_APLICACAO";
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $mail->Port       = 587;

  $mail->setFrom("mindoShelton55@gmail.com", "Site Oficial");
  $mail->addAddress("mindoShelton55@gmail.com");
  $mail->addReplyTo($email, $name);

  $mail->isHTML(true);
  $mail->Subject = "📩 $subject";
  $mail->Body = "
    <h2>Nova mensagem do site</h2>
    <p><strong>Nome:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Assunto:</strong> $subject</p>
    <hr>
    <p><strong>Mensagem:</strong><br>$message</p>
  ";

  $mail->send();
  echo json_encode(["success" => true]);

} catch (Exception $e) {
  echo json_encode(["success" => false, "error" => "Erro no envio"]);
}
