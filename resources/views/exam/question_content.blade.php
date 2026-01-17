<div class="row mb-3 mt-2">
    <div class="col-md-8">
        <div class="question-meta">
            Question {{ $index + 1 }} of {{ $total }}
        </div>
        <h5><strong>Q{{ $index + 1 }}.</strong> {{ $current->question_text }}</h5>
        @if($current->question_image)
            <img src="{{ asset('storage/' . $current->question_image) }}" class="img-fluid mb-3" style="max-height: 150px;">
        @endif

        <div class="row">
            @php
                $rawCorrect = trim((string)($current->correct_answer ?? ''));
                $correctIndex = null;

                if (is_numeric($rawCorrect)) {
                    $n = intval($rawCorrect);
                    if ($n >= 1 && $n <= 4) { $correctIndex = $n; }
                }

                if (is_null($correctIndex)) {
                    $map = ['A' => 1, 'B' => 2, 'C' => 3, 'D' => 4];
                    $upper = strtoupper($rawCorrect);
                    if (isset($map[$upper])) {
                        $correctIndex = $map[$upper];
                    }
                }

                if (is_null($correctIndex)) {
                    for ($j = 1; $j <= 4; $j++) {
                        $txt = trim((string)($current->{'option'.$j.'_text'} ?? ''));
                        if ($txt !== '' && $txt === $rawCorrect) {
                            $correctIndex = $j;
                            break;
                        }
                    }
                }
            @endphp

            @for ($i = 1; $i <= 4; $i++)
                @php
                    $optionText  = $current->{'option'.$i.'_text'} ?? null;
                    $optionImage = $current->{'option'.$i.'_image'} ?? null;
                    $isCorrect   = ($correctIndex === $i);
                    $optionLabel = chr(64 + $i);
                @endphp

                <div class="col-sm-6 mb-3">
                    <div class="option-card">
                        <div class="letter-circle {{ $isCorrect ? 'is-correct' : '' }}">
                            {{ $optionLabel }}
                        </div>
                        <div class="option-text">
                            @if($optionText)
                                {{ $optionText }}
                            @endif
                            @if($optionImage)
                                <div>
                                    <img src="{{ asset('storage/' . $optionImage) }}" alt="Option {{ $optionLabel }}">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>

    <div class="col-md-3 mb-2 md-2">             
        <div class="result-panel">
            @if(!$feedbackExists)
                <a href="{{ route('exam.feedback', ['feedback' => 1]) }}" class="btn red full">Share Your Feedback</a>
            @endif
            <table>
                <thead>
                    <tr><th colspan="2">Answer</th></tr>
                </thead>
                <tbody>
                    @php
                        $preAnswerId = $current->answer_id;
                        $postAnswerId = $postcurrent->answer_id;
                        $correctAnswerId = $current->correct_answer;

                        $preClass = $preAnswerId == $correctAnswerId ? 'right' : 'wrong';
                        $postClass = $postAnswerId == $correctAnswerId ? 'right' : 'wrong';
                    @endphp
                    <tr><td>Pre Assessment:</td><td class="{{ $preClass }}">{{ $preAnswerId ?: 'NA' }}</td></tr>
                    <tr><td>Post Assessment:</td><td class="{{ $postClass }}">{{ $postAnswerId ?: 'NA' }}</td></tr>
                    <tr><td>Correct Answer:</td><td class="right">{{ $correctAnswerId }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
