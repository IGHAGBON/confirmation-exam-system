<?php

require_once "auth.php";
require_once "../config/database.php";


$search = "";

if(isset($_GET['search'])){

    $search =
    mysqli_real_escape_string(
        $conn,
        $_GET['search']
    );

}



// Delete Result

if(isset($_GET['delete'])){


    $id = (int)$_GET['delete'];


    mysqli_query(
        $conn,
        "DELETE FROM results WHERE id=$id"
    );


    header("Location: results.php");

    exit();

}





// Get Results

$query = "

SELECT

r.*,

c.fullname,

c.email,

s.subject_name


FROM results r


INNER JOIN candidates c

ON r.candidate_id=c.candidate_id


INNER JOIN subjects s

ON r.subject_id=s.id



";


if($search!=""){


$query .= "

WHERE

c.fullname LIKE '%$search%'

OR

c.candidate_id LIKE '%$search%'

OR

s.subject_name LIKE '%$search%'


";


}



$query .= "

ORDER BY r.exam_date DESC

";



$results = mysqli_query(
    $conn,
    $query
);




// Statistics

$totalResults = mysqli_query(
$conn,
"SELECT COUNT(*) total FROM results"
);

$total =
mysqli_fetch_assoc($totalResults)['total'];



$passResults = mysqli_query(
$conn,
"SELECT COUNT(*) total 
FROM results 
WHERE status='PASS'"
);


$pass =
mysqli_fetch_assoc($passResults)['total'];



$failResults = mysqli_query(
$conn,
"SELECT COUNT(*) total 
FROM results 
WHERE status='FAIL'"
);


$fail =
mysqli_fetch_assoc($failResults)['total'];



?>



<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">


<title>

Examination Results

</title>


<link rel="stylesheet"
href="../css/admin.css">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


</head>



<body>



<div class="admin-layout">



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


<li>

<a href="questions.php">

<i class="fa-solid fa-question"></i>

Questions

</a>

</li>


<li class="active">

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

Examination Results

</h2>


</div>







<!-- Statistics -->


<div class="cards">


<div class="card blue">

<i class="fa-solid fa-file-lines"></i>

<div>

<h3>

<?php echo $total; ?>

</h3>

<p>

Total Results

</p>

</div>


</div>




<div class="card green">

<i class="fa-solid fa-check"></i>

<div>

<h3>

<?php echo $pass; ?>

</h3>

<p>

Passed

</p>

</div>


</div>





<div class="card red">

<i class="fa-solid fa-xmark"></i>

<div>

<h3>

<?php echo $fail; ?>

</h3>

<p>

Failed

</p>

</div>


</div>


</div>









<!-- Search -->


<div class="table-box">


<form method="GET">


<input

type="text"

name="search"

placeholder="Search candidate or subject"

value="<?php echo htmlspecialchars($search); ?>">



<button type="submit">

<i class="fa-solid fa-search"></i>

Search

</button>



</form>


</div>









<!-- Results Table -->


<div class="table-box">


<h2>

Candidate Examination Results

</h2>



<table>


<tr>


<th>

Candidate

</th>


<th>

Candidate ID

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


<th>

Action

</th>


</tr>





<?php while($row=mysqli_fetch_assoc($results)){ ?>



<tr>



<td>

<?php

echo htmlspecialchars(
$row['fullname']
);

?>

</td>




<td>

<?php

echo htmlspecialchars(
$row['candidate_id']
);

?>

</td>




<td>

<?php

echo htmlspecialchars(
$row['subject_name']
);

?>

</td>




<td>

<?php

echo $row['score'];

?>

</td>




<td>

<?php

echo number_format(
$row['percentage'],
2
);

?>%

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
strtotime(
$row['exam_date']
)
);

?>

</td>





<td>


<a

href="../result.php?subject_id=<?php echo $row['subject_id']; ?>"

target="_blank"

class="view-btn">


<i class="fa-solid fa-eye"></i>

View


</a>




<a

href="results.php?delete=<?php echo $row['id']; ?>"

class="delete-btn"

onclick="return confirm('Delete this result?')">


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