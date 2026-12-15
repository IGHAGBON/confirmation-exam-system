<?php

require_once "auth.php";
require_once "../config/database.php";

$message = "";


// ================================
// ADD CANDIDATE
// ================================

if(isset($_POST['add_candidate'])){


    $candidate_id =
    mysqli_real_escape_string(
        $conn,
        $_POST['candidate_id']
    );


    $fullname =
    mysqli_real_escape_string(
        $conn,
        $_POST['fullname']
    );


    $email =
    mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );


    $parish =
    mysqli_real_escape_string(
        $conn,
        $_POST['parish']
    );


    $password =
    password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );


    $photo = "";



    // Upload Photo

    if(isset($_FILES['photo']) &&
       $_FILES['photo']['name'] != ""){


        $photo =
        time()."_".
        $_FILES['photo']['name'];


        move_uploaded_file(

            $_FILES['photo']['tmp_name'],

            "../uploads/profile_images/".$photo

        );

    }


    $insert = mysqli_prepare(

        $conn,

        "INSERT INTO candidates

        (
        candidate_id,
        fullname,
        email,
        password,
        parish,
        photo
        )

        VALUES(?,?,?,?,?,?)

        "

    );



    mysqli_stmt_bind_param(

        $insert,

        "ssssss",

        $candidate_id,

        $fullname,

        $email,

        $password,

        $parish,

        $photo

    );




    if(mysqli_stmt_execute($insert)){


        $message =
        "Candidate added successfully.";


    }else{


        $message =
        "Error adding candidate.";

    }



}







// ================================
// DELETE CANDIDATE
// ================================


if(isset($_GET['delete'])){


    $id =
    (int)$_GET['delete'];



    mysqli_query(

        $conn,

        "DELETE FROM candidates WHERE id=$id"

    );



    header(
        "Location:candidates.php"
    );

    exit();


}





// GET ALL CANDIDATES


$candidates =
mysqli_query(

$conn,

"SELECT * FROM candidates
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

Manage Candidates

</title>


<link rel="stylesheet"
href="../css/admin.css">

<link rel="stylesheet"
href="../css/candidates.css">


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


<li class="active">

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

<i class="fa-solid fa-question"></i>

Questions

</a>

</li>


<li>

<a href="results.php">

<i class="fa-solid fa-chart-line"></i>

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

Manage Candidates

</h2>


</div>





<?php if($message!=""){ ?>

<div class="alert">

<?php echo $message; ?>

</div>

<?php } ?>






<!-- Add Candidate Form -->


<div class="table-box">


<h2>

Add New Candidate

</h2>



<form 
method="POST"
enctype="multipart/form-data">



<input
type="text"
name="candidate_id"
placeholder="Candidate ID"
required>



<input
type="text"
name="fullname"
placeholder="Full Name"
required>



<input
type="email"
name="email"
placeholder="Email"
required>



<input
type="text"
name="parish"
placeholder="Parish"
required>



<input
type="password"
name="password"
placeholder="Password"
required>



<input
type="file"
name="photo">





<button
type="submit"
name="add_candidate">

<i class="fa-solid fa-plus"></i>

Add Candidate

</button>



</form>


</div>






<!-- Candidate List -->


<div class="table-box">


<h2>

Registered Candidates

</h2>


<table>


<tr>

<th>

Photo

</th>


<th>

Candidate ID

</th>


<th>

Name

</th>


<th>

Email

</th>


<th>

Parish

</th>


<th>

Action

</th>


</tr>




<?php while($row=mysqli_fetch_assoc($candidates)){ ?>

<tr>


<td>


<?php if($row['photo']){ ?>


<img
src="../uploads/profile_images/<?php echo $row['photo']; ?>"
width="50"
height="50"
style="border-radius:50%;object-fit:cover;">


<?php }else{ ?>


<i class="fa-solid fa-user"></i>


<?php } ?>


</td>



<td>

<?php echo htmlspecialchars($row['candidate_id']); ?>

</td>


<td>

<?php echo htmlspecialchars($row['fullname']); ?>

</td>


<td>

<?php echo htmlspecialchars($row['email']); ?>

</td>


<td>

<?php echo htmlspecialchars($row['parish']); ?>

</td>


<td>


<a
class="delete-btn"
onclick="return confirm('Delete this candidate?')"
href="candidates.php?delete=<?php echo $row['id']; ?>">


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