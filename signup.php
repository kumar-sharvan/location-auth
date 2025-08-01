<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $lat = $_POST['lat'];
    $lng = $_POST['lng'];

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, allowed_lat, allowed_lng) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdd", $name, $email, $pass, $lat, $lng);
    $stmt->execute();

    echo "User registered successfully!";
}
?>

<form method="POST">
  Name: <input name="name" required><br>
  Email: <input name="email" required><br>
  Password: <input type="password" name="password" required><br>
  <input type="hidden" name="lat" id="lat">
  <input type="hidden" name="lng" id="lng">
  <button type="submit">Signup</button>
</form>

<script>
navigator.geolocation.getCurrentPosition(
  (pos) => {
    document.getElementById('lat').value = pos.coords.latitude;
    document.getElementById('lng').value = pos.coords.longitude;
  },
  (err) => alert("Location permission required for signup")
);
</script>
