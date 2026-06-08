<?php
/**
 * Password Hash Generator
 * Run this file to generate a password hash for the admin user
 * Usage: php generate_password.php
 */

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . $password . "\n";
echo "Hash: " . $hash . "\n\n";
echo "SQL Update Query:\n";
echo "UPDATE users SET password = '" . $hash. "' WHERE username = 'admin';\n";
//change the above password to hash. 



// <script async="" src="https://www.googletagmanager.com/gtm.js?id=GTM-NWL62TFS"></script><script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
//     // new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
//     // j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
//     // 'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
//     // })(window,document,'script','dataLayer','GTM-NWL62TFS');</script>