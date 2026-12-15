<?php

require_once "auth.php";
require_once "../config/database.php";

global $conn;

$message = "";
$editSubject = null;

if (isset($_GET['updated'])) {
    $message = "Subject updated successfully.";
}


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
    $subject_name = trim($_POST['subject_name']);
    $duration = (int)$_POST['duration'];

    if ($id < 1 || $subject_name === "" || $duration < 1) {
        $message = "Enter a subject name and a duration greater than zero.";
        $editSubject = [
            'id' => $id,
            'subject_name' => $subject_name,
            'duration' => $duration
        ];
    } else {
        $update = mysqli_prepare(
            $conn,
            "UPDATE subjects
             SET subject_name = ?, duration = ?
             WHERE id = ?"
        );

        if (!$update) {
            die("Unable to prepare the subject update.");
        }

        mysqli_stmt_bind_param(
            $update,
            "sii",
            $subject_name,
            $duration,
            $id
        );

        if (!mysqli_stmt_execute($update)) {
            die("Unable to update the subject.");
        }

        header("Location: subjects.php?updated=1");
        exit();
    }
}



// GET SUBJECT FOR EDITING

if (isset($_GET['edit']) && !isset($_POST['update_subject'])) {
    $editId = (int)$_GET['edit'];
    $editQuery = mysqli_prepare(
        $conn,
        "SELECT id, subject_name, duration
         FROM subjects
         WHERE id = ?
         LIMIT 1"
    );

    if (!$editQuery) {
        die("Unable to load the subject for editing.");
    }

    mysqli_stmt_bind_param($editQuery, "i", $editId);
    if (!mysqli_stmt_execute($editQuery)) {
        die("Unable to load the subject for editing.");
    }

    $editResult = mysqli_stmt_get_result($editQuery);
    $editSubject = mysqli_fetch_assoc($editResult);

    if (!$editSubject) {
        $message = "Subject not found.";
    }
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







<!-- Add or Edit Subject -->

<div class="table-box">


<h2>

<?php echo $editSubject ? "Edit Subject" : "Add New Subject"; ?>

</h2>



<form method="POST">

<?php if ($editSubject) { ?>
<input
type="hidden"
name="id"
value="<?php echo (int)$editSubject['id']; ?>">
<?php } ?>

<input
type="text"
name="subject_name"
placeholder="Subject Name"
value="<?php echo $editSubject ? htmlspecialchars($editSubject['subject_name'], ENT_QUOTES, 'UTF-8') : ''; ?>"
required>



<input
type="number"
name="duration"
placeholder="Duration (Minutes)"
min="1"
value="<?php echo $editSubject ? (int)$editSubject['duration'] : ''; ?>"
required>



<button
type="submit"
name="<?php echo $editSubject ? 'update_subject' : 'add_subject'; ?>">


<i class="fa-solid <?php echo $editSubject ? 'fa-save' : 'fa-plus'; ?>"></i>

<?php echo $editSubject ? "Save Changes" : "Add Subject"; ?>


</button>

<?php if ($editSubject) { ?>
<a href="subjects.php" class="cancel-edit">Cancel</a>
<?php } ?>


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


<div class="subject-actions">

<a
href="subjects.php?edit=<?php echo (int)$row['id']; ?>"
class="edit-btn">

<i class="fa-solid fa-pen-to-square"></i>

Edit

</a>


<a
href="subjects.php?delete=<?php echo (int)$row['id']; ?>"
class="delete-btn"

onclick="return confirm('Delete this subject?')">

<i class="fa-solid fa-trash"></i>

Delete

</a>

</div>


</td>



</tr>


<?php } ?>



</table>



</div>



</section>


</div>



</body>

</html>