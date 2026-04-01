{{--
$mysqli = new mysqli("localhost", "root", "", "ecovigilant");
$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
?>--}}
