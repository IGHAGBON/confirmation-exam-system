<?php

require_once "includes/auth.php";
require_once "config/database.php";

if($_SERVER["REQUEST_METHOD"] != "POST"){
    header("Location: dashboard.php");
    exit();
}

if(!isset($_POST['subject_id'])){
    header("Location: dashboard.php");
    exit();
}

$subject_id = (int)$_POST['subject_id'];
$candidate_id = $_SESSION['candidate'];

$answers = $_POST['answer'] ?? [];


/*
|--------------------------------------------------------------------------
| Check if Candidate Already Submitted
|--------------------------------------------------------------------------
*/

$check = mysqli_prepare(
    $conn,
    "SELECT id FROM results
     WHERE candidate_id = ?
     AND subject_id = ?"
);

mysqli_stmt_bind_param(
    $check,
    "si",
    $candidate_id,
    $subject_id
);

mysqli_stmt_execute($check);

$checkResult = mysqli_stmt_get_result($check);

if(mysqli_num_rows($checkResult) > 0){

    $_SESSION['result_error'] =
    "You have already completed this examination.";

    header("Location: result.php?subject_id=".$subject_id);
    exit();

}


/*
|--------------------------------------------------------------------------
| Get Correct Answers
|--------------------------------------------------------------------------
*/

$query = mysqli_prepare(

    $conn,

    "SELECT id, correct_answer
     FROM questions
     WHERE subject_id=?"

);

mysqli_stmt_bind_param(
    $query,
    "i",
    $subject_id
);

mysqli_stmt_execute($query);

$questions =
mysqli_stmt_get_result($query);

$totalQuestions = 0;
$score = 0;

while($question = mysqli_fetch_assoc($questions)){

    $totalQuestions++;

    $questionId = $question['id'];

    $correct = strtoupper(
        trim($question['correct_answer'])
    );

    $candidateAnswer =
    isset($answers[$questionId]) ?
    strtoupper(trim($answers[$questionId])) :
    "";

    if($candidateAnswer === $correct){

        $score++;

    }

}


/*
|--------------------------------------------------------------------------
| Calculate Percentage
|--------------------------------------------------------------------------
*/

$percentage = 0;

if($totalQuestions > 0){

    $percentage =
    ($score / $totalQuestions) * 100;

}

$status =
($percentage >= 50)
?
"PASS"
:
"FAIL";


/*
|--------------------------------------------------------------------------
| Save Result
|--------------------------------------------------------------------------
*/

$insert = mysqli_prepare(

    $conn,

    "INSERT INTO results(

        candidate_id,
        subject_id,
        total_questions,
        score,
        percentage,
        status

    )

    VALUES(?,?,?,?,?,?)"

);

mysqli_stmt_bind_param(

    $insert,

    "siiids",

    $candidate_id,

    $subject_id,

    $totalQuestions,

    $score,

    $percentage,

    $status

);

if(mysqli_stmt_execute($insert)){

    $_SESSION['result_id'] =
    mysqli_insert_id($conn);

    header("Location: result.php");

    exit();

}

die("Unable to save examination result.");

?>