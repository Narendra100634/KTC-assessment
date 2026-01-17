<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Quiz</title>
    </head>
    <body>
        <h1>{{ $question->question_text }}</h1>
        <form action="{{ route('quiz.submit', ['quizAttemptId' => $quizAttempt->id, 'questionId' => $question->id]) }}" method="POST">
            @csrf        
                <input type="radio" name="answer_id" value="A"> {{ $question->option1_text }} <br>
                <input type="radio" name="answer_id" value="B"> {{ $question->option2_text }} <br>
                <input type="radio" name="answer_id" value="C"> {{ $question->option3_text }} <br>
                <input type="radio" name="answer_id" value="D"> {{ $question->option4_text }} <br>
                <button type="submit">Next</button>
        </form>
        <script>
            let timeRemaining = 1800; // 30 minutes in seconds
            function startTimer() {
                setInterval(function() {
                    timeRemaining--;
                    const minutes = Math.floor(timeRemaining / 60);
                    const seconds = timeRemaining % 60;
                    document.getElementById("timer").innerText = `${minutes}:${seconds < 10 ? '0' + seconds : seconds}`;
                    if (timeRemaining <= 0) {
                        clearInterval();
                        alert("Time's up!");
                        // You can submit the form here if needed.
                    }
                }, 1000);
            }
            window.onload = startTimer;
        </script>
        <p id="timer">30:00</p>
    </body>
</html>
