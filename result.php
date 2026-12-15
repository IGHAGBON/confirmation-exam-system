<?php

require_once "includes/auth.php";
require_once "config/database.php";

$candidate_id = $_SESSION['candidate'];

/*
|--------------------------------------------------------------------------
| Retrieve Latest Result
|--------------------------------------------------------------------------
*/

if(isset($_SESSION['result_id'])){

    $sql = "

    SELECT
        r.*,
        s.subject_name,
        c.fullname,
        c.email,
        c.parish

    FROM results r

    INNER JOIN subjects s
        ON r.subject_id = s.id

    INNER JOIN candidates c
        ON r.candidate_id = c.candidate_id

    WHERE r.id=?
    LIMIT 1

    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $_SESSION['result_id']
    );

}
elseif(isset($_GET['subject_id'])){

    $subject_id = (int)$_GET['subject_id'];

    $sql = "

    SELECT
        r.*,
        s.subject_name,
        c.fullname,
        c.email,
        c.parish

    FROM results r

    INNER JOIN subjects s
        ON r.subject_id=s.id

    INNER JOIN candidates c
        ON r.candidate_id=c.candidate_id

    WHERE
        r.candidate_id=?
    AND
        r.subject_id=?

    LIMIT 1

    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $candidate_id,
        $subject_id
    );

}
else{

    header("Location: dashboard.php");
    exit();

}

mysqli_stmt_execute($stmt);

$result =
mysqli_stmt_get_result($stmt);

$data =
mysqli_fetch_assoc($result);

if(!$data){

    die("Result not found.");

}

unset($_SESSION['result_id']);

?>
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">

<title>

Examination Result

</title>

<link
rel="stylesheet"
href="css/result.css">

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<header class="result-header">

<div class="logo">

<i class="fa-solid fa-graduation-cap"></i>

<h2>

Confirmation Examination System

</h2>

</div>

</header>

<div class="result-container">

<div class="result-card">

<div class="success-icon">

<?php

if($data['status']=="PASS"){

?>

<i
class="fa-solid fa-circle-check"
style="color:#28a745;"></i>

<?php

}else{

?>

<i
class="fa-solid fa-circle-xmark"
style="color:#dc3545;"></i>

<?php

}

?>

</div>

<h1>

Examination Result

</h1>

<div class="candidate-result">

<div class="result-item">

<span>Candidate Name</span>

<strong>

<?php

echo htmlspecialchars($data['fullname']);

?>

</strong>

</div>

<div class="result-item">

<span>Candidate ID</span>

<strong>

<?php

echo htmlspecialchars($candidate_id);

?>

</strong>

</div>

<div class="result-item">

<span>Email</span>

<strong>

<?php

echo htmlspecialchars($data['email']);

?>

</strong>

</div>

<div class="result-item">

<span>Parish</span>

<strong>

<?php

echo htmlspecialchars($data['parish']);

?>

</strong>

</div>

<div class="result-item">

<span>Subject</span>

<strong>

<?php

echo htmlspecialchars($data['subject_name']);

?>

</strong>

</div>

<div class="result-item">

<span>Score</span>

<strong>

<?php

echo $data['score'];

?>

</strong>

</div>

<div class="result-item">

<span>Percentage</span>

<strong>

<?php

echo number_format(
    $data['percentage'],
    2
);

?>

%

</strong>

</div>

<div class="result-item">

<span>Status</span>

<strong>

<?php

echo $data['status'];

?>

</strong>

</div>

<div class="result-item">

<span>Exam Date</span>

<strong>

<?php

echo date(
"d M Y H:i",
strtotime($data['exam_date'])
);

?>

</strong>

</div>

</div>

<?php

$statusClass =
($data['status']=="PASS")
?
"pass"
:
"fail";

?>

<div
class="status-box <?php echo $statusClass; ?>">

<?php

echo $data['status'];

?>

</div>

<div class="buttons">

<button
onclick="window.print();">

<i class="fa-solid fa-print"></i>

Print Result

</button>

<a
href="dashboard.php"
class="btn">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

<a
href="logout.php"
class="btn logout">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</div>

</div>

</div>

<footer>

© <?php echo date("Y"); ?>

Confirmation Examination System

</footer>

</body>

</html>