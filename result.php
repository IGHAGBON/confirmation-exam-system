<?php

require_once "includes/auth.php";
require_once "config/database.php";

$candidateId = $_SESSION['candidate'];
$resultId = 0;

if (isset($_SESSION['result_id'])) {
    $resultId = (int) $_SESSION['result_id'];
} elseif (isset($_GET['subject_id'])) {
    $subjectId = (int) $_GET['subject_id'];
    $findResult = mysqli_prepare(
        $conn,
        "SELECT id
         FROM results
         WHERE candidate_id = ? AND subject_id = ?
         ORDER BY id DESC
         LIMIT 1"
    );

    if (!$findResult) {
        die("Unable to find your examination result.");
    }

    mysqli_stmt_bind_param($findResult, "si", $candidateId, $subjectId);
    if (!mysqli_stmt_execute($findResult)) {
        die("Unable to find your examination result.");
    }

    $foundResult = mysqli_stmt_get_result($findResult);
    $resultRow = mysqli_fetch_assoc($foundResult);
    $resultId = $resultRow ? (int) $resultRow['id'] : 0;
} else {
    header("Location: dashboard.php");
    exit();
}

$resultQuery = mysqli_prepare(
    $conn,
    "SELECT r.*, s.subject_name, c.fullname, c.email, c.parish
     FROM results r
     INNER JOIN subjects s ON s.id = r.subject_id
     INNER JOIN candidates c ON c.candidate_id = r.candidate_id
     WHERE r.id = ? AND r.candidate_id = ?
     LIMIT 1"
);

if (!$resultQuery) {
    die("Unable to load your examination result.");
}

mysqli_stmt_bind_param($resultQuery, "is", $resultId, $candidateId);
if (!mysqli_stmt_execute($resultQuery)) {
    die("Unable to load your examination result.");
}

$result = mysqli_stmt_get_result($resultQuery);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    http_response_code(404);
    die("Result not found.");
}

unset($_SESSION['result_id']);

$subjectsQuery = mysqli_prepare(
    $conn,
    "SELECT
        s.id,
        s.subject_name,
        r.id AS result_id,
        r.score,
        COALESCE(NULLIF(r.total_questions, 0), q.question_count, 0) AS total_questions,
        r.percentage,
        r.status,
        r.exam_date
     FROM subjects s
     LEFT JOIN results r
        ON r.id = (
            SELECT MAX(r2.id)
            FROM results r2
            WHERE r2.candidate_id = ? AND r2.subject_id = s.id
        )
     LEFT JOIN (
        SELECT subject_id, COUNT(*) AS question_count
        FROM questions
        GROUP BY subject_id
     ) q ON q.subject_id = s.id
     ORDER BY s.subject_name ASC"
);

if (!$subjectsQuery) {
    die("Unable to load your subject results.");
}

mysqli_stmt_bind_param($subjectsQuery, "s", $candidateId);
if (!mysqli_stmt_execute($subjectsQuery)) {
    die("Unable to load your subject results.");
}

$subjectsResult = mysqli_stmt_get_result($subjectsQuery);
$subjects = [];
$completedSubjects = 0;
$totalSubjects = 0;
$totalScore = 0;
$totalQuestions = 0;
$average = 0;
$latestExamDate = $data['exam_date'];

while ($subject = mysqli_fetch_assoc($subjectsResult)) {
    $totalSubjects++;
    $subjects[] = $subject;

    if ($subject['result_id'] !== null) {
        $completedSubjects++;
        $totalScore += (int) $subject['score'];
        $totalQuestions += (int) $subject['total_questions'];
        $average += (float) $subject['percentage'];

        if (strtotime($subject['exam_date']) > strtotime($latestExamDate)) {
            $latestExamDate = $subject['exam_date'];
        }
    }
}

if ($completedSubjects > 0) {
    $average /= $completedSubjects;
}

$allSubjectsCompleted = $totalSubjects > 0
    && $completedSubjects === $totalSubjects;
$overallStatus = !$allSubjectsCompleted
    ? "IN PROGRESS"
    : ($average >= 50 ? "PASS" : "FAIL");
$overallStatusClass = $overallStatus === "PASS"
    ? "pass"
    : ($overallStatus === "FAIL" ? "fail" : "in-progress");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consolidated Examination Result</title>
    <link rel="stylesheet" href="css/result.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <header class="result-header">
        <div class="logo">
            <i class="fa-solid fa-graduation-cap"></i>
            <h2>Confirmation Examination System</h2>
        </div>
    </header>

    <main class="result-container">
        <section class="result-card">
            <div class="success-icon <?php echo $overallStatusClass; ?>">
                <i class="fa-solid <?php echo $overallStatus === 'PASS' ? 'fa-circle-check' : ($overallStatus === 'FAIL' ? 'fa-circle-xmark' : 'fa-hourglass-half'); ?>"></i>
            </div>

            <h1>Consolidated Examination Result</h1>
            <p class="message">
                <?php if ($allSubjectsCompleted) { ?>
                    You have completed all <?php echo $totalSubjects; ?> subjects.
                <?php } else { ?>
                    Complete all subjects for your final average and printable result
                    (<?php echo $completedSubjects; ?> of <?php echo $totalSubjects; ?> completed).
                <?php } ?>
            </p>

            <section class="candidate-result">
                <h2>Candidate Summary</h2>
                <div class="result-item">
                    <span>Candidate Name</span>
                    <strong><?php echo htmlspecialchars($data['fullname']); ?></strong>
                </div>
                <div class="result-item">
                    <span>Candidate ID</span>
                    <strong><?php echo htmlspecialchars($candidateId); ?></strong>
                </div>
                <div class="result-item">
                    <span>Email</span>
                    <strong><?php echo htmlspecialchars($data['email']); ?></strong>
                </div>
                <div class="result-item">
                    <span>Parish</span>
                    <strong><?php echo htmlspecialchars($data['parish']); ?></strong>
                </div>
                <div class="result-item">
                    <span>Subjects Completed</span>
                    <strong><?php echo $completedSubjects; ?> / <?php echo $totalSubjects; ?></strong>
                </div>
                <div class="result-item">
                    <span>Combined Score</span>
                    <strong><?php echo $totalScore; ?> / <?php echo $totalQuestions; ?></strong>
                </div>
                <div class="result-item">
                    <span><?php echo $allSubjectsCompleted ? 'Final Average' : 'Current Average'; ?></span>
                    <strong><?php echo number_format($average, 2); ?>%</strong>
                </div>
                <div class="result-item">
                    <span>Latest Exam</span>
                    <strong><?php echo date("d M Y H:i", strtotime($latestExamDate)); ?></strong>
                </div>
            </section>

            <div class="status-box <?php echo $overallStatusClass; ?>">
                Overall Result: <?php echo $overallStatus; ?>
            </div>

            <section class="subject-results">
                <h2>Subject Results</h2>
                <div class="subject-table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Score</th>
                                <th>Percentage</th>
                                <th>Status</th>
                                <th>Exam Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subjects as $subject) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                    <?php if ($subject['result_id'] !== null) { ?>
                                        <td><?php echo (int) $subject['score']; ?> / <?php echo (int) $subject['total_questions']; ?></td>
                                        <td><?php echo number_format((float) $subject['percentage'], 2); ?>%</td>
                                        <td>
                                            <span class="<?php echo $subject['status'] === 'PASS' ? 'pass' : 'fail'; ?>">
                                                <?php echo htmlspecialchars($subject['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date("d M Y", strtotime($subject['exam_date'])); ?></td>
                                    <?php } else { ?>
                                        <td>&mdash;</td>
                                        <td>&mdash;</td>
                                        <td><span class="in-progress">Not attempted</span></td>
                                        <td>&mdash;</td>
                                    <?php } ?>
                                </tr>
                            <?php } ?>
                            <?php if (!$subjects) { ?>
                                <tr><td colspan="5">No subjects are available.</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <p class="report-note">
                    Average is calculated from the percentages of completed subjects.
                    The final result is based on all subjects and a 50% average pass mark.
                </p>
            </section>

            <div class="buttons">
                <?php if ($allSubjectsCompleted) { ?>
                    <button type="button" onclick="window.print()">
                        <i class="fa-solid fa-print"></i>
                        Print Final Result
                    </button>
                <?php } ?>
                <a href="dashboard.php" class="btn">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>
                <a href="logout.php" class="btn logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>
            </div>
        </section>
    </main>

    <footer>
        © <?php echo date("Y"); ?> Confirmation Examination System
    </footer>
</body>
</html>
