<?php
$data = ['username' => 'admin', 'password' => 'password'];
$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
        'ignore_errors' => true
    ]
];
$context  = stream_context_create($options);
$result = file_get_contents('http://localhost:8080/api/login.php', false, $context);
echo "Login Result:\n$result\n";

$json = json_decode($result, true);
if (isset($json['token'])) {
    $token = $json['token'];
    $opts = [
        'http' => [
            'header'  => "Authorization: Bearer $token\r\n",
            'method'  => 'GET',
            'ignore_errors' => true
        ]
    ];
    $ctx = stream_context_create($opts);
    $prof = file_get_contents('http://localhost:8080/api/profile.php', false, $ctx);
    echo "\nProfile Result:\n$prof\n";
    
    $optsOut = [
        'http' => [
            'header'  => "Authorization: Bearer $token\r\n",
            'method'  => 'POST',
            'ignore_errors' => true
        ]
    ];
    $ctxOut = stream_context_create($optsOut);
    $out = file_get_contents('http://localhost:8080/api/logout.php', false, $ctxOut);
    echo "\nLogout Result:\n$out\n";
}
