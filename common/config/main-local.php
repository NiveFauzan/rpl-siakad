<?php

// DB_SSL_CA may be a path to a CA file or the PEM contents themselves.
$dbSslCa = getenv('DB_SSL_CA') ?: null;
if ($dbSslCa !== null && str_contains($dbSslCa, 'BEGIN CERTIFICATE')) {
    $caFile = sys_get_temp_dir() . '/db-ca-' . md5($dbSslCa) . '.pem';
    if (!is_file($caFile)) {
        file_put_contents($caFile, $dbSslCa);
    }
    $dbSslCa = $caFile;
}

return [
    'container' => [
        'singletons' => [
            \yii\mail\MailerInterface::class => [
                'class' => \yii\symfonymailer\Mailer::class,
                'viewPath' => '@common/mail',
                // send all mails to a file by default.
                'useFileTransport' => true,
                // You have to set
                //
                // 'useFileTransport' => false,
                //
                // and configure a transport for the mailer to send real emails.
                //
                // SMTP server example:
                //    'transport' => [
                //        'scheme' => 'smtps',
                //        'host' => '',
                //        'username' => '',
                //        'password' => '',
                //        'port' => 465,
                //        'dsn' => 'native://default',
                //    ],
                //
                // DSN example:
                //    'transport' => [
                //        'dsn' => 'smtp://user:pass@smtp.example.com:25',
                //    ],
                //
                // See: https://symfony.com/doc/current/mailer.html#using-built-in-transports
                // Or if you use a 3rd party service, see:
                // https://symfony.com/doc/current/mailer.html#using-a-3rd-party-transport
            ],
        ],
    ],
    'components' => [
        'db' => array_filter([
            'class' => \yii\db\Connection::class,
            'dsn' => getenv('DB_DSN') ?: 'mysql:host=localhost;dbname=rpl-siakad',
            'username' => getenv('DB_USER') !== false ? getenv('DB_USER') : 'root',
            'password' => getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '',
            'charset' => 'utf8',
            'attributes' => $dbSslCa ? [PDO::MYSQL_ATTR_SSL_CA => $dbSslCa] : null,
        ], static fn ($v) => $v !== null),
        'mailer' => \yii\mail\MailerInterface::class,
    ],
];
