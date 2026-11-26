<?php
use PHPMailer\PHPMailer\PHPMailer;

const SMTP_USERNAME = 'bf7c79001@smtp-brevo.com';
const SMTP_PASSWORD = 'xsmtpsib-86958511111539249ae1901a75234a681734b5e977819c835b3b6544204397f3-J3qqm1keRHlgwHVO';

const EMAIL_FROM = 'noahduartealves@gmail.com';

const APP_BASE_URL = 'https://instituto-atlas.freedev.app';

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

function enviarEmail(string $emailDestinatario, string $nomeDestinatario, string $linkRedefinicao): void
{
    if (SMTP_USERNAME === '' || SMTP_PASSWORD === '' || EMAIL_FROM === '' || APP_BASE_URL === '') {
        throw new RuntimeException('Preencha as configurações SMTP e a URL base em email/email.php.');
    }

    if (!filter_var(APP_BASE_URL, FILTER_VALIDATE_URL) || !preg_match('/^https?:\/\//i', APP_BASE_URL)) {
        throw new RuntimeException('A URL base configurada em email/email.php é inválida.');
    }

    if (!filter_var(EMAIL_FROM, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('O endereço do remetente configurado em email/email.php é inválido.');
    }

    $mail = new PHPMailer(true);
    $nomeSeguro = htmlspecialchars($nomeDestinatario, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $linkSeguro = htmlspecialchars($linkRedefinicao, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    $mail->isSMTP();
    $mail->Host = 'smtp-relay.brevo.com';
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom(EMAIL_FROM, 'Instituto Atlas');
    $mail->addAddress($emailDestinatario, $nomeDestinatario);
    $mail->isHTML(true);
    $mail->Subject = 'Recuperação de senha';
    $mail->Body = '<!DOCTYPE html>
<html lang="pt-BR">
<body style="margin:0;padding:0;background-color:#f7f7ff;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f7f7ff;">
  <tr><td align="center" style="padding:32px 16px;">
    <table role="presentation" width="560" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:560px;background-color:#ffffff;border:1px solid #ececf6;border-radius:18px;overflow:hidden;font-family:Arial,Helvetica,sans-serif;">
      <tr><td align="center" style="background-color:#192b49;padding:30px 24px;">
        <div style="font-size:11px;font-weight:bold;letter-spacing:4px;color:#d6c3ff;">INSTITUTO</div>
        <div style="font-size:28px;font-weight:bold;letter-spacing:2px;color:#ffffff;margin-top:6px;">ATLAS</div>
      </td></tr>
      <tr><td style="background-color:#7654d8;height:4px;line-height:4px;font-size:0;">&nbsp;</td></tr>
      <tr><td style="padding:36px 36px 12px 36px;color:#202b40;">
        <h1 style="margin:0 0 16px 0;font-size:24px;line-height:1.3;color:#192b49;">Redefinir sua senha</h1>
        <p style="margin:0 0 14px 0;font-size:15px;line-height:1.7;color:#202b40;">Olá, <strong>' . $nomeSeguro . '</strong>.</p>
        <p style="margin:0 0 26px 0;font-size:15px;line-height:1.7;color:#657187;">Recebemos uma solicitação para redefinir a senha da sua conta no portal do Instituto Atlas. Clique no botão abaixo para criar uma nova senha.</p>
      </td></tr>
      <tr><td align="center" style="padding:0 36px 28px 36px;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
          <td align="center" bgcolor="#7251d3" style="background-color:#7251d3;border-radius:10px;">
            <a href="' . $linkSeguro . '" style="display:inline-block;padding:16px 34px;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:bold;color:#ffffff;text-decoration:none;border-radius:10px;">Redefinir minha senha</a>
          </td>
        </tr></table>
      </td></tr>
      <tr><td style="padding:0 36px 32px 36px;">
        <div style="background-color:#f4f1ff;border-left:4px solid #7654d8;border-radius:6px;padding:14px 16px;font-size:13px;line-height:1.6;color:#4a4f6a;">
          O link é válido por <strong>1 hora</strong>. Se você não solicitou a recuperação, ignore este e-mail: sua senha continuará a mesma.
        </div>
        <p style="margin:22px 0 6px 0;font-size:12px;line-height:1.6;color:#8891a5;">Se o botão não funcionar, copie e cole este endereço no navegador:</p>
        <p style="margin:0;font-size:12px;line-height:1.6;word-break:break-all;"><a href="' . $linkSeguro . '" style="color:#6849c8;">' . $linkSeguro . '</a></p>
      </td></tr>
      <tr><td align="center" style="background-color:#f7f7ff;border-top:1px solid #ececf6;padding:20px 24px;font-size:11px;line-height:1.6;color:#8891a5;">
        Instituto Atlas · Ensino Médio<br>Conhecimento que abre novos caminhos.
      </td></tr>
    </table>
  </td></tr>
</table>
</body>
</html>';
    $mail->AltBody = 'Acesse este link para redefinir sua senha: ' . $linkRedefinicao
        . "\nO link é válido por uma hora. Se você não solicitou a recuperação, ignore este e-mail.";
    $mail->send();
}
