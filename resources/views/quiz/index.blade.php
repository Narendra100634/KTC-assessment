<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
</head>
<body>
    <h1>{{ $question->question }}</h1>

    <form action="{{ url('/quiz/submit') }}" method="POST">
        @csrf
        <input type="hidden" name="question_id" value="{{ $question->id }}">

        @foreach ($question->answers as $answer)
            <label>
                <input type="radio" name="answer_id" value="{{ $answer->id }}">
                {{ $answer->answer }}
            </label><br>
        @endforeach

        <button type="submit">Submit Answer</button>
    </form>

    <a href="{{ url('/quiz?question_id=' . ($question->id + 1)) }}">Next Question</a>
</body>
</html>
