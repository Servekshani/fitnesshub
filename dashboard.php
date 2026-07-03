<?php
session_start();

if(!isset($_SESSION['user']))
{
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FitnessHub Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-body">

<nav class="navbar">

<h2>🏋️ FitnessHub</h2>

<ul>
<li><a href="index.html">Home</a></li>
<li><a href="diet.html">Diet</a></li>
<li><a href="workout.html">Workout</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>

</nav>

<div class="dashboard">

<h1>Welcome, <?php echo htmlspecialchars($user['name']); ?> 👋</h1>

<div class="dashboard-grid">

<div class="card">
<h2>👤 Profile</h2>

<p><b>Name:</b> <?php echo htmlspecialchars($user['name']); ?></p>

<p><b>Age:</b> <?php echo htmlspecialchars($user['age']); ?></p>

<p><b>Gender:</b> <?php echo htmlspecialchars($user['gender']); ?></p>

<p><b>Phone:</b> <?php echo htmlspecialchars($user['phone']); ?></p>

<p><b>Email:</b> <?php echo htmlspecialchars($user['email']); ?></p>

<p><b>Address:</b> <?php echo htmlspecialchars($user['address']); ?></p>

</div>

<div class="card">
<h2>🥗 Diet Plan</h2>

<ul>
<li>Breakfast - Oats + Eggs</li>
<li>Lunch - Soya + Rice + Vegetables</li>
<li>Snack - Fruits</li>
<li>Dinner - Chickpeas + Paneer</li>
</ul>

</div>

<div class="card">
<h2>💪 Workout</h2>

<ul>
<li>Monday - Chest</li>
<li>Tuesday - Back</li>
<li>Wednesday - Legs</li>
<li>Thursday - Shoulders</li>
<li>Friday - Arms</li>
<li>Saturday - Cardio</li>
</ul>

</div>

<div class="card">
<h2>📊 Fitness Tips</h2>

<p>✔ Drink 3–4 litres of water daily.</p>
<p>✔ Sleep for 7–8 hours.</p>
<p>✔ Eat high-protein meals.</p>
<p>✔ Stay consistent with workouts.</p>

</div>

</div>

</div>

</body>
</html>