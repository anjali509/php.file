<?php
// ------------------------------
// Quiz data using PHP arrays
// ------------------------------
$questions = [
    [
        "question" => "What does PHP stand for?",
        "options" => ["Personal Home Page", "Private Home Page", "PHP: Hypertext Preprocessor", "Public Host Processor"],
        "answer" => 2
    ],
    [
        "question" => "Which symbol is used to declare a variable in PHP?",
        "options" => ["@", "#", "$", "&"],
        "answer" => 2
    ],
    [
        "question" => "Which method is more secure for form data?",
        "options" => ["GET", "POST", "REQUEST", "FILES"],
        "answer" => 1
    ],
    [
        "question" => "Which loop is mainly used to loop through arrays?",
        "options" => ["for", "while", "do-while", "foreach"],
        "answer" => 3
    ],
    [
        "question" => "Which function is used to display output in PHP?",
        "options" => ["echo", "print()", "write()", "display()"],
        "answer" => 0
    ],
    [
        "question" => "Which superglobal variable is used to collect POST data?",
        "options" => ["\$_GET", "\$_POST", "\$_REQUEST", "\$_FILES"],
        "answer" => 1
    ],
    [
        "question" => "Which tag is used to start PHP code?",
        "options" => ["<php>", "<?php>", "<script>", "<?=>"],
        "answer" => 1
    ],
    [
        "question" => "Which function is used to count elements in an array?",
        "options" => ["size()", "length()", "count()", "total()"],
        "answer" => 2
    ],
    [
        "question" => "PHP is a __ scripting language.",
        "options" => ["Client-side", "Server-side", "Both", "None"],
        "answer" => 1
    ],
    [
        "question" => "Which operator is used for comparison in PHP?",
        "options" => ["=", "==", "+=", "=>"],
        "answer" => 1
    ]
];

// ------------------------------
// Answer validation & scoring
// ------------------------------
$score = 0;

if (isset($_POST['submit'])) {
    foreach ($questions as $index => $q) {
        if (isset($_POST["q$index"]) && $_POST["q$index"] == $q['answer']) {
            $score++;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Quiz Application</title>
</head>
<body>

<h2>PHP Quiz Application (10 MCQs)</h2>

<!-- ------------------------------
     PHP-based MCQ Form
     ------------------------------ -->
<form method="post">
<?php
foreach ($questions as $index => $q) {
   echo "<p><b>" . ($index + 1) . ". " . htmlspecialchars($q['question']) . "</b></p>";

foreach ($q['options'] as $optIndex => $option) {
    echo "<label>";
    echo "<input type='radio' name='q$index' value='$optIndex' required> ";
    echo htmlspecialchars($option);
    echo "</label><br>";
}
}
?>
<br>
<input type="submit" name="submit" value="Submit Quiz">
</form>

<!-- ------------------------------
     Result & Feedback
     ------------------------------ -->
<?php
if (isset($_POST['submit'])) {
    echo "<h3>Your Score: $score / " . count($questions) . "</h3>";

    if ($score >= 8) {
        echo "<p>Excellent performance!</p>";
    } elseif ($score >= 5) {
        echo "<p>Good job!</p>";
    } else {
        echo "<p>Not improve</p>";
    }
}
?>

</body>
</html>