<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Email extends BaseConfig
{
    public string $fromEmail  = 'gpol17e@gmail.com'; // Ganti dengan Gmail anda
    public string $fromName   = 'UniEquip UiTM System';
    public string $recipients = '';

    public string $userAgent      = 'CodeIgniter';
    public string $protocol       = 'smtp';
    public string $mailPath       = '/usr/sbin/sendmail';
    public string $SMTPHost       = 'smtp.gmail.com';
    public string $SMTPAuthMethod = 'login';
    public string $SMTPUser       = 'gpol17e@gmail.com'; // Ganti dengan Gmail anda
    public string $SMTPPass       = 'laby cesz qygq nyyh';       // Ganti dengan 16-digit App Password Gmail
    public int    $SMTPPort       = 587;
    public int    $SMTPTimeout    = 10;
    public bool   $SMTPKeepAlive  = false;
    public string $SMTPCrypto     = 'tls';

    public bool   $wordWrap  = true;
    public int    $wrapChars = 76;
    public string $mailType  = 'html';
    public string $charset   = 'UTF-8';
    public bool   $validate  = false;
    public int    $priority  = 3;
    public string $CRLF      = "\r\n";
    public string $newline   = "\r\n";

    public bool $BCCBatchMode = false;
    public int  $BCCBatchSize = 200;
    public bool $DSN          = false;
}