@extends('layouts.frontend.app')
@section('content')  
    <div class="content-wrapper mt-4" width="100%">               
        <section>
            <div class="container1">
                <div class="row">
                    <div class="col-md-9 question-left-side">
                        <p class="ins-module (Post)"><b>Training Module: </b>{{ session('participant_data')->training_module }}</p>
                        <form name='qpaper' id="quiz-form">
                            @csrf
                            <input type="hidden" name="user_participant_id" id="user_participant_id" value="{{ Session::get('participant_data')->participant_id }}">
                            @if (isset($questions)) 
                                @php 
                                    $total = count($questions);
                                    $QuestionDataidlist = [];
                                @endphp
                                @foreach ($questions as $key => $question)
                                    <input type="hidden" name="question_id" value="{{ $question->id }}">
                                    <div class='custom_block answer_block block-left-section' id='answerLink{{$key+1}}'>
                                        <div class="row">
                                            @php 
                                                $QuestionDataidlist[] = $key+1;
                                            @endphp
                                            <div class="col-md-9">
                                                <h4><span class="fw-bold text-danger">Q{{$key+1}}.</span>  {!! $question->question_text ? $question->question_text : '' !!}</h4>
                                            </div>
                                            <div class="col-md-3">
                                                @if ($question->question_image != null || $question->question_image != "" )
                                                    <div class="question-img">
                                                        <img src="{{asset('questionImage/'.$question->question_image)}}" alt="Question Image">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class='answer-block-radio row answer-select'>
                                            <!-- option A -->
                                            @if($question->option1_text != null || $question->option1_text != "" || $question->option1_image != null || $question->option1_image != "")                                          
                                                <div class="col-md-6 mb-5">
                                                    <div class="show-value">
                                                        <input type="radio" id="opt{{$key+1}}" class="show-value select-ans" name="opt{{$key+1}}" onclick="checked_option('{{$total}}','{{$key+1}}','{{$question->id}}');" value="A"  {{($question->selected_answer == "A") ? 'checked' : ''}}>
                                                        <span class="select-ans">A</span>
                                                    </div>
                                                    <span class='question-option'>{!!  $question->option1_text ? $question->option1_text :'' !!}</span>
                                                    @if($question->option1_image != null || $question->option1_image != "")
                                                        <div class="question-img-select"><img src="{{asset('optionImage/'.$question->option1_image)}}" class='question-images' alt="Option1 Image"></div>                                                                
                                                    @endif
                                                </div>
                                            @endif
                                            <!-- option B -->
                                            @if($question->option2_text != null || $question->option2_text != "" || $question->option2_image != null || $question->option2_image != "")
                                                <div class="col-md-6 mb-5">
                                                    <div class="show-value">
                                                        <input type="radio" id="opt{{$key+1}}" class="show-value select-ans" name="opt{{$key+1}}" onclick="checked_option('{{$total}}','{{$key+1}}','{{$question->id}}');" value="B"  {{($question->selected_answer == "B") ? 'checked' : ''}}>
                                                        <span class="select-ans">B</span>
                                                    </div>
                                                    <span class='question-option'>{!!  $question->option2_text ? $question->option2_text :'' !!}</span>
                                                    @if($question->option2_image != null || $question->option2_image != "")
                                                        <div class="question-img-select"><img src="{{asset('optionImage/'.$question->option2_image)}}" class='question-images' alt="Option1 Image"></div>                                                                
                                                    @endif
                                                </div>
                                            @endif
                                            <!-- option C -->
                                            @if($question->option3_text != null || $question->option3_text != "" || $question->option3_image != null || $question->option3_image != "")
                                                <div class="col-md-6 mb-5">
                                                    <div class="show-value">
                                                        <input type="radio" id="opt{{$key+1}}" class="show-value select-ans" name="opt{{$key+1}}" onclick="checked_option('{{$total}}','{{$key+1}}','{{$question->id}}');" value="C"  {{($question->selected_answer == "C") ? 'checked' : ''}}>
                                                        <span class="select-ans">C</span>
                                                    </div>
                                                    <span class='question-option'>{!!  $question->option3_text ? $question->option3_text :'' !!}</span>
                                                    @if($question->option3_image != null || $question->option3_image != "")
                                                        <div class="question-img-select"><img src="{{asset('optionImage/'.$question->option3_image)}}" class='question-images' alt="Option3 Image"></div>                                                                
                                                    @endif
                                                </div>
                                            @endif
                                            <!-- option D -->
                                            @if($question->option4_text != null || $question->option4_text != "" || $question->option4_image != null || $question->option4_image != "")
                                                <div class="col-md-6 mb-5">
                                                    <div class="show-value">
                                                        <input type="radio" id="opt{{$key+1}}" class="show-value select-ans" name="opt{{$key+1}}" onclick="checked_option('{{$total}}','{{$key+1}}','{{$question->id}}');" value="D"  {{($question->selected_answer == "D") ? 'checked' : ''}}>
                                                        <span class="select-ans">D</span>
                                                    </div>
                                                    <span class='question-option'>{!!  $question->option4_text ? $question->option4_text :'' !!}</span>
                                                    @if($question->option4_image != null || $question->option4_image != "")
                                                        <div class="question-img-select"><img src="{{asset('optionImage/'.$question->option4_image)}}" class='question-images' alt="Option4 Image"></div>                                                                
                                                    @endif
                                                </div>
                                            @endif

                                            <input type='hidden' name='QuestionType' id='QuestionType{{$key+1}}' value='obj'/>
                                            <input type='hidden' value='{{$key+1}}'/>
                                        </div>
                                        <div class="question-btn">   
                                            <span class='pull-right'>
                                                <button id='submit21' type='button' onclick="showNext1('{{$total}}','{{$key+1}}','{{$question->id}}');" class="{{ ($total === $key+1) ? 'qsetsshiny  btn btncolor': 'qsetsshiny  btn btncolor'}}">{{ ($total === $key+1) ? 'Save & Submit' : 'Next'}}</button>                                                
                                            </span>
                                            <!-- <span class='pull-left'>
                                                <input type='button' value='Marked for Review' class='qsetsshiny btn btncolor' onclick="markedReview('{{$total}}','{{$key+1}}','{{$question->id}}');" ;>
                                            </span> -->
                                            <span class='pull-left ms-2'>
                                                <input type='button' id="clear-response" style='{{($question->question_status == 1 || $question->question_status == 5) ? "" : "display:none"}} ' value='Clear Response' class='qsetsshiny  btn btnclear qid{{$question->id}} {{$question->question_status}}' onclick="resetoption('{{$total}}','{{$key+1}}','{{$question->id}}');" ;>
                                            </span>
                                        </div>                                               
                                    </div>
                                @endforeach                                        
                            @endif                                    
                            @php
                                $string_versionQid = implode(',', $QuestionDataidlist)
                            @endphp   
                        </form>                                
                    </div>
                    <div class="col-md-3 position-fixed end-0" >
                        <section class='sidebar' id="right-sidebar"> 
                            <div class="row instraction">
                                <div class="col-md-6">
                                    <a href="javascript:void(0)" data-toggle='modal' data-target='#myModalNorm1' title="Instruction"  class="btn-block instraction-popup"><i class="ri-information-2-line"></i> Instructions</a>
                                </div>
                                <div class="col-md-6 ps-0 text-right">
                                    <div id='timercontainer'>
                                        <div id="TimerRow" align=''>
                                            <div id="TimerLeft">
                                                <div id='quesHead'></div>
                                            </div>
                                            <div id="TimerRight">
                                                <div id='timer' class='timer' ></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>                                        
                            </div> 
                            <div class="attempt-panel">                            
                                <div class="attempt-grid">                            
                                    <!-- Answered -->
                                    <div class="attempt-item">
                                        <div class="attempt attempted"></div>
                                        <div class="attempt-content"><span>Answered</span></div>
                                    </div>
                                    <!-- Not Answered -->
                                    <div class="attempt-item">
                                        <div class="attempt not-attempted"></div>
                                        <div class="attempt-content"><span>Not Answered</span></div>
                                    </div>
                                    <!-- Marked For Review -->
                                    <!-- <div class="attempt-item">
                                        <div class="attempt to-be-reviewed"></div>
                                        <div class="attempt-content"><span>Marked For Review</span></div>
                                    </div> -->
                                    <!-- Not Visited -->
                                    <div class="attempt-item">
                                        <div class="attempt not-viewed"></div>
                                        <div class="attempt-content"><span>Not Visited</span></div>
                                    </div>
                                </div>                                
                                <div class="clearfix"></div>
                                <!-- <div class="attempt to-be-reviewed-evaluation">
                                    <span class="point"></span>
                                </div>
                                <div class="attempt-content" style="float:none;">
                                    <span>Answered & Marked for review (will be considered for evaluation)</span>
                                </div> -->
                            </div>
                            <div class="answer-sheet-header">Answer Sheet</div>                         
                            <div class="question-subpanel">
                                @if(isset($questions))
                                    @php 
                                        $questionsGet = [];
                                    @endphp 

                                    @foreach ($questions as $key => $question)
                                        @php 
                                            $questionsGet[]=  $question->id;
                                            $dQuestions = $key+1;

                                            switch($question->question_status) {
                                                case 1: $statusQst = 'attempted'; break;
                                                case 2: $statusQst = 'not-attempted'; break;
                                                case 3: $statusQst = 'to-be-reviewed'; break;
                                                case 4: $statusQst = 'btn-default'; break;
                                                case 5: $statusQst = 'to-be-reviewed-evaluation'; 
                                                break;
                                                default: $statusQst = 'btn-default'; 
                                            }                                            
                                        @endphp 
                                        <a class="{{ $question->question_status }} btn {{($statusQst == '') ? 'btn-default' :  $statusQst }}" id='marked{{$dQuestions}}' onclick="showhide({{$dQuestions}}); showTetsNotAttempt({{$dQuestions}})">{!! ($question->question_status == 5) ? '<span class="point"></span>' : '' !!} {{$dQuestions}}</a>
                                    @endforeach  
                                @endif 
                            </div>                                
                            <div class="instruction-panel">
                                @php    
                                    $string_version = implode(',', $questionsGet);
                                    // print_r($string_version);
                                @endphp
                                <!-- <button  class="success-btn" onclick='SubmitTestNew_post([{!!$string_version!!}] , )'>Submit</button> -->
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </section>
    </div>       

    <!-- instruction popup start -->
    <div class="modal fade" id="myModalNorm1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Genreal Instructions</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if(isset($instruction))
                        {!! $instruction->instruction_text !!}
                    @endif
                </div>
            </div>
        </div>
    </div>               
    <!-- instruction popup end -->
            
    <!-- Theme offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="myOffcanvas_post">
        <div class="border-bottom border-dashed"> 
           <div class="offcanvas-header">          
                @if(isset($image))
                    @if($image != '' || $image != 'null')
                        <img src="{{ $image }}" width="40" height="40" class="rounded-circle">
                    @endif
                @endif                                                    
                <span class="ms-2">
                    <h5 class="my-0"><b>Welcome</b> {{ Session::get('participant_data')->trainee_name }}</h5>
                    <h5 class="my-0"><b>ID</b>: {{ Session::get('participant_data')->participant_id }} | <b>Language</b>: {{isset($lang1)? $lang1->name:''}} </h5>
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>         
            </div> 

            <section class='sidebar'>   
                <div class="row instraction">
                    <div class="col">
                        <a href="javascript:void(0)" data-toggle='modal' data-target='#myModalNorm1' title="Instruction"  class="btn-block instraction-popup"><i class="ri-information-2-line"></i> Instructions</a>
                    </div>
                    <div class="col">
                        <div id='timercontainer'>
                            <div id="TimerRow" align=''>
                                <div id="TimerLeft">
                                    <div id='quesHead'></div>
                                </div>
                                <div id="TimerRight">
                                    <div id='timer' class="timer"></div>
                                </div>
                            </div>
                        </div>
                    </div>                                        
                </div> 
                <div class="attempt-panel">                            
                    <div class="attempt-grid">                            
                        <!-- Answered -->
                        <div class="attempt-item">
                            <div class="attempt attempted"></div>
                            <div class="attempt-content"><span>Answered</span></div>
                        </div>
                        <!-- Not Answered -->
                        <div class="attempt-item">
                            <div class="attempt not-attempted"></div>
                            <div class="attempt-content"><span>Not Answered</span></div>
                        </div>
                        <!-- Marked For Review -->
                        <div class="attempt-item">
                            <div class="attempt to-be-reviewed"></div>
                            <div class="attempt-content"><span>Marked For Review</span></div>
                        </div>
                        <!-- Not Visited -->
                        <div class="attempt-item">
                            <div class="attempt not-viewed"></div>
                            <div class="attempt-content"><span>Not Visited</span></div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="attempt to-be-reviewed-evaluation">
                        <span class="point"></span>
                    </div>
                    <div class="attempt-content" style="float:none;">
                        <span>Answered &amp; Marked for review (will be considered for evaluation)</span>
                    </div>
                </div>
                <div class="answer-sheet-header">Answer Sheet</div>

                <div class="question-panel">
                    <div class="question-subpanel">
                        @if(isset($questions))
                            @php 
                                $questionsGet = [];
                            @endphp 
                            @foreach ($questions as $key => $question)
                                @php 
                                    $questionsGet[]=  $question->id;
                                    $dQuestions = $key+1;

                                    switch($question->question_status) {
                                        case 1: $statusQst = 'attempted'; break;
                                        case 2: $statusQst = 'not-attempted'; break;
                                        case 3: $statusQst = 'to-be-reviewed'; break;
                                        case 4: $statusQst = 'btn-default'; break;
                                        case 5: $statusQst = 'to-be-reviewed-evaluation'; 
                                        break;
                                        default: $statusQst = 'btn-default'; 
                                    }                                              
                                @endphp 
                                <a class="btn {{($statusQst == '') ? 'btn-default' :  $statusQst }}" id='marked_off{{$dQuestions}}' onclick="showhide({{$dQuestions}}); showTetsNotAttempt({{$dQuestions}})" >{!! ($question->question_status == 5) ? '<span class="point"></span>' : '' !!} {{$dQuestions}}</a>
                            @endforeach                                        
                        @endif 
                    </div>                           
                    <div class="instruction-panel">
                        @php    
                            $string_version = implode(',', $questionsGet);
                        @endphp
                        <button  class="btn btn-success btn-block" onclick='SubmitTestNew_post([{!!$string_version!!}] , )'>Submit</button>
                    </div>
                </div>
            </section>
        </div>               
    </div> 
    <!-- Theme offcanvas End-->


    <script src="{{asset('js/showTey.js')}}"></script>
    <script src="{{asset('js/fastclick.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/test1.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/jquery.min.js')}}"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script type="text/javascript">
        window.history.forward();
        function noBack() {
            window.history.forward();
        }

        var nData = "<?php echo($string_versionQid); ?>";
        var trainindIdArray = nData.split(',');
        var qIdStr = trainindIdArray;
        // var qIdTimeStr = new Array(0,0,0);

        function showhide(src) {
            localStorage.removeItem("questionId");
            localStorage.setItem("questionId", src);
            var count = '<?php echo $total;?>';
            for (var i = 1; i <= count; i++) {
                if (i == src)
                    document.getElementById('answerLink' + i).style.display = "block";
                else
                    document.getElementById('answerLink' + i).style.display = "none";
            }
        }            
        function allQuestionsAttempted(totalQuestions) {
            for (let i = 1; i <= totalQuestions; i++) {
                if ($("input[name='opt" + i + "']:checked").length === 0) {
                    return false; // not attempted
                }
            }
            return true; // all attempted
        }
        function showNext1(totNoOfQues, quesNo, quesSeq) {   
            localStorage.removeItem("questionId");
            localStorage.setItem("questionId", quesSeq);  

            // var QuestionType = document.getElementById('QuestionType' + quesNo).value;
            //document.getElementById('answerLink' + quesNo).style.display = "none";
            var currentQ =  parseInt(quesNo);
            var nextQuestion =  currentQ+1;
            if(totNoOfQues >= nextQuestion) {
                document.getElementById('answerLink' + nextQuestion).style.display = "block";
            }else{
                // document.getElementById('answerLink' + quesNo).style.display = "none";
            }
            
            var QuestionType = $('#QuestionType'+quesNo).val();
            if (QuestionType != null && QuestionType == 'obj') {                     
                
                var selValue = $('input[name=opt'+quesNo+']:checked').val();
                if(selValue == "undefined" || selValue == null ) {
                    
                    $('#marked' + quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
                    $('#marked_off' + quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
                } else {
                    $('#marked' + quesNo).removeClass('btn btn-default').addClass('btn attempted');
                    $('#marked' + quesNo).removeClass('btn not-attempted').addClass('btn attempted');
                    $('#marked' + quesNo).removeClass('btn to-be-reviewed').addClass('btn attempted'); 
                    
                    $('#marked_off' + quesNo).removeClass('btn btn-default').addClass('btn attempted');
                    $('#marked_off' + quesNo).removeClass('btn not-attempted').addClass('btn attempted');
                    $('#marked_off' + quesNo).removeClass('btn to-be-reviewed').addClass('btn attempted');  
                    // $('#marked' + quesNo).removeClass('btn to-be-reviewed-evaluation').addClass('btn to-be-reviewed-evaluation');
                }                
               
                // if (currentQ == totNoOfQues) {                  
                //     /* post data of attempted  last Question*/

                //         var selectedAnswer = $("input[name='opt"+quesNo+"']:checked").val();
                //         var question = quesSeq;
                //         var partcipant = $("#user_participant_id").val();
                //         var classNameStatus = $('#marked'+quesNo).attr('class');
                        
                //         if (typeof selectedAnswer === 'undefined' && $('#marked' + quesNo).hasClass('not-attempted')) {
                //             var qstatus = 2; // Not Attempted
                //         } else if ($('#marked' + quesNo).hasClass('attempted') && !$('#marked' + quesNo).hasClass('to-be-reviewed-evaluation')) {
                //             var qstatus = 1; // Attempted
                //         } else if ($('#marked' + quesNo).hasClass('to-be-reviewed') && !$('#marked' + quesNo).hasClass('attempted')) {
                //             var qstatus = 3; // Marked for Review
                //         } else if ($('#marked' + quesNo).hasClass('to-be-reviewed-evaluation')) {
                //             var qstatus = 5; // Answered & Marked for Review
                //         } else {
                //             var qstatus = 4; // Default
                //         }

                //         swal({
                //             title: "Are you sure you want to submit Online Assessment?",
                //             icon: "warning",
                //             type: "warning",
                //             buttons: ["Cancel","Yes!"],
                //             confirmButtonColor: '#3085d6',
                //             cancelButtonColor: '#d33',
                //             confirmButtonText: 'Yes, exit it!'
                //         }).then((willDelete) => {
                //             if (!willDelete) {
                //                 // ✅ Cancel → stay on last question (DO NOTHING)
                //                 return;
                //             }
                //             document.getElementById('answerLink' + quesNo).style.display = "none";
                //             $.ajaxSetup({
                //                 headers:{'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')}
                //             });
                //             $.ajax({ 
                //                 method: 'POST',
                //                 dataType: 'json',                        
                //                 data: {
                //                     'user_participant_id': partcipant,
                //                     'question_id': question, 
                //                     'answer_id': selectedAnswer, 
                //                     'question_status' : qstatus,
                //                     _token: "{{ csrf_token() }}",
                //                 },
                //                 url:"{{URL::to('post_assessment_save')}}",
                //                 success:function(data){                                       
                //                     if (data.message == "You have completed the training module") {   
                //                         localStorage.removeItem("questionId");
                //                         window.location.href = "https://trainingassessment.karamportals.com/feedback-form";                                            
                //                     }
                //                 }                          
                //             });
                //         });  

                //     /* end code last question post */   

                // } 
                if (currentQ == totNoOfQues) {
                    // ❌ FIRST CHECK → ALL QUESTIONS ATTEMPTED OR NOT
                    if (!allQuestionsAttempted(totNoOfQues)) {
                        swal({
                            title: "Incomplete Assessment",
                            text: "Please attempt all questions before submitting.",
                            icon: "warning",
                            button: "OK"
                        });
                        return; // ⛔ STOP HERE
                    }

                    // ✅ ALL QUESTIONS ATTEMPTED → CONFIRM SUBMIT
                    var selectedAnswer = $("input[name='opt"+quesNo+"']:checked").val();
                    var question = quesSeq;
                    var partcipant = $("#user_participant_id").val();

                    swal({
                        title: "Are you sure you want to submit Online Assessment?",
                        icon: "warning",
                        buttons: ["Cancel", "Yes"]
                    }).then((willSubmit) => {

                        if (!willSubmit) return;

                        document.getElementById('answerLink' + quesNo).style.display = "none";

                        $.ajaxSetup({
                            headers:{'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')}
                        });

                        $.ajax({
                            method: 'POST',
                            dataType: 'json',
                            data: {
                                user_participant_id: partcipant,
                                question_id: question,
                                answer_id: selectedAnswer,
                                question_status: 1, // Attempted
                                _token: "{{ csrf_token() }}",
                            },
                            url:"{{URL::to('post_assessment_save')}}",
                            success:function(data){
                                localStorage.removeItem("questionId");

                                if (data.message === "You have completed the training module") {
                                    window.location.href =
                                    "https://trainingassessment.karamportals.com/feedback-form";
                                }
                            }
                        });
                    });

                }

                else {  
                                        
                    var classNameStatus = $('#marked'+quesNo).attr('class');                        
                    // submit attempt answer                                               
                    // document.getElementById('answerLink' + quesSeq).style.display = 'none';
                    // document.getElementById('answerLink' + (parseInt(quesSeq) + 1)).style.display = 'block';                

                    /* post data of attempted */
                    var selectedAnswer = $("input[name='opt"+quesNo+"']:checked").val();
                    var question = quesSeq;
                    var partcipant = $("#user_participant_id").val();
                    
                    if(typeof selectedAnswer === 'undefined' && classNameStatus == "btn not-attempted" ){                          
                        var qstatus = 2;
                    }else if(classNameStatus == "attempted btn" ){                            
                        var qstatus = 1;
                    }else if(classNameStatus == "to-be-reviewed btn not-attempted"){                           
                        var qstatus = 3;
                    }else if(classNameStatus == "attempted to-be-reviewed-evaluation btn"){                            
                        var qstatus = 5;
                    }else{
                        var qstatus = 4;
                    }
                    document.getElementById('answerLink' + quesNo).style.display = "none";
                    $.ajaxSetup({
                        headers:{'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')}
                    });
                    $.ajax({ 
                        method: 'POST',
                        dataType: 'json',                        
                        data: {
                            'user_participant_id': partcipant, 
                            'question_id': question, 
                            'answer_id': selectedAnswer,
                            'question_status' : qstatus,
                            _token: "{{ csrf_token() }}",
                        },
                        url:"{{URL::to('post_assessment_save')}}",
                        success:function(data){
                            //console.log(data);
                            var qId = data.q_id;
                            if(data.q_status == 1 || data.q_status == 5){                                           
                                $('.qid'+qId).css("display", "");
                            }                                 
                            // $("#success").html(data);
                        }                        
                    });
                    /* post data of attempted  end*/
                }
                
            } else {
                var obj = document.getElementsByName('opt' + quesNo);
                var flag = 0;
                var j = 0;
                var ansStr = '';
                while (flag == 0 && j < obj.length) {
                    if (obj[j].checked) {
                        flag = 1;
                        break;
                    }
                    j++;
                }
                if (flag == 1) {
                    $('#marked' + quesNo).removeClass('btn btn-default').addClass('btn attempted');
                    $('#marked' + quesNo).removeClass('btn not-attempted').addClass('btn attempted');
                    $('#marked' + quesNo).removeClass('btn to-be-reviewed').addClass('btn attempted');
                    $('#marked' + quesNo).removeClass('btn to-be-reviewed-evaluation').addClass('btn to-be-reviewed-evaluation');

                    $('#marked_off' + quesNo).removeClass('btn btn-default').addClass('btn attempted');
                    $('#marked_off' + quesNo).removeClass('btn not-attempted').addClass('btn attempted');
                    $('#marked_off' + quesNo).removeClass('btn to-be-reviewed').addClass('btn attempted');
                    $('#marked_off' + quesNo).removeClass('btn to-be-reviewed-evaluation').addClass('btn to-be-reviewed-evaluation');
                    if (quesSeq > parseInt(totNoOfQues) - 1) {
                        // document.getElementById('answerLink' + quesSeq).style.display = 'block';
                    } else {
                        // document.getElementById('answerLink' + quesSeq).style.display = 'none';
                        // document.getElementById('answerLink' + (parseInt(quesSeq) + 1)).style.display = 'block';
                    }
                } else {
                    $('#marked' + quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
                    $('#marked_off' + quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
                    if (quesSeq > parseInt(totNoOfQues) - 1) {
                        // document.getElementById('answerLink' + quesSeq).style.display = 'block';
                    } else {
                        // document.getElementById('answerLink' + quesSeq).style.display = 'none';
                        // document.getElementById('answerLink' + (parseInt(quesSeq) + 1)).style.display = 'block';
                    }
                }
            }
        }

        function updateTime() {
            timeUpdate = 'YES';
        }             

        $(document).ready(function () {
            // Disable F5 key
            // $(document).on("keydown", function (e) {
            //     if (e.key === "F5" || (e.ctrlKey && e.key === "r")) {
            //         e.preventDefault(); // Prevent refresh
            //         alert("Page refresh is disabled!");
            //     }
            // });

            // // Disable right-click and context menu
            // $(document).on("contextmenu", function (e) {
            //     e.preventDefault();
            // });

            // Prevent refresh using Ctrl+R
            // $(document).on("keydown", function (e) {
            //     if ((e.ctrlKey && e.key === "R") || (e.ctrlKey && e.key === "r")) {
            //         e.preventDefault();
            //         alert("Page refresh is disabled!");
            //     }
            // });
        }); 

        function resetoption(totNoOfQues,quesNo,quesSeq){
            localStorage.removeItem("questionId");
            localStorage.setItem("questionId", quesSeq);

            var partcipant = $("#user_participant_id").val();
            //console.log(partcipant);
            var obj = document.getElementsByName("opt"+quesNo);
            var flag = 0;
            var j=0;
            var ansStr='';                
            
            var QuestionType=document.getElementById("QuestionType"+quesNo).value;
        
            if(QuestionType!=null && QuestionType=="obj"){                                      
                $("#opt"+quesNo).prop('checked', false);
                $("#marked"+quesNo).removeClass('attempted to-be-reviewed-evaluation btn').addClass('btn not-attempted');
                $("#marked_off"+quesNo).removeClass('attempted to-be-reviewed-evaluation btn').addClass('btn not-attempted');
                $.ajaxSetup({
                    headers:{'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')}
                });
                $.ajax({ 
                    method: 'POST',
                    dataType: 'json',                        
                    data: {
                        'user_participant_id': partcipant, 
                        'question_id': quesNo, 
                        'answer_id': 'NULL',
                        'question_status' : 2,
                        _token: "{{ csrf_token() }}",
                    },
                    url:"{{URL::to('post_assessment_save')}}",
                    success:function(data){
                        //console.log(data);
                        location.reload(true);    
                    }                        
                });                        
            }            
        }

        /* submit test without compelte */ 
        function SubmitTestNew_post(ids) {           
            event.preventDefault();
            swal({
                title: "Are you sure you want to exit Online Assessment?",
                // text: "If you delete this, it will be gone forever.",
                icon: "warning",
                type: "warning",
                buttons: ["Cancel","Yes!"],
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, exit it!'
            }).then((willDelete) => {
                if (willDelete) {
                    var partcipant = $("#user_participant_id").val();   
                    $.ajaxSetup({
                        headers:{'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')}
                    });
                    $.ajax({ 
                        method: 'POST',
                        dataType: 'json',                        
                        data: {
                            'user_participant_id': partcipant,
                            'question_id': ids,
                            _token: "{{ csrf_token() }}",
                        },
                        url:"{{ route('quiz.quit_post') }}",
                        success:function(response){                            
                            if (response.status === 'success') {
                                // Redirect to the returned URL
                                window.location.href = response.redirect_url;
                            }
                        }                          
                    }); 
                }else{
                    //console.log('test 12345678');

                }
            });                       
        }

        function showTetsNotAttempt(quesNo) {
            var options = document.getElementsByName("opt"+quesNo);
            var attempted = false;
            for (var i = 0; i < options.length; i++) {
                if (options[i].checked) {
                    attempted = true;
                    break;
                }
            }
            if (!attempted) {
                $("#marked" + quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
                $("#marked_off" + quesNo) .removeClass('btn btn-default').addClass('btn not-attempted');
            } 
        }

        // Mark question as attempted/not attempted
        function checked_option(totNoOfQues, quesNo, quesSeq) {
            const selected = $(`input[name='opt${quesNo}']:checked`).val();
            if (selected) {
                $('#marked' + quesNo).removeClass('not-attempted to-be-reviewed to-be-reviewed-evaluation').addClass('btn attempted');
                $('#marked_off' + quesNo).removeClass('not-attempted to-be-reviewed to-be-reviewed-evaluation').addClass('btn attempted');
            } else {
                $('#marked' + quesNo).removeClass('attempted to-be-reviewed to-be-reviewed-evaluation').addClass('btn not-attempted');
                $('#marked_off' + quesNo).removeClass('attempted to-be-reviewed to-be-reviewed-evaluation').addClass('btn not-attempted');
            }
        }

        // Mark question for review
        function markedReview(totNoOfQues, quesNo, quesSeq) {
            const selected = $(`input[name='opt${quesNo}']:checked`).val();
            if (selected) {
                $('#marked'+quesNo).removeClass().addClass('btn attempted to-be-reviewed-evaluation').prepend('<span class="point"></span>');
                $('#marked_off'+quesNo).removeClass().addClass('btn attempted to-be-reviewed-evaluation').prepend('<span class="point"></span>');
            } else {
                $('#marked' + quesNo).removeClass().addClass('btn to-be-reviewed');
                $('#marked_off' + quesNo).removeClass().addClass('btn to-be-reviewed');
            }
        }
        // (function () {
            // Disable Right Click
            // document.addEventListener("contextmenu", function (e) {
            //     e.preventDefault();
            // });

            // // Disable Back Button
            // history.pushState(null, null, location.href);
            // window.onpopstate = function () {
            //     history.pushState(null, null, location.href);
            // };

            // Disable Copy / Paste
            // document.addEventListener('copy', function (e) {
            //     e.preventDefault();
            //     alert('Copying is disabled');
            // });
            // document.addEventListener('paste', function (e) {
            //     e.preventDefault();
            //     alert('Pasting is disabled');
            // });
            // document.addEventListener('cut', function (e) {
            //     e.preventDefault();
            //     alert('Cutting is disabled');
            // });

            // Disable All Keyboard Shortcuts for Dev Tools, Refresh, etc.
            // document.addEventListener("keydown", function (e) {
            //     // Keys to block
            //     if (
            //         e.key === "F12" ||                                   // Dev Tools
            //         (e.ctrlKey && e.shiftKey && ["I","J","C"].includes(e.key.toUpperCase())) || // Ctrl+Shift+I/J/C
            //         (e.ctrlKey && ["U","S","A","C","V","X"].includes(e.key.toUpperCase())) ||   // Ctrl+U/S/A/C/V/X
            //         e.key === "F5" ||                                   // Refresh
            //         (e.ctrlKey && e.key.toLowerCase() === "r")          // Ctrl+R
            //     ) {
            //         e.preventDefault();
            //         alert("This action is disabled.");
            //     }
            // });

            // Warn before leaving
            // window.onbeforeunload = function (e) {
            //     e.preventDefault();
            //     e.returnValue = "Are you sure you want to leave? Your progress may be lost.";
            // };

        // })();
        // (function () {
        //     /* ---- Disable Right Click ---- */
        //     document.addEventListener("contextmenu", e => e.preventDefault());

        //     /* ---- Disable Back Button ---- */
        //     history.pushState(null, "", location.href);
        //     window.addEventListener("popstate", () => {
        //         history.pushState(null, "", location.href);
        //     });
            
        //     /* ---- Disable Copy / Paste / Cut ---- */
        //     ["copy", "paste", "cut"].forEach(evt =>
        //         document.addEventListener(evt, e => {
        //             e.preventDefault();
        //         })
        //     );

        //     /* ---- Disable DevTools & Shortcut Keys ---- */
        //     document.addEventListener("keydown", e => {
        //         const key = e.key.toUpperCase();
        //         // Blocked combos
        //         const blockedCtrl = ["U", "S", "A", "C", "V", "X", "R"];
        //         const blockedCtrlShift = ["I", "J", "C"];
        //         if (
        //             key === "F12" ||          // DevTools
        //             key === "F5"  ||          // Refresh
        //             (e.ctrlKey && blockedCtrl.includes(key)) ||
        //             (e.ctrlKey && e.shiftKey && blockedCtrlShift.includes(key))
        //         ) {
        //             e.preventDefault();
        //         }
        //     });
            
        //     /* ---- Warn Before Leaving ---- */
        //     window.onbeforeunload = function (e) {
        //         e.preventDefault();
        //         e.returnValue = "Are you sure you want to leave? Your progress may be lost."; // Required for Chrome
        //     };

        // })();
    </script>
@endsection
@section('scripts')  

@if($exam)
<script>
    var endTime = new Date("{{ $exam->end_time }}").getTime();
    var now = new Date().getTime();
    var distance = endTime - now;
    var liftimeData = Math.floor((distance % (1000 * 60 * 60)) / (1000));
    var ltime = liftimeData;
    var preltime = 0;
    var latmpt = 0;

    function startClock() {
        var userId = 0;
        ltime--;
        preltime--;
        var seconds = 0;
        var minutes = 0;
        if (ltime / 60 < 10) {
            minutes = ('0' + parseInt(ltime / 60, 10));
        } else {
            minutes = ('' + parseInt(ltime / 60, 10));
        }
        if (ltime % 60 < 10) {
            seconds = ('0' + parseInt(ltime % 60, 10));
        } else {
            seconds = ('' + parseInt(ltime % 60, 10));
        }
        // $('#timer').html('');
        // $('#timer').html('<B>Time Left: ' + minutes + ':' + seconds + '');

        $('.timer').html(
            '<b style="color:#000;">Time Left: </b>' +
            '<span style="color: #f0303d;font-weight: bold;">' + minutes + ':' + seconds + '</span>'
        );

        

        if (minutes == 0 && seconds == 0) {
            if (userId > 0) {
                SubmitTestTimmer();
            } else {
                alert('your time has been left');
                $('#submit10').trigger('click');                    
                var partcipant = $("#user_participant_id").val();                        
                var substr = nData.split(',');
                var i;
                for (i = 0; i < substr.length; ++i) {                           
                    $.ajaxSetup({
                        headers:{'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')}
                    });
                    $.ajax({ 
                        method: 'POST',
                        dataType: 'json',                        
                        data: {
                            'user_participant_id': partcipant, 
                            'question_status' : 4,
                            'question_id': substr[i], 
                            _token: "{{ csrf_token() }}",
                        },
                        url:"{{URL::to('post_assessment_save')}}",
                        success:function(data){
                            //console.log('NArendra SInghjjjj');
                            if (data.message == "Answer saved") {                                            
                                window.location.href = "https://trainingassessment.karamportals.com/feedback-form";                                            
                            }
                        }                        
                    });
                }
            }
            return;
        } else {
            setTimeout('startClock()', 1000);
        }
    }   
</script>
@endif

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let count = {{ $total }};   
        let questionId = localStorage.getItem("questionId");
        let j = (questionId !== null) ? Number(questionId) : 1;

        //console.log('Selected Question: ' + j);

        // Loop from 1 to count so that ALL get updated
        for (let i = 1; i <= count; i++) {
            const link = document.getElementById('answerLink' + i);
            if (!link) continue;

            link.style.display = (i === j) ? 'block' : 'none';
        }
    });

    $(document).ready(function () {

        let questionId = localStorage.getItem("questionId");
        let j = (questionId !== null) ? Number(questionId) : 1;

        let currentQuestion = j;
        const totalQuestions = $(".question").length;

        function showQuestion(index) {
            $(".question").hide();
            $("#question-" + index).show();
        }

        $("#nextBtn").click(function () {
            if (currentQuestion < totalQuestions) {
            currentQuestion++;
            showQuestion(currentQuestion);
            }
        });
        $("#prevBtn").click(function () {
            if (currentQuestion > 1) {
            currentQuestion--;
            showQuestion(currentQuestion);
            }
        });

        showQuestion(currentQuestion);
    });
</script>
@endsection
