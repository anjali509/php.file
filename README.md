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
    ],
    [
        "question" => "Which function is used to remove whitespace from both sides of a string in PHP?",
        "options" => ["trim()", "strip()", "remove_space()", "clean()"],
        "answer" => 0
    ],
    [
        "question" => "Which function stops script execution if file not found?",
        "options" => ["include()", "require()", "load()", "stop()"],
        "answer" => 1
    ],
    [
        "question" => "Which function is used to start a session?",
        "options" => ["start_session()", "session_begin()", "session_start()", "begin_session()"],
        "answer" => 2
    ],
    [
        "question" => "Which function is used to destroy a session?",
        "options" => ["session_destroy()", "destroy_session()", "end_session()", "remove_session()"],
        "answer" => 0
    ],
    [
        "question" => "Which function is used to connect to MySQL using MySQLi?",
        "options" => ["mysqli_connect()", "mysql_connect()", "connect_db()", "db_connect()"],
        "answer" => 0
    ],
    [
        "question" => "Which function is used to fetch data from database?",
        "options" => ["mysqli_fetch_array()", "fetch_data()", "get_row()", "data_fetch()"],
        "answer" => 0
    ],
    [
        "question" => "Which function is used to get string length?",
        "options" => ["strlen()", "count()", "size()", "length()"],
        "answer" => 0
    ],
    [
        "question" => "Which function converts string to lowercase?",
        "options" => ["lower()", "strtolower()", "toLower()", "string_lower()"],
        "answer" => 1
    ],
    [
        "question" => "Which function is used to redirect to another page?",
        "options" => ["redirect()", "header()", "goto()", "location()"],
        "answer" => 1
    ],
    [
        "question" => "Which function checks if a variable is set?",
        "options" => ["isset()", "check()", "set()", "var_check()"],
        "answer" => 0
    ]
];

$score = 0;

if (isset($_POST['submit'])) {
    
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Quiz Application</title>

    <!-- ------------------------------
         CSS DESIGN
         ------------------------------ -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4e73df, #1cc88a);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 70%;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            color: #4e73df;
        }

        .question {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fc;
            border-radius: 8px;
        }

        label {
            display: block;
            padding: 5px;
            cursor: pointer;
        }

        input[type="radio"] {
            margin-right: 8px;
        }

        .btn {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 10px;
            background: #4e73df;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover {
            background: #2e59d9;
        }

        .result {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }

        .excellent {
            color: green;
        }

        .good {
            color: orange;
        }

        .poor {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

<h2>PHP Quiz Application (10 MCQs)</h2>

<form method="post">

<?php
foreach ($questions as $index => $q) {
    echo "<div class='question'>";
    echo "<b>" . ($index + 1) . ". " . htmlspecialchars($q['question']) . "</b><br><br>";

    foreach ($q['options'] as $optIndex => $option) {
        echo "<label>";
        echo "<input type='radio' name='q$index' value='$optIndex' required> ";
        echo htmlspecialchars($option);
        echo "</label>";
    }

    echo "</div>";
}
?>

<input type="submit" name="submit" value="Submit Quiz" class="btn">
</form>

<?php
if (isset($_POST['submit'])) {
    echo "<div class='result'>";
    echo "Your Score: $score / " . count($questions) . "<br><br>";

    if ($score >= 8) {
        echo "<span class='excellent'>Excellent Performance! 🎉</span>";
    } elseif ($score >= 5) {
        echo "<span class='good'>Good Job! 👍</span>";
    } else {
        echo "<span class='poor'>Need Improvement 😔</span>";
    }

    echo "</div>";
}
?>

</div>

</body>
</html>
<?php
// Same questions array (must be same)
$questions = [
    ["answer" => 2],
    ["answer" => 2],
    ["answer" => 1],
    ["answer" => 3],
    ["answer" => 0],
    ["answer" => 1],
    ["answer" => 1],
    ["answer" => 2],
    ["answer" => 1],
    ["answer" => 1],
    ["answer" => 0],
    ["answer" => 1],
    ["answer" => 2],
    ["answer" => 0],
    ["answer" => 0],
    ["answer" => 0],
    ["answer" => 0],
    ["answer" => 1],
    ["answer" => 1],
    ["answer" => 0]
];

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
    <title>Quiz Result</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #36d1dc, #5b86e5);
        }
        .result-box {
            width: 50%;
            margin: 100px auto;
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 0 15px gray;
        }
        .excellent { color: green; }
        .good { color: orange; }
        .poor { color: red; }

        .btn {
            padding: 10px 20px;
            background: #5b86e5;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="result-box">
    <h2>Your Score: <?php echo $score . " / " . count($questions); ?></h2>

    <?php
    if ($score >= 4) {
        echo "<p class='excellent'>Excellent Performance! 🎉</p>";
    } elseif ($score >= 2) {
        echo "<p class='good'>Good Job! 👍</p>";
    } else {
        echo "<p class='poor'>Need Improvement 😔</p>";
    }
    ?>

    <br><br>
    <a href="quiz.php" class="btn">Try Again</a>
</div>

</body>
</html>
