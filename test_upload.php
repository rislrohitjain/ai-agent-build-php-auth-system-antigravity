<?php
$login_url = 'http://localhost:8080/login.php';
$profile_url = 'http://localhost:8080/profile.php';
$image_path = 'C:\Users\rislr\.gemini\antigravity\brain\275af11e-ffc5-4198-a2a8-a7407561bbeb\test_avatar_1774602706854.png';
$cookie_file = __DIR__ . '/cookie.txt';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $login_url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['username' => 'admin', 'password' => 'password']));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie_file);
$login_response = curl_exec($ch);

// Now upload the image
$cfile = new CURLFile($image_path, 'image/png', 'test_avatar.png');
$data = ['profile_pic' => $cfile];
curl_setopt($ch, CURLOPT_URL, $profile_url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
$profile_response = curl_exec($ch);
curl_close($ch);

if (strpos($profile_response, 'Profile picture updated successfully!') !== false) {
    echo "Upload Test Passed!\n";
} else {
    echo "Upload Test Failed!\n";
    // echo strip_tags($profile_response); // uncomment for debug
}
