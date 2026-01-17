@extends('layouts.frontend.app')
@section('content')
<style>
    .question-number {
        display: inline-block;
        width: 36px;
        height: 36px;
        line-height: 36px;
        text-align: center;
        margin: 4px;
        border-radius: 50%;
        background: #e0e0e0;
        color: #000;
        text-decoration: none;
        font-weight: 600;
    }

    .question-number.active {
        background: #e31e24; /* active blue */
        border-color: #e31e24;
        color: #fff;
    }
</style>
    <div class="mt-4" id="myForm">
        <p class="ins-module mx-1"><b>Training Module:</b> {{ session('participant_data')->training_module }} 
            {{-- <span style="margin-left:9rem;">Date: {{ date('d-m-Y') }}</span> --}}
        </p>
        <div class="row">
            <div class="col-md-8 mb-2">
                <h3>View Assessment Result</h3>
            </div>
            <div class="col-md-4">   
                <div class="result-score">                   
                     <strong>@if(isset($postcorrect)) Pre @endif Score:</strong> {{ $correct }}/{{ $total }} | 
                    @if(isset($postcorrect))
                        <strong>Post Score:</strong>{{ $postcorrect }}/{{ $posttotalscore }} |
                    @endif
                    <strong>Total Questions:</strong> {{ $total }}
                </div>                        
            </div>
        </div>    
        <!-- Question Number Navigation -->
        <div class="question-nav mx-2">
            @foreach($allQuestions as $qIndex => $q)
                @php
                    if(isset($allPostAnswers)){
                        $isCorrect = $q->correct_answer == $allPostAnswers[$qIndex]->answer_id;
                        $navClass = $isCorrect ? 'correct' : 'incorrect';
                        if($index == $qIndex) $navClass .= ' current';
                    }
                   
                @endphp
                <a href="{{ route('exam.checkanswer', ['index' => $qIndex]) }}" class="question-number {{ $index == $qIndex ? 'active' : '' }}">{{ $qIndex + 1 }}</a>
            @endforeach
            <div class="mt-2 pull-right">
                @if($index > 0)
                    <a id="prev-link" href="{{ route('exam.checkanswer', ['index' => $index - 1]) }}" class="nav-text-link">Previous</a>
                @else
                    <span></span>
                @endif
                @if($index < $total - 1)
                    <a id="next-link" href="{{ route('exam.checkanswer', ['index' => $index + 1]) }}" class="nav-text-link">Next</a>
                @endif
            </div> 
        </div>
        <hr> 
        <div class="row mb-3 mt-2">
            <!-- LEFT PANEL (QUESTION + OPTIONS) -->
            <div class="col-md-9">
                <!-- <div class="question-meta">
                    Question {{ $index + 1 }} of {{ $total }} 
                </div> -->
                <h5><strong>Q{{ $index + 1 }}.</strong> {{ $current->question_text }}</h5>
                @if($current->question_image)
                    <img src="{{ asset('questionImage/' . $current->question_image) }}" class="img-fluid mb-3" style="max-height: 150px;">
                @endif
                <div class="row mb-3">
                    @php
                        // Resolve the correct option index robustly: supports 1-4, A-D, or matching the option text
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
                            $optionLabel = chr(64 + $i); // A, B, C, D
                        @endphp
                        <div class="col-md-6 col-sm-12 col-xs-12 mb-3">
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
                                            <img src="{{ asset('optionImage/' . $optionImage) }}" alt="Option {{ $optionLabel }}">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>            
            </div>
            <!-- RIGHT PANEL (RESULT SUMMARY) -->
            <div class="col-md-3 mb-2 md-2">             
                <div class="result-panel">
                    @if(!$feedbackExists)
                    <div class="text-center">
                        <a href="{{ route('exam.feedback', ['feedback' => 1]) }}" class="btn red full">Share Your Feedback</a>
                    </div>
                    @endif
                    <table>
                        <thead>
                            <tr><th colspan="2">Answer</th></tr>
                        </thead>
                        <tbody>
                            @php
                                $preAnswerId = $current->answer_id ?? null;
                                $correctAnswerId = $current->correct_answer;
                            @endphp
                            <tr>
                                <td>@if(!empty($postcurrent)) Pre Assessment @else Written Assessment @endif:</td>
                                <td class="{{ $preAnswerId == $correctAnswerId ? 'right' : 'wrong' }}">
                                    {{ $preAnswerId ?? 'NA' }}
                                </td>
                            </tr>
                            @if(!empty($postcurrent))
                                @php
                                    $postAnswerId = $postcurrent->answer_id ?? null;
                                @endphp
                                <tr>
                                    <td>Post Assessment:</td>
                                    <td class="{{ $postAnswerId == $correctAnswerId ? 'right' : 'wrong' }}">
                                        {{ $postAnswerId ?? 'NA' }}
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <td>Correct Answer:</td>
                                <td class="right">{{ $correctAnswerId }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        (function () {
        const loader = document.getElementById('page-loader');

        function showLoader() {
            if (loader) loader.style.display = 'block';
        }

        function hideLoader() {
            if (loader) loader.style.display = 'none';
        }

        // Show loader when the page is about to unload (browser nav, etc.)
        // window.addEventListener('beforeunload', showLoader);
        // Ensure loader is hidden when page (re)shows from bfcache
        window.addEventListener('pageshow', hideLoader);

        function navigateWithLoader(url) {
            if (!url) return;
            // showLoader();
            // Give the browser a frame to paint the overlay before we navigate
            requestAnimationFrame(() => {
            window.location.assign(url);
            });
        }

        // Intercept clicks on question numbers and prev/next links
        document.querySelectorAll('.question-nav a, .nav-text-link').forEach(a => {
            a.addEventListener('click', function (e) {
            // Ignore middle/modified clicks or _blank targets
            if (e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || this.target === '_blank') return;
            e.preventDefault();
            navigateWithLoader(this.href);
            });
        });

        // Keyboard navigation: Left/Right arrows
        document.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') {
            const prev = document.getElementById('prev-link');
            if (prev) navigateWithLoader(prev.href);
            } else if (e.key === 'ArrowRight') {
            const next = document.getElementById('next-link');
            if (next) navigateWithLoader(next.href);
            }
        });
        })();
    </script>
@endsection