<?php

require_once "includes/auth.php";
require_once "config/database.php";

// Validate Subject

if(!isset($_GET['subject_id'])){

    header("Location: dashboard.php");
    exit();

}

$subject_id = (int)$_GET['subject_id'];

// Get Subject

$subjectQuery = mysqli_prepare(
    $conn,
    "SELECT * FROM subjects WHERE id=?"
);

mysqli_stmt_bind_param(
    $subjectQuery,
    "i",
    $subject_id
);

mysqli_stmt_execute($subjectQuery);

$subjectResult = mysqli_stmt_get_result($subjectQuery);

$subject = mysqli_fetch_assoc($subjectResult);

if(!$subject){

    header("Location: dashboard.php");
    exit();

}

// Get Questions

$questionQuery = mysqli_prepare(

    $conn,

    "SELECT * FROM questions
     WHERE subject_id=?
     ORDER BY RAND()"

);

mysqli_stmt_bind_param(
    $questionQuery,
    "i",
    $subject_id
);

mysqli_stmt_execute($questionQuery);

$questions =
mysqli_stmt_get_result($questionQuery);

?>
<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>

<?php echo htmlspecialchars($subject['subject_name']); ?>

</title>

<link rel="stylesheet"
href="css/exam.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<header class="exam-header">

<div class="logo">

<i class="fa-solid fa-book-open"></i>

<h2>

<?php echo htmlspecialchars($subject['subject_name']); ?>

</h2>

</div>

<div class="timer-box">

<i class="fa-solid fa-clock"></i>

<span id="timer">

60:00

</span>

</div>

</header>

<form
action="submit_exam.php"
method="POST"
id="examForm">

<input
type="hidden"
name="subject_id"
value="<?php echo $subject_id; ?>">

<div class="exam-container">

<?php

$number = 1;

while($row = mysqli_fetch_assoc($questions)){

?>

<div class="question-box">

<h3>

Question <?php echo $number; ?>

</h3>

<p>

<?php echo htmlspecialchars($row['question']); ?>

</p>

<label>

<input
type="radio"
name="answer[<?php echo $row['id']; ?>]"
value="A">

A.

<?php echo htmlspecialchars($row['option_a']); ?>

</label>

<label>

<input
type="radio"
name="answer[<?php echo $row['id']; ?>]"
value="B">

B.

<?php echo htmlspecialchars($row['option_b']); ?>

</label>

<label>

<input
type="radio"
name="answer[<?php echo $row['id']; ?>]"
value="C">

C.

<?php echo htmlspecialchars($row['option_c']); ?>

</label>

<label>

<input
type="radio"
name="answer[<?php echo $row['id']; ?>]"
value="D">

D.

<?php echo htmlspecialchars($row['option_d']); ?>

</label>

</div>

<?php

$number++;

}

?>

<div class="submit-area">

<button type="submit">

<i class="fa-solid fa-paper-plane"></i>

Submit Examination

</button>

</div>

</div>

</form>

<script>

let seconds =
<?php echo (int)$subject['duration'] * 60; ?>;

const timer =
document.getElementById("timer");

const countdown =
setInterval(function(){

let m =
Math.floor(seconds/60);

let s =
seconds%60;

timer.innerHTML =
m + ":" +
String(s).padStart(2,'0');

if(seconds <= 300){

timer.style.color="red";

}

if(seconds <= 0){

clearInterval(countdown);

alert("Time is over.");

document
.getElementById("examForm")
.submit();

}

seconds--;

},1000);

</script>

</body>

</html>