<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

class Mailer extends PHPMailer
{

    public function __construct()
    {
        parent::__construct(true);
        $this->CharSet = 'UTF-8';
    }

    function mailServerSetup()
    {

        //Server settings
        $this->SMTPDebug = SMTP::DEBUG_SERVER; //Enable verbose debug output
        $this->isSMTP(); //Send using SMTP
        $this->Host = 'smtp-relay.gmail.com'; //Set the SMTP server to send through
        $this->SMTPAuth = true; //Enable SMTP authentication
        $this->Username = 'test.smx@cirvianum.cat'; //SMTP username
        $this->Password = 'drwu kvjf fqqi upmm'; //SMTP password
        $this->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; //Enable implicit TLS encryption
        $this->Port = 587; //465; //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    }

    // function addRec($to, $cc = array(), $bcc = array())
    function addRec()
    {
        $this->setFrom('test.smx@cirvianum.cat', 'Toni');
        // foreach ($to as $address) {
        $this->addAddress('test.smx@cirvianum.cat', 'toni');
        // }
        // foreach ($cc as $address) {
        //     $this->addCC($address);
        // }
        // foreach ($bcc as $address) {
        //     $this->addBCC($address);
        // }
    }

    function addAttachments($att)
    {
        foreach ($att as $attachment) {
            $this->addAttachment($attachment);
        }
    }

    function addVerifyContent($user = null)
    {
        $this->isHTML(true);
        $this->Subject = 'Verify your email please...';
        $content = "<p>Hi Toni </p>";
        $content .= "<p>Click follow button in order to verify your email</p>";
        $content .= "<a style='padding: 4px; background-color: red; color:white; text-decoration-color: unset;' href='http://localhost/verifica.php?user=toni&token=token'>Verify!</a>";
        $this->Body = $content;
    }
}

$mailer = new Mailer();
$mailer->mailServerSetup();
$mailer->addRec();
$mailer->addVerifyContent();
$mailer->send();
