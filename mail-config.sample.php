<?php
/**
 * SMTP settings for the website's contact and registration emails.
 *
 * HOW TO USE
 * 1. Copy this file and name the copy mail-config.php
 * 2. Best place for it: ONE FOLDER ABOVE public_html (so it can never be opened in a browser).
 *    On Hostinger that is: domains/macvelsoftware.com/mail-config.php
 *    It also works inside public_html (it is blocked there by .htaccess), but outside is safer.
 * 3. Fill in the password. Never commit mail-config.php to git (.gitignore already skips it).
 *
 * WHICH SMTP SERVER?  The admin@macvelsoftware.com mailbox is at GoDaddy.
 *   GoDaddy "Professional Email"   : host smtpout.secureserver.net, port 465, secure 'ssl'
 *   GoDaddy "Microsoft 365" email  : host smtp.office365.com,       port 587, secure 'tls'
 *     (for Microsoft 365, "Authenticated SMTP" must be turned on for this mailbox)
 */
return [
    'host'       => 'smtpout.secureserver.net',
    'port'       => 465,
    'secure'     => 'ssl',                      // 'ssl' for port 465, 'tls' for port 587
    'username'   => 'admin@macvelsoftware.com',
    'password'   => 'PUT-THE-EMAIL-PASSWORD-HERE',

    'from_email' => 'admin@macvelsoftware.com', // must be the same mailbox as username
    'from_name'  => 'Macvel Website',

    // Who receives the website emails. Add more addresses if needed.
    'to'         => ['admin@macvelsoftware.com'],
];
