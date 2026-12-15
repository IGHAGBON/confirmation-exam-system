<?php

require_once "auth.php";
require_once "../config/database.php";

$message = "";


// ================================
// ADD QUESTION
// ================================

if(isset($_POST['add_question'])){


    $subject_id = (int)$_POST['subject_id'];


    $question = mysqli_real_escape_string(
        $conn,
        $_POST['question']
    );


    $option_a = mysqli_real_escape_string(
        $conn,
        $_POST['option_a']
    );


    $option_b = mysqli_real_escape_string(
        $conn,
        $_POST['option_b']
    );


    $option_c = mysqli_real_escape_string(
        $conn,
        $_POST['option_c']
    );


    $option_d = mysqli_real_escape_string(
        $conn,
        $_POST['option_d']
    );


    $correct_answer =
    strtoupper($_POST['correct_answer']);



    $insert = mysqli_prepare(

        $conn,

        "INSERT INTO questions

        (
        subject_id,
        question,
        option_a,
        option_b,
        option_c,
        option_d,
        correct_answer
        )

        VALUES(?,?,?,?,?,?,?)"

    );



    mysqli_stmt_bind_param(

        $insert,

        "issssss",

        $subject_id,

        $question,

        $option_a,

        $option_b,

        $option_c,

        $option_d,

        $correct_answer

    );



    if(mysqli_stmt_execute($insert)){


        $message =
        "Question added successfully.";


    }else{


        $message =
        "Unable to add question.";

    }


}






// ================================
// DELETE QUESTION
// ================================

if(isset($_GET['delete'])){


    $id =
    (int)$_GET['delete'];


    mysqli_query(

        $conn,

        "DELETE FROM questions
         WHERE id=$id"

    );


    header(
        "Location:questions.php"
    );

    exit();

}






// GET SUBJECTS

$subjects = mysqli_query(

$conn,

"SELECT * FROM subjects
ORDER BY subject_name"

);






// GET QUESTIONS


$questions = mysqli_query(

$conn,

"SELECT 

q.*,

s.subject_name

FROM questions q

INNER JOIN subjects s

ON q.subject_id=s.id

ORDER BY q.id DESC"

);



?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">


<title>
Question Management
</title>


<link rel="stylesheet"
href="../css/admin.css">

<link rel="stylesheet"
href="../css/questions.css">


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


<li>

<a href="dashboard.php">

<i class="fa-solid fa-dashboard"></i>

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



<li class="active">

<a href="questions.php">

<i class="fa-solid fa-question"></i>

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

<i class="fa-solid fa-power-off"></i>

Logout

</a>

</li>


</ul>


</aside>






<section class="main-content">



<div class="topbar">

<h2>
Question Bank Management
</h2>

</div>





<?php if($message!=""){ ?>

<div class="alert">

<?php echo $message; ?>

</div>

<?php } ?>







<!-- Add Question -->


<div class="table-box">


<h2>
Add New Question
</h2>




<form method="POST">



<select name="subject_id" required>

<option value="">

Select Subject

</option>


<?php while($sub=mysqli_fetch_assoc($subjects)){ ?>


<option value="<?php echo $sub['id']; ?>">

<?php echo htmlspecialchars(
$sub['subject_name']
); ?>

</option>


<?php } ?>


</select>





<textarea

name="question"

placeholder="Enter question"

required></textarea>





<input

type="text"

name="option_a"

placeholder="Option A"

required>



<input

type="text"

name="option_b"

placeholder="Option B"

required>




<input

type="text"

name="option_c"

placeholder="Option C"

required>




<input

type="text"

name="option_d"

placeholder="Option D"

required>





<select name="correct_answer" required>


<option value="">

Correct Answer

</option>


<option value="A">
Option A
</option>


<option value="B">
Option B
</option>


<option value="C">
Option C
</option>


<option value="D">
Option D
</option>



</select>






<button

type="submit"

name="add_question">


<i class="fa-solid fa-plus"></i>

Add Question


</button>




</form>


</div>








<!-- Question List -->


<div class="table-box">


<h2>
Question List
</h2>




<table>


<tr>


<th>
Subject
</th>


<th>
Question
</th>


<th>
Answer
</th>


<th>
Action
</th>


</tr>



<?php while($row=mysqli_fetch_assoc($questions)){ ?>


<tr>


<td>

<?php echo htmlspecialchars(
$row['subject_name']
); ?>

</td>



<td>

<?php echo htmlspecialchars(
$row['question']
); ?>

</td>



<td>

<?php echo $row['correct_answer']; ?>

</td>




<td>


<a

href="questions.php?delete=<?php echo $row['id']; ?>"

class="delete-btn"

onclick="return confirm('Delete question?')">


<i class="fa-solid fa-trash"></i>

Delete


</a>


</td>


</tr>


<?php } ?>



</table>


</div>





</section>


</div>


</body>

</html>