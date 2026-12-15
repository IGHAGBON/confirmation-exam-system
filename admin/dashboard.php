<?php

require_once "auth.php";
require_once "../config/database.php";


// Count Candidates

$candidateCount = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM candidates"
);

$candidates =
mysqli_fetch_assoc($candidateCount)['total'];



// Count Subjects

$subjectCount = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM subjects"
);

$subjects =
mysqli_fetch_assoc($subjectCount)['total'];



// Count Questions

$questionCount = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM questions"
);

$questions =
mysqli_fetch_assoc($questionCount)['total'];



// Count Results

$resultCount = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM results"
);

$results =
mysqli_fetch_assoc($resultCount)['total'];



// Recent Results

$recentResults = mysqli_query(

$conn,

"SELECT 

r.score,
r.percentage,
r.status,
r.exam_date,

c.fullname,
s.subject_name

FROM results r

INNER JOIN candidates c

ON r.candidate_id=c.candidate_id

INNER JOIN subjects s

ON r.subject_id=s.id

ORDER BY r.exam_date DESC

LIMIT 10"

);


?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">


<title>

Admin Dashboard

</title>


<link rel="stylesheet"
href="../css/admin.css">


<link rel="stylesheet"
href="../css/dashboard.css">


<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap"
rel="stylesheet">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


</head>


<body>


<div class="admin-layout">



<!-- Sidebar -->


<aside class="sidebar">


<div class="admin-logo">

<i class="fa-solid fa-user-shield"></i>

<h2>

Admin Panel

</h2>

</div>



<ul>


<li class="active">

<a href="dashboard.php">

<i class="fa-solid fa-gauge"></i>

Dashboard

</a>

</li>



<li>

<a href="candidates.php">

<i class="fa-solid fa-users"></i>

Candidates

</a>

</li>



<li>

<a href="subjects.php">

<i class="fa-solid fa-book"></i>

Subjects

</a>

</li>



<li>

<a href="questions.php">

<i class="fa-solid fa-circle-question"></i>

Questions

</a>

</li>



<li>

<a href="results.php">

<i class="fa-solid fa-chart-column"></i>

Results

</a>

</li>



<li>

<a href="logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</li>


</ul>


</aside>





<!-- Main Content -->


<section class="main-content">


<header class="topbar">


<h2>

Welcome,

<?php

echo htmlspecialchars($_SESSION['admin_name']);

?>

</h2>


<span>

<i class="fa-solid fa-calendar"></i>

<?php echo date("d M Y"); ?>

</span>


</header>





<div class="cards">



<div class="card blue">


<i class="fa-solid fa-users"></i>


<div>

<h3>

<?php echo $candidates; ?>

</h3>


<p>

Candidates

</p>

</div>


</div>





<div class="card green">


<i class="fa-solid fa-book"></i>


<div>

<h3>

<?php echo $subjects; ?>

</h3>


<p>

Subjects

</p>

</div>


</div>





<div class="card orange">


<i class="fa-solid fa-question"></i>


<div>

<h3>

<?php echo $questions; ?>

</h3>


<p>

Questions

</p>

</div>


</div>





<div class="card red">


<i class="fa-solid fa-file-lines"></i>


<div>

<h3>

<?php echo $results; ?>

</h3>


<p>

Results

</p>

</div>


</div>


</div>







<!-- Recent Results -->


<div class="table-box">


<h2>

Recent Examination Results

</h2>


<table>


<tr>

<th>

Candidate

</th>

<th>

Subject

</th>

<th>

Score

</th>

<th>

Percentage

</th>

<th>

Status

</th>

<th>

Date

</th>

</tr>



<?php while($row=mysqli_fetch_assoc($recentResults)){ ?>


<tr>


<td>

<?php echo htmlspecialchars($row['fullname']); ?>

</td>


<td>

<?php echo htmlspecialchars($row['subject_name']); ?>

</td>


<td>

<?php echo $row['score']; ?>

</td>


<td>

<?php echo $row['percentage']; ?>%

</td>


<td>


<?php if($row['status']=="PASS"){ ?>

<span class="pass">

PASS

</span>


<?php }else{ ?>


<span class="fail">

FAIL

</span>


<?php } ?>


</td>


<td>

<?php

echo date(
"d M Y",
strtotime($row['exam_date'])
);

?>

</td>


</tr>


<?php } ?>


</table>


</div>




</section>


</div>


</body>

</html>