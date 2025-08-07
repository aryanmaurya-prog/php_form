<?php
// Questions and Options
$questions = [
    "What are your favorite programming languages?" => ["Python", "Java", "C++", "JavaScript"],
    "Which sports do you play?" => ["Football", "Cricket", "Badminton", "Basketball"],
    "Which fruits do you like?" => ["Apple", "Mango", "Banana", "Grapes"]
];

// Pick a random question
$question_keys = array_keys($questions);
$random_index = array_rand($question_keys);
$random_question = $question_keys[$random_index];
$options = $questions[$random_question];
shuffle($options); // Randomize checkbox options
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Random Question Form</title>
    <style>
        body {
            background: #f0f4f8;
            font-family: Arial, sans-serif;
            padding: 50px;
            display: flex;
            justify-content: center;
        }

        .container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            width: 400px;
        }

        h2 {
            color: #00895e;
            text-align: center;
        }

        form {
            margin-top: 20px;
        }

        .question {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            color: #444;
        }

        input[type="submit"] {
            background-color: #00895e;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 15px;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #00694a;
        }

        .result {
            margin-top: 30px;
            background-color: #e6ffe6;
            border-left: 5px solid #00895e;
            padding: 15px;
            border-radius: 8px;
        }

        .result strong {
            color: #005f42;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Answer the Question</h2>

    <form method="POST" action="">
        <div class="question"><?php echo $random_question; ?></div>

        <?php foreach ($options as $option): ?>
            <label>
                <input type="checkbox" name="answers[]" value="<?php echo $option; ?>"> <?php echo $option; ?>
            </label>
        <?php endforeach; ?>

        <input type="hidden" name="question" value="<?php echo htmlspecialchars($random_question); ?>">
        <input type="submit" name="submit" value="Submit">
    </form>

    <?php
    // Handle form submission
    if (isset($_POST['submit'])) {
        $selected_answers = $_POST['answers'] ?? [];
        $question_answered = $_POST['question'];

        echo "<div class='result'>";
        echo "<strong>Question:</strong> " . htmlspecialchars($question_answered) . "<br>";
        echo "<strong>Selected:</strong> " . (!empty($selected_answers) ? implode(", ", $selected_answers) : "None");
        echo "</div>";
    }
    ?>
</div>

</body>
</html>
