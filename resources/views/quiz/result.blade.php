<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Result</title>
</head>
<body>
    <h1>Your Result</h1>
    <p>Total Score: {{ $totalScore }}</p>
    <h3>Your Answers:</h3>
    <ul>
        @foreach($userAnswers as $userAnswer)
            <li>
                {{ $userAnswer->question->question_text }} - 
                {{ $userAnswer->answer->answer_text }} 
                @if($userAnswer->answer->is_correct)
                    <strong>(Correct)</strong>
                @else
                    <strong>(Incorrect)</strong>
                @endif
            </li>
        @endforeach
    </ul>
</body>
</html>
