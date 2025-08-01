<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = $_POST['email'];
  $pass = $_POST['password'];
  $lat = $_POST['lat'];
  $lng = $_POST['lng'];

  $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($row = $result->fetch_assoc()) {
    if (password_verify($pass, $row['password'])) {
      // Distance check
      $allowedLat = $row['allowed_lat'];
      $allowedLng = $row['allowed_lng'];

      $distance = distance($lat, $lng, $allowedLat, $allowedLng);

      if ($distance <= 10) {
        $_SESSION['user'] = $row['name'];
        echo "Login successful!";
      } else {
        echo "❌ You are not in the allowed location (Distance: $distance meters)";
      }
    } else {
      echo "❌ Wrong password";
    }
  } else {
    echo "❌ User not found";
  }
}

function distance($lat1, $lon1, $lat2, $lon2) {
  $earthRadius = 6371000; // meters
  $dLat = deg2rad($lat2 - $lat1);
  $dLon = deg2rad($lon2 - $lon1);
  $a = sin($dLat/2) * sin($dLat/2) +
       cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
       sin($dLon/2) * sin($dLon/2);
  $c = 2 * atan2(sqrt($a), sqrt(1-$a));
  return $earthRadius * $c;
}
?>

<form method="POST">
  Email: <input name="email" required><br>
  Password: <input type="password" name="password" required><br>
  <input type="hidden" name="lat" id="lat">
  <input type="hidden" name="lng" id="lng">
  <button type="submit">Login</button>
</form>

<script>
navigator.geolocation.getCurrentPosition(
  (pos) => {
    document.getElementById('lat').value = pos.coords.latitude;
    document.getElementById('lng').value = pos.coords.longitude;
  },
  (err) => alert("Location permission is required for login!")
);
</script>
