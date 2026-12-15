<?php

require_once "auth.php";
require_once "../config/database.php";

$search = isset($_GET['search']) && is_string($_GET['search'])
    ? trim($_GET['search'])
    : "";
$candidateId = isset($_GET['candidate_id']) && is_string($_GET['candidate_id'])
    ? trim($_GET['candidate_id'])
    : "";
$reportMode = $candidateId !== "";

if (isset($_GET['delete'])) {
    $resultId = (int) $_GET['delete'];
    $delete = mysqli_prepare($conn, "DELETE FROM results WHERE id = ?");
    mysqli_stmt_bind_param($delete, "i", $resultId);

    if (!mysqli_stmt_execute($delete)) {
        die("Unable to delete the examination result.");
    }

    $redirect = "results.php";
    if ($reportMode) {
        $redirect .= "?candidate_id=" . urlencode($candidateId);
    }

    header("Location: " . $redirect);
    exit();
}

$subjectCountResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM subjects");
if (!$subjectCountResult) {
    die("Unable to load the subject count.");
}
$totalSubjects = (int) mysqli_fetch_assoc($subjectCountResult)['total'];

$reportCandidate = null;
$reportRows = [];
$reportTotalScore = 0;
$reportTotalQuestions = 0;
$reportAverage = 0;
$reportCompletedSubjects = 0;
$reportComplete = false;

if ($reportMode) {
    $candidateQuery = mysqli_prepare(
        $conn,
        "SELECT candidate_id, fullname, email, parish
         FROM candidates
         WHERE candidate_id = ?
         LIMIT 1"
    );
    if (!$candidateQuery) {
        die("Unable to load candidate details.");
    }
    mysqli_stmt_bind_param($candidateQuery, "s", $candidateId);
    if (!mysqli_stmt_execute($candidateQuery)) {
        die("Unable to load candidate details.");
    }
    $candidateResult = mysqli_stmt_get_result($candidateQuery);
    $reportCandidate = mysqli_fetch_assoc($candidateResult);

    if (!$reportCandidate) {
        http_response_code(404);
        die("Candidate not found.");
    }

    $subjectResultsQuery = mysqli_prepare(
        $conn,
        "SELECT r.id, r.subject_id,
                COALESCE(NULLIF(r.total_questions, 0), q.question_count, 0) AS total_questions,
                r.score,
                r.percentage, r.status, r.exam_date, s.subject_name
         FROM results r
         INNER JOIN subjects s ON s.id = r.subject_id
         LEFT JOIN (
             SELECT subject_id, COUNT(*) AS question_count
             FROM questions
             GROUP BY subject_id
         ) q ON q.subject_id = r.subject_id
         WHERE r.candidate_id = ?
         ORDER BY s.subject_name ASC, r.exam_date DESC"
    );
    if (!$subjectResultsQuery) {
        die("Unable to load subject results.");
    }
    mysqli_stmt_bind_param($subjectResultsQuery, "s", $candidateId);
    if (!mysqli_stmt_execute($subjectResultsQuery)) {
        die("Unable to load subject results.");
    }
    $subjectResults = mysqli_stmt_get_result($subjectResultsQuery);
    $completedSubjectIds = [];

    while ($row = mysqli_fetch_assoc($subjectResults)) {
        $reportRows[] = $row;
        $completedSubjectIds[(int) $row['subject_id']] = true;
        $reportTotalScore += (int) $row['score'];
        $reportTotalQuestions += (int) $row['total_questions'];
        $reportAverage += (float) $row['percentage'];
    }

    $reportCompletedSubjects = count($completedSubjectIds);
    if ($reportRows) {
        $reportAverage /= count($reportRows);
    }
    $reportComplete = $totalSubjects > 0
        && $reportCompletedSubjects >= $totalSubjects;
}

$results = [];
$total = 0;
$pass = 0;
$fail = 0;

if (!$reportMode) {
    $candidateResultsQuery = "
    SELECT
        c.candidate_id,
        c.fullname,
        c.email,
        COUNT(DISTINCT r.subject_id) AS completed_subjects,
        SUM(r.score) AS total_score,
        SUM(COALESCE(NULLIF(r.total_questions, 0), q.question_count, 0)) AS total_questions,
        AVG(r.percentage) AS average_percentage,
        MAX(r.exam_date) AS last_exam_date,
        GROUP_CONCAT(DISTINCT s.subject_name ORDER BY s.subject_name SEPARATOR ', ') AS subject_names
    FROM results r
    INNER JOIN candidates c ON c.candidate_id = r.candidate_id
    INNER JOIN subjects s ON s.id = r.subject_id
    LEFT JOIN (
        SELECT subject_id, COUNT(*) AS question_count
        FROM questions
        GROUP BY subject_id
    ) q ON q.subject_id = r.subject_id
    GROUP BY c.candidate_id, c.fullname, c.email
    ORDER BY last_exam_date DESC
    ";

    $candidateResults = mysqli_query($conn, $candidateResultsQuery);
    if (!$candidateResults) {
        die("Unable to load candidate examination results.");
    }

    while ($row = mysqli_fetch_assoc($candidateResults)) {
        $row['completed_subjects'] = (int) $row['completed_subjects'];
        $row['total_score'] = (int) $row['total_score'];
        $row['total_questions'] = (int) $row['total_questions'];
        $row['average_percentage'] = (float) $row['average_percentage'];
        $row['is_complete'] = $totalSubjects > 0
            && $row['completed_subjects'] >= $totalSubjects;

        if ($row['is_complete']) {
            $total++;
            if ($row['average_percentage'] >= 50) {
                $pass++;
            } else {
                $fail++;
            }
        }

        if (
            $search === ""
            || stripos($row['fullname'], $search) !== false
            || stripos($row['candidate_id'], $search) !== false
            || stripos($row['subject_names'], $search) !== false
        ) {
            $results[] = $row;
        }
    }
}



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

<?php if ($reportMode) { ?>

<header class="topbar">
    <h2>Consolidated Candidate Result</h2>
    <a class="view-btn" href="results.php">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Results
    </a>
</header>

<div class="report-actions">
    <?php if ($reportComplete) { ?>
        <button type="button" onclick="window.print()">
            <i class="fa-solid fa-print"></i>
            Print Final Result
        </button>
    <?php } else { ?>
        <p class="alert">
            Final printing is available after all subjects are completed
            (<?php echo $reportCompletedSubjects; ?>/<?php echo $totalSubjects; ?> complete).
        </p>
    <?php } ?>
</div>

<article class="print-report">
    <header class="report-heading">
        <h1>Confirmation Examination Result</h1>
        <p>Consolidated result across all subjects</p>
    </header>

    <section class="report-candidate">
        <h2>Candidate Details</h2>
        <div class="report-details">
            <p><strong>Name</strong><span><?php echo htmlspecialchars($reportCandidate['fullname']); ?></span></p>
            <p><strong>Candidate ID</strong><span><?php echo htmlspecialchars($reportCandidate['candidate_id']); ?></span></p>
            <p><strong>Email</strong><span><?php echo htmlspecialchars($reportCandidate['email']); ?></span></p>
            <p><strong>Parish</strong><span><?php echo htmlspecialchars($reportCandidate['parish']); ?></span></p>
        </div>
    </section>

    <section class="report-summary">
        <div>
            <span>Subjects Completed</span>
            <strong><?php echo $reportCompletedSubjects; ?> / <?php echo $totalSubjects; ?></strong>
        </div>
        <div>
            <span>Combined Score</span>
            <strong><?php echo $reportTotalScore; ?> / <?php echo $reportTotalQuestions; ?></strong>
        </div>
        <div>
            <span>Average Across Subjects</span>
            <strong><?php echo number_format($reportAverage, 2); ?>%</strong>
        </div>
        <div>
            <span>Overall Result</span>
            <?php
            $overallStatus = !$reportComplete
                ? "IN PROGRESS"
                : ($reportAverage >= 50 ? "PASS" : "FAIL");
            $overallClass = $overallStatus === "PASS"
                ? "pass"
                : ($overallStatus === "FAIL" ? "fail" : "in-progress");
            ?>
            <strong class="<?php echo $overallClass; ?>"><?php echo $overallStatus; ?></strong>
        </div>
    </section>

    <section class="table-box report-subjects">
        <h2>Subject Results</h2>
        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Score</th>
                    <th>Percentage</th>
                    <th>Status</th>
                    <th>Exam Date</th>
                    <th class="admin-only">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reportRows as $row) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
                        <td><?php echo (int) $row['score']; ?> / <?php echo (int) $row['total_questions']; ?></td>
                        <td><?php echo number_format((float) $row['percentage'], 2); ?>%</td>
                        <td>
                            <span class="<?php echo $row['status'] === 'PASS' ? 'pass' : 'fail'; ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date("d M Y", strtotime($row['exam_date'])); ?></td>
                        <td class="admin-only">
                            <a class="delete-btn"
                               href="results.php?delete=<?php echo (int) $row['id']; ?>&amp;candidate_id=<?php echo urlencode($candidateId); ?>"
                               onclick="return confirm('Delete this subject result?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                <?php if (!$reportRows) { ?>
                    <tr><td colspan="6">No subject results are available yet.</td></tr>
                <?php } ?>
            </tbody>
        </table>
        <p class="report-note">
            The average is the arithmetic mean of the completed subject percentages.
            Combined score shows total correct answers out of total questions.
        </p>
    </section>
</article>

<?php } else { ?>

<header class="topbar">
    <h2>Examination Results</h2>
</header>

<!-- Statistics -->


<div class="cards">


<div class="card blue">

<i class="fa-solid fa-file-lines"></i>

<div>

<h3>

<?php echo $total; ?>

</h3>

<p>

Completed Reports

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

value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">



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


<th>Subjects Completed</th>


<th>

Score

</th>


<th>

Average %

</th>


<th>

Status

</th>


<th>

Latest Exam

</th>


<th>

Action

</th>


</tr>





<?php foreach ($results as $row) { ?>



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

<strong><?php echo $row['completed_subjects']; ?> / <?php echo $totalSubjects; ?></strong>
<small class="subject-list"><?php echo htmlspecialchars($row['subject_names']); ?></small>

</td>




<td>

<?php

echo $row['total_score'];

?>

/

<?php

echo $row['total_questions'];

?>

</td>




<td>

<?php

echo number_format($row['average_percentage'], 2);

?>%

</td>




<td>


<?php
$rowStatus = !$row['is_complete']
    ? "IN PROGRESS"
    : ($row['average_percentage'] >= 50 ? "PASS" : "FAIL");
$rowStatusClass = $rowStatus === "PASS"
    ? "pass"
    : ($rowStatus === "FAIL" ? "fail" : "in-progress");
?>
<span class="<?php echo $rowStatusClass; ?>">
    <?php echo $rowStatus; ?>
</span>



</td>





<td>

<?php

echo date("d M Y", strtotime($row['last_exam_date']));

?>

</td>





<td>


<a

href="results.php?candidate_id=<?php echo urlencode($row['candidate_id']); ?>"

target="_blank"

class="view-btn">


<i class="fa-solid fa-eye"></i>

View / Print


</a>



</td>



</tr>


<?php } ?>

<?php if (!$results) { ?>
<tr>
    <td colspan="8">No candidate results match your search.</td>
</tr>
<?php } ?>


</table>


</div>

<?php } ?>

</section>


</div>



</body>

</html>