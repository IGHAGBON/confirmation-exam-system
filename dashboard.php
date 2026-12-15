<?php

require_once "includes/auth.php";
require_once "config/database.php";

// Get logged-in candidate

$candidate_id = $_SESSION['candidate'];

$sql = "SELECT * FROM candidates WHERE candidate_id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $candidate_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$candidate = mysqli_fetch_assoc($result);

if(!$candidate){
    session_destroy();
    header("Location: index.php");
    exit();
}

// Get available subjects

$subjects = mysqli_query($conn,"SELECT * FROM subjects ORDER BY subject_name ASC");

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Candidate Dashboard</title>

<link rel="stylesheet" href="css/dashboard.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<header class="header">

<div class="logo">

<i class="fa-solid fa-church"> <img src="images/wetlogo" alt=""></i>

<h2>Confirmation Examination System</h2>

</div>

<div>

Welcome,

<strong><?php echo htmlspecialchars($candidate['fullname']); ?></strong>

<a href="logout.php" class="logout-btn">
<i class="fa-solid fa-right-from-bracket"></i>
Logout
</a>

</div>

</header>

<main class="dashboard">

<!-- Candidate Profile -->

<section class="profile-card">

<div class="profile-image">

<?php

if(!empty($candidate['photo'])){

?>

<img
src="uploads/profile_images/<?php echo htmlspecialchars($candidate['photo']); ?>"
alt="Candidate Photo">

<?php

}else{

?>

<i class="fa-solid fa-user"></i>

<?php

}

?>

</div>

<h2><?php echo htmlspecialchars($candidate['fullname']); ?></h2>

<p>

<strong>Candidate ID:</strong>

<?php echo htmlspecialchars($candidate['candidate_id']); ?>

</p>

<p>

<strong>Email:</strong>

<?php echo htmlspecialchars($candidate['email']); ?>

</p>

<p>

<strong>Parish:</strong>

<?php echo htmlspecialchars($candidate['parish']); ?>

</p>

</section>

<!-- Examination Section -->

<section class="exam-card">

<h2>

<i class="fa-solid fa-book-open"></i>

Available Examinations

</h2>

<?php

if(mysqli_num_rows($subjects) > 0){

while($subject = mysqli_fetch_assoc($subjects)){

?>

<div class="subject-card">

<h3>

<?php echo htmlspecialchars($subject['subject_name']); ?>

</h3>

<p>

Duration:

<strong>

<?php echo (int)$subject['duration']; ?>

Minutes

</strong>

</p>

<form action="exam.php" method="GET">

<input
type="hidden"
name="subject_id"
value="<?php echo (int)$subject['id']; ?>">

<button type="submit">

<i class="fa-solid fa-play"></i>

Start Examination

</button>

</form>

</div>

<?php

}

}else{

?>

<div class="subject-card">

<h3>No Examination Available</h3>

<p>The administrator has not published any examinations yet.</p>

</div>

<?php

}

?>

</section>

</main>

<footer>

© <?php echo date("Y"); ?> Confirmation Examination System

</footer>

</body>

</html>