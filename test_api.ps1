$response = Invoke-RestMethod -Uri 'http://localhost:8080/api/login.php' -Method Post -Body '{"username":"admin","password":"admin123"}' -ContentType 'application/json'
Write-Output "Login Response:"
$response | ConvertTo-Json

$token = $response.token
if ($token) {
    Write-Output "`nTesting Profile API with Token:"
    $headers = @{ Authorization = "Bearer $token" }
    $profile = Invoke-RestMethod -Uri 'http://localhost:8080/api/profile.php' -Headers $headers
    $profile | ConvertTo-Json
    
    Write-Output "`nTesting Logout API:"
    $logout = Invoke-RestMethod -Uri 'http://localhost:8080/api/logout.php' -Method Post
    $logout | ConvertTo-Json
} else {
    Write-Output "No token received!"
}
