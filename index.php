<?php

session_start();

require_once "config/database.php";


// Redirect if already logged in

if(isset($_SESSION['candidate'])){

    header("Location: dashboard.php");

    exit();

}



$message = "";



if(isset($_POST['login'])){


    $candidate_id = mysqli_real_escape_string(
        $conn,
        $_POST['candidate_id']
    );


    $password = $_POST['password'];



    // Search Candidate

    $query = mysqli_query(
        $conn,
        "SELECT * FROM candidates 
         WHERE candidate_id='$candidate_id'"
    );



    if(mysqli_num_rows($query) == 1){


        $candidate = mysqli_fetch_assoc($query);



        // Verify Password

        if(password_verify($password, $candidate['password'])){


            $_SESSION['candidate'] = $candidate['candidate_id'];

            $_SESSION['name'] = $candidate['fullname'];

            $_SESSION['parish'] = $candidate['parish'];



            header(
                "Location: dashboard.php"
            );

            exit();


        }

        else{


            $message =
            "Invalid password.";

        }



    }

    else{


        $message =
        "Candidate ID not found.";

    }


}


?>



<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Confirmation Examination System Login
</title>


<link rel="stylesheet" href="css/style.css">


<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


</head>



<body>


<div class="container">



<!-- Left Panel -->


<div class="left-panel">


<div class="logo">


<i class="fa-solid fa-church"></i>


<h1>
Confirmation Examination
</h1>


</div>



<h2>
Welcome Candidate
</h2>



<p>

Login to access your online confirmation examination.

</p>




<div class="instructions">


<h3>
Examination Instructions
</h3>


<ul>

<li>
Answer all questions carefully.
</li>


<li>
Do not refresh the examination page.
</li>


<li>
Your examination will submit automatically.
</li>


<li>
Ensure stable internet connection.
</li>


<li>
Check your answers before submission.
</li>


</ul>


</div>



</div>







<!-- Login Panel -->


<div class="right-panel">


<div class="login-box">


<h2>
Candidate Login
</h2>


<p>
Enter your login details
</p>



<?php if($message != ""): ?>


<div class="error-message">

<?= $message; ?>

</div>


<?php endif; ?>





<form method="POST">



<div class="input-group">


<label>

<i class="fa-solid fa-id-card"></i>

Candidate ID

</label>


<input 
type="text"
name="candidate_id"
placeholder="Enter Candidate ID"
required>


</div>






<div class="input-group">


<label>

<i class="fa-solid fa-lock"></i>

Password

</label>


<input 
type="password"
name="password"
placeholder="Enter Password"
required>


</div>







<button 
type="submit"
name="login">


<i class="fa-solid fa-right-to-bracket"></i>

Login


</button>




</form>



</div>


</div>




</div>






<footer>

© 2026 Confirmation Examination System

</footer>




</body>

</html>