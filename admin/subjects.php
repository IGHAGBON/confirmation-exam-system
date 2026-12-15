<?php

require_once "auth.php";
require_once "../config/database.php";

$message = "";


// ================================
// ADD SUBJECT
// ================================

if(isset($_POST['add_subject'])){


    $subject_name = mysqli_real_escape_string(
        $conn,
        $_POST['subject_name']
    );


    $duration = (int)$_POST['duration'];



    $insert = mysqli_prepare(

        $conn,

        "INSERT INTO subjects
        (subject_name,duration)
        VALUES(?,?)"

    );



    mysqli_stmt_bind_param(

        $insert,

        "si",

        $subject_name,

        $duration

    );



    if(mysqli_stmt_execute($insert)){


        $message =
        "Subject added successfully.";


    }else{


        $message =
        "Unable to add subject.";

    }


}






// ================================
// DELETE SUBJECT
// ================================

if(isset($_GET['delete'])){


    $id = (int)$_GET['delete'];


    mysqli_query(

        $conn,

        "DELETE FROM subjects WHERE id=$id"

    );


    header(
        "Location:subjects.php"
    );

    exit();

}





// ================================
// UPDATE SUBJECT
// ================================


if(isset($_POST['update_subject'])){


    $id = (int)$_POST['id'];


    $subject_name =
    mysqli_real_escape_string(
        $conn,
        $_POST['subject_name']
    );


    $duration =
    (int)$_POST['duration'];



    $update = mysqli_prepare(

        $conn,

        "UPDATE subjects

        SET subject_name=?,
            duration=?

        WHERE id=?"

    );



    mysqli_stmt_bind_param(

        $update,

        "sii",

        $subject_name,

        $duration,

        $id

    );



    mysqli_stmt_execute($update);


    header(
        "Location:subjects.php"
    );

    exit();


}







// GET SUBJECTS

$subjects = mysqli_query(

    $conn,

    "SELECT * FROM subjects
     ORDER BY id DESC"

);


?>



<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">


<title>
Manage Subjects
</title>


<link rel="stylesheet"
href="../css/admin.css">

<link rel="stylesheet"
href="../css/subjects.css">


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




<li class="active">

<a href="subjects.php">

<i class="fa-solid fa-book"></i>

Subjects

</a>

</li>




<li>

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

Manage Examination Subjects

</h2>

</div>





<?php if($message!=""){ ?>


<div class="alert">

<?php echo $message; ?>

</div>


<?php } ?>







<!-- Add Subject -->

<div class="table-box">


<h2>

Add New Subject

</h2>



<form method="POST">


<input
type="text"
name="subject_name"
placeholder="Subject Name"
required>



<input
type="number"
name="duration"
placeholder="Duration (Minutes)"
required>



<button
type="submit"
name="add_subject">


<i class="fa-solid fa-plus"></i>

Add Subject


</button>



</form>



</div>







<!-- Subject List -->


<div class="table-box">


<h2>

Available Subjects

</h2>



<table>


<tr>

<th>
ID
</th>


<th>
Subject Name
</th>


<th>
Duration
</th>


<th>
Action
</th>


</tr>



<?php while($row=mysqli_fetch_assoc($subjects)){ ?>


<tr>


<td>

<?php echo $row['id']; ?>

</td>



<td>

<?php echo htmlspecialchars(
$row['subject_name']
); ?>

</td>



<td>

<?php echo $row['duration']; ?>

Minutes

</td>




<td>


<a
href="subjects.php?delete=<?php echo $row['id']; ?>"
class="delete-btn"

onclick="return confirm('Delete this subject?')">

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