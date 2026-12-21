<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PHPMailer\PHPMailer\PHPMailer;
require_once APPPATH.'third_party/PHPMailer/src/Exception.php';
require_once APPPATH.'third_party/PHPMailer/src/PHPMailer.php';
require_once APPPATH.'third_party/PHPMailer/src/SMTP.php';
class Patient_reset_mailer
{
    private $config;
    public function __construct()
    {
        $ci=&get_instance(); $ci->load->model('emailconfig_model'); $this->config=$ci->emailconfig_model->getActiveEmail();
    }
    public function ready()
    {
        $c=$this->config; return $c && $c->email_type==='smtp' && $c->smtp_server && (int)$c->smtp_port>0 && (int)$c->smtp_port<=65535 && filter_var($c->smtp_username,FILTER_VALIDATE_EMAIL) && $c->smtp_password && in_array(strtolower($c->ssl_tls),array('ssl','tls'),true);
    }
    public function send_reset($email,$url)
    {
        return $this->send($email,'Reset your Medimine patient portal password',"A password reset was requested for your Medimine patient portal account.\n\nOpen this link to choose a new password:\n".$url."\n\nThis link expires in 30 minutes and works once. If you did not request this, ignore this email; your password has not changed.\n\nMedimine Healthcare");
    }
    public function send($email,$subject,$body)
    {
        if (!$this->ready()) { return false; }
        $c=$this->config; $mail=new PHPMailer(true);
        try {
            $mail->isSMTP(); $mail->SMTPAuth=true; $mail->SMTPDebug=0; $mail->Host=$c->smtp_server; $mail->Port=(int)$c->smtp_port;
            $mail->Username=$c->smtp_username; $mail->Password=$c->smtp_password; $mail->SMTPSecure=strtolower($c->ssl_tls); $mail->SMTPAutoTLS=true;
            $mail->Timeout=15; $mail->Timelimit=20; $mail->CharSet='UTF-8'; $mail->setFrom($c->smtp_username,'Medimine Healthcare'); $mail->addAddress($email);
            $mail->isHTML(false); $mail->Subject=$subject; $mail->Body=$body; return $mail->send();
        } catch (Throwable $e) { log_message('error','Patient recovery email delivery failed.'); return false; }
    }
}
