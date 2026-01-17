<script>
    function checkUserProfile() {
        $.post('https://www.careerlauncher.com/cat-mba/freecatmock/take-test/ChkUserProfilePic.jsp', function(data) {
            if (data.indexOf('failure') != -1) {} else {
                $('#responseDiv').html(data);
            }
        });
    }
</script>
<script>
    var activeUser = 0;
    function checkUser() {
        $.ajax({
            url: 'https://www.careerlauncher.com/cat-mba/freecatmock/take-test/ChkUserLogin.jsp',
            success: function(result) {
                if (result.indexOf('failure') != -1) {
                    $('#errorSpan').html("<label style='color:red; font-size:12px;'>oops.. Wrong Login Credential !!!</label>");
                } else {
                    activeUser = 'ACTIVE';
                    document.getElementById('submit11').style.display = 'block';
                    document.getElementById('submit10').style.display = 'none';
                    document.getElementById('submit21').style.display = 'block';
                    document.getElementById('submit20').style.display = 'none';
                }
            }
        });
    }
</script>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Online Assessment</title>
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <link rel="shortcut icon" href="{{asset('assets/images/favicon-karam.ico')}}">
        <link rel="stylesheet" href="{{asset('css/ionicons.min.css')}}">
        <link rel="stylesheet" href="{{asset('css/style.css')}}">
        <link rel="stylesheet" href="{{asset('css/skins/skins.min.css')}}">
        <link rel="stylesheet" href="{{asset('css/blue.css')}}">
        <script type="text/javascript" src="{{asset('js/cl_functions.js')}}"></script>
        <script type="text/javascript" src="{{asset('js/jquery.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('js/bootstrap.min.js')}}"></script>
        <link href="{{asset('css/font-awesome.min.css')}}" rel="stylesheet" type="text/css">
        <link href="{{asset('css/bootstrap.css')}}" rel="stylesheet" type="text/css">
        <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet" type="text/css">
        <!-- <script type="text/javascript" src="{{asset('js/keyEventFunctions.js')}}"></script> -->
        <script type="text/javascript" src="{{asset('js/cal.js')}}"></script>
        <style>
            .u-unbold b {
                font-weight: normal !important;
            }

            .nav-tabs>li.active a, .nav-tabs>li.active a:focus, .nav-tabs>li.active a:hover {
                color: #555;
                cursor: default;
                background-color: #fff;
                border: 1px solid #ddd;
                border-bottom-color: transparent;
                padding: 7px 14px;
            }

            .nav-tabs li a {
                padding: 7px 14px;
            }

            #alertDiv {
                width: 400px;
                /* For centering it on the screen */
                height: 150px;
                /* The height of the login box */
                position: absolute;
                top: 200px;
                left: 300px;
                padding: 70px;
                background-color: #4D8CCA;
                /* Login Box background color. */
                color: #ffffff;
                font-weight: bold;
                font-size: 16px;
                border: solid #000000 2px;
                /* Makes a black border around the login box */
                z-index: 999;
                /* Makes it on top of everything else */
                font-family: arial;
                /* Sets the font */
                display: none;
                /* Makes it hidden at first. Very Important.*/
            }

            .red {
                color: red;
                font-size: 8pt;
            }

            .blue {
                color: blue;
                font-size: 8pt;
            }

            .show_overlay {
                font-size: 12pt;
                display: block;
                top: 80;
                left: 60%;
                width: 200;
                height: 30;
                z-index: 1001;
                -moz-opacity: 0.8;
                opacity: .80;
                filter: alpha(opacity=80);
            }

            .black_overlay {
                font-size: 8pt;
                display: none;
                position: absolute;
                top: 0%;
                left: 51%;
                width: 220;
                height: 150;
                /*background-color: black;*/
                z-index: 1001;
                -moz-opacity: 0.8;
                opacity: .80;
                filter: alpha(opacity=80);
            }

            .butBG {
                min-width: 60px;
                max-width: 400px;
                padding-left: 10px;
                padding-right: 10px;
                height: 26px;
                line-height: 20px;
                text-align: center;
                color: #FFFFFF;
                background: url(images/buttonbg1.jpg) repeat-x;
                border-left: #fbcfa5 solid 2px;
                border-right: #fbcfa5 solid 2px;
                border-center: #fbcfa5 solid 1px;
                font-family: Verdana, Arial, Helvetica, sans-serif;
                font-weight: bold;
            }

            .butMBG {
                min-width: 60px;
                max-width: 400px;
                padding-left: 10px;
                padding-right: 10px;
                height: 26px;
                line-height: 20px;
                text-align: center;
                color: #FF0000;
                background: url(images/buttonbg1.jpg) repeat-x;
                border-left: #fbcfa5 solid 2px;
                border-right: #fbcfa5 solid 2px;
                border-center: #fbcfa5 solid 1px;
                font-family: Verdana, Arial, Helvetica, sans-serif;
                font-weight: bold;
            }

            .butBGlight {
                min-width: 60px;
                max-width: 400px;
                padding-left: 10px;
                padding-right: 10px;
                height: 26px;
                line-height: 20px;
                text-align: center;
                color: #FFFFFF;
                background: url(images/buttonbgLight1.jpg) repeat-x;
                border-left: #f6e2bf solid 2px;
                border-right: #f6e2bf solid 2px;
                border-center: #f6e2bf solid 1px;
                text-decoration: none;
                font-family: Verdana, Arial, Helvetica, sans-serif;
                font-weight: bold;
            }

            #secDiv {
                border-radius: 5px 5px;
                -moz-border-radius: 5px;
                -webkit-border-radius: 5px;
                box-shadow: 5px 5px 5px rgba(0, 0, 0, 0.1);
                -webkit-box-shadow: 5px 5px rgba(0, 0, 0, 0.1);
                -moz-box-shadow: 5px 5px rgba(0, 0, 0, 0.1);
                font-family: Calibri, Tahoma, Geneva, sans-serif;
                position: absolute;
                left: 1em;
                top: 2em;
                z-index: 99;
                font-size: 13px;
                margin-left: 0;
                width: 350px;
                padding: 0.5em 0.8em 0.8em 2em;
                background: #9FDAEE;
                border: 1px solid #2BB0D7;
                vertical-align: text-top;
            }
        </style>
        <style>
            body.modal-open div.modal-backdrop {
                z-index: 0;
            }

            <style>ul.arrow {
                padding-left: 0px;
            }

            ul.arrow li {
                background: url(/images/arrow-new.png)no-repeat 5px 5px;
                list-style: none;
                font-size: 13px;
                line-height: 14px;
                padding: 0px 0 0px 20px;
            }

            h4 {
                font-size: 16px;
            }

            .form-group {
                padding: 10px;
            }

            .bs-bread {
                margin-top: 20px;
                box-shadow: 0px 1px 2px 0px rgba(0,0,0,0.2), 0px 0px 1px 0px rgba(0,0,0,0.2);
            }

            .custom_block .row {
                margin: 10px 0px;
            }

            .custom_block .btn-xs, .custom_block .btn-group-xs > .btn {
                font-size: 16px;
                font-weight: bold;
                width: 42px;
                height: 30px;
            }

            .custom_block {
                border-radius: 4px;
                box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2), 0 0 1px 0 rgba(0, 0, 0, 0.2) !important;
                background-color: #FFFFFF !important;
                margin-bottom: 30px;
                padding: 10px;
            }

            .custom_block h2 {
                font-size: 19px;
                color: #318cd3;
                font-weight: 300;
                margin: 0;
                padding-bottom: 5px;
            }

            .custom_block {
                font-size: 14px;
                line-height: 28px;
                overflow: hidden;
                margin: 30px 0;
            }

            .custom_block h3 {
                font-size: 18px;
                font-weight: bold;
                height: 38px;
                line-height: 34px;
                margin: 10px 0 5px 0;
                color: #125E98;
                padding: 0 0 0 0;
                border-bottom: 1px solid #eee;
            }

            .custom_block .show-grid h3 {
                border: 1px solid #e7e7e7;
                font-size: 15px;
                font-weight: normal;
                height: 38px;
                color: #000;
                line-height: 34px;
                margin: 12px 0 15px;
                padding: 0 0 0 4px;
            }

            a.btn-default {
                color: #000 !important;
                padding: 8px 15px;
            }

            .question-subpanel {
                margin-bottom: 10px;
                margin-left: 10px;
            }

            .question-subpanel a.btn-default {
                margin-right: 5px;
            }

            .question-subpanel a.btn-default:last-of-type {
                margin-right: 0px;
            }

            .answer_block {
                display: none;
            }

            .answer_block#answerLink1 {
                display: block;
            }

            .attempt-panel {
                margin-top: 30px;
            }

            .attempt {
                width: 20px;
                height: 20px;
                margin: 3px 10px 10px;
                border: none;
                color: #fff;
                float: left;
            }

            .attempt-content {
                float: left;
                padding-top: 2px;
            }

            .attempt-content span {
                color: #fff;
                font-size: 16px;
            }

            .attempted {
                background-color: #55a417;
                color: #fff !important;
                padding: 8px 15px;
            }

            .not-attempted {
                background-color: #ff0000;
                color: #fff !important;
                padding: 8px 15px;
            }

            .to-be-reviewed {
                background-color: #f47b04;
                color: #fff !important;
                padding: 8px 15px;
            }

            .to-be-reviewed {
                background-color: #f47b04;
            }

            .not-viewed {
                background-color: #fff;
                padding: 8px 15px;
            }

            .instruction-panel {
                margin-top: 30px;
                padding-left: 10px;
                padding-right: 10px;
            }

            .answer-block-radio input[type=checkbox], .answer-block-radio input[type=radio] {
                margin-top: 9px;
            }

            .wrapper {
                position: static;
            }
        </style>
        <script type="text/javascript">
            window.history.forward();
            function noBack() {
                window.history.forward();
            }
        </script>
        <script type="text/javascript">
            function showhide(src) {
                var count = '6';
                for (var i = 1; i <= count; i++) {
                    if (i == src)
                        document.getElementById('answerLink' + i).style.display = "block";
                    else
                        document.getElementById('answerLink' + i).style.display = "none";
                }
            }
        </script>
        <style>
            .show_overlay {
                text-align: left;
            }

            @media only screen and (min-width: 768px) {
                .show_overlay {
                    text-align:right;
                }
            }
        </style>
        <script>
            var ltime = '600';
            var preltime = 0;
            var latmpt = 0;
            function showNext(totNoOfQues, quesNo, quesSeq) {
                var QuestionType = document.getElementById('QuestionType' + quesNo).value;
                if (QuestionType != null && QuestionType == 'sub') {
                    if (document.getElementById('ans' + quesNo).value == null || document.getElementById('ans' + quesNo).value == '') {
                        $('#marked' + quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
                    } else {
                        $('#marked' + quesNo).removeClass('btn btn-default').addClass('btn attempted');
                        $('#marked' + quesNo).removeClass('btn not-attempted').addClass('btn attempted');
                        $('#marked' + quesNo).removeClass('btn to-be-reviewed').addClass('btn attempted');
                    }
                    if (quesSeq > parseInt(totNoOfQues) - 1) {
                        document.getElementById('answerLink' + quesSeq).style.display = 'block';
                    } else {
                        document.getElementById('answerLink' + quesSeq).style.display = 'none';
                        document.getElementById('answerLink' + (parseInt(quesSeq) + 1)).style.display = 'block';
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
                        if (quesSeq > parseInt(totNoOfQues) - 1) {
                            document.getElementById('answerLink' + quesSeq).style.display = 'block';
                        } else {
                            document.getElementById('answerLink' + quesSeq).style.display = 'none';
                            document.getElementById('answerLink' + (parseInt(quesSeq) + 1)).style.display = 'block';
                        }
                    } else {
                        $('#marked' + quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
                        if (quesSeq > parseInt(totNoOfQues) - 1) {
                            document.getElementById('answerLink' + quesSeq).style.display = 'block';
                        } else {
                            document.getElementById('answerLink' + quesSeq).style.display = 'none';
                            document.getElementById('answerLink' + (parseInt(quesSeq) + 1)).style.display = 'block';
                        }
                    }
                }
            }
            function updateTime() {
                timeUpdate = 'YES';
            }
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
                document.getElementById('timer').innerHTML = '';
                document.getElementById('timer').innerHTML = '<B>Time Left: ' + minutes + ':' + seconds + '';
                if (minutes == 0 && seconds == 0) {
                    if (userId > 0 || activeUser == 'ACTIVE') {
                        SubmitTestTimmer();
                    } else {
                        $('#submit10').trigger('click');
                    }
                    return;
                } else {
                    setTimeout('startClock()', 1000);
                }
            }
        </script>
        <script type="text/javascript" src="{{asset('js/test1.js')}}"></script>
    </head>
    <body class='hold-transition skin-blue sidebar-mini' onLoad='updateTime();startClock();'>
        <div class="wrapper">
            <header class="main-header">
                <a href="/" class="logo">
                    <span class="logo-mini">
                        <b><img src="{{asset('assets/images/logo.png')}}"></b>
                    </span>
                    <b>
                        <img src="{{asset('assets/images/logo-dark.png')}}">
                    </b>
                </a>
                <nav class="navbar navbar-static-top">
                    <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
                        <span class="sr-only">Toggle navigation</span>
                    </a>
                </nav>
            </header>
            <aside class='main-sidebar'>
                <section class='sidebar'>
                    <div id='responseDiv'>
                        <div class='user-panel'>
                            <div class='pull-left image'>
                                <img src="{{asset('assets/images/users/profile.jpg')}}" class='img-circle' alt='User Image'>
                            </div>
                            <div class='pull-left info'>
                                <p>Dear Student</p>
                            </div>
                        </div>
                    </div>
                    <ul class="sidebar-menu">
                        <li class="header">Question Panel</li>
                    </ul>
                    <div class="question-panel">
                        <div class="question-subpanel">
                            <a class="btn btn-default" id='marked638272' onclick="showhide(1);showTetsNotAttempt(638272)">01</a>
                            <a class="btn btn-default" id='marked638273' onclick="showhide(2);showTetsNotAttempt(638273)">02</a>
                            <a class="btn btn-default" id='marked638274' onclick="showhide(3);showTetsNotAttempt(638274)">03</a>
                            <a class="btn btn-default" id='marked638275' onclick="showhide(4);showTetsNotAttempt(638275)">04</a>
                        </div>
                        <div class='question-subpanel'>
                            <a class="btn btn-default" id='marked638276' onclick="showhide(5);showTetsNotAttempt(638276)">05</a>
                            <a class="btn btn-default" id='marked638277' onclick="showhide(6);showTetsNotAttempt(638277)">06</a>
                        </div>
                        <div class="attempt-panel">
                            <div class="attempt attempted"></div>
                            <div class="attempt-content">
                                <span>AttemptedAttempted</span>
                            </div>
                            <div class="clearfix"></div>
                            <div class="attempt not-attempted"></div>
                            <div class="attempt-content">
                                <span>Not Attempted</span>
                            </div>
                            <div class="clearfix"></div>
                            <div class="attempt to-be-reviewed"></div>
                            <div class="attempt-content">
                                <span>To be Reviewed</span>
                            </div>
                            <div class="clearfix"></div>
                            <div class="attempt not-viewed"></div>
                            <div class="attempt-content">
                                <span>Not Viewed yet</span>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="instruction-panel">
                            <a href="javascript:void(0)" title="Instruction" onclick="javascript: OpenWindow('/cat-mba/freecatmock/take-test/TestInstr.jsp?qset=G4vCxt%2FEvAI%3D&tN=Number System_L1_test 1','loc','800','600')" class="btn btn-default btn-block">Instructions</a>
                            <a href="#" onClick="OpenWindow('QuestionPaper.jsp?qsetId=772971','popup_win','600','600')" class="btn btn-default btn-block">Questions</a>
                            <button id='submit10' type='button' class="btn btn-default btn-block" data-backdrop='static' data-toggle='modal' data-target='#myModalNorm'>Submit</button>
                            <button style='display:none' id='submit11' class="btn btn-default btn-block" onclick='SubmitTestNew()' hidden='hidden'>Submit</button>
                        </div>
                    </div>
                </section>
            </aside>
            <div class="content-wrapper">
                <section class="content-header">
                    <div class="col-xs-12 col-sm-7">
                    <!-- <h3>Dear Student</h3> -->
                    </div>
                    
                    <div class="col-xs-6 col-sm-2" style="padding-top:20px;">
                        <div id='timercontainer'>
                            <div id="TimerRow" align=''>
                                <div id="TimerLeft">
                                    <div id='quesHead'></div>
                                </div>
                                <div id="TimerRight">
                                    <div id='timer' style='float:right;'>
                                        <FONT COLOR=#00000>
                                            Getting timer...<hr>
                                        </font>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </section>
                <section>
                    <div class="container">
                        <div class="row">
                            <div class="col-md-11">
                                <div class="bs-bread">
                                    <ul class="breadcrumb">
                                        <li>
                                            <a href=''>
                                                <i class="fa fa-home fa-fw"></i>
                                                Home
                                            </a>
                                        </li>
                                        <li class="active" id="test_couse_title">Number System_L1_test 1</li>
                                    </ul>
                                </div>
                                <form name='qpaper' id='qpaperId' method='post'>
                                    @foreach($questions as $question)
                                        <div class='custom_block answer_block' id='answerLink{{$question->id}}'>
                                            <h1 style='font-size:24px; margin-top:0px;'>Multiple Choice Type Question</h1>
                                            <h3>Question No: {{$question->id}}</h3>
                                            <p></p>
                                            <p><b> {{ $question->question_text }} </b></p>
                                            <div class='answer-block-radio'>                                            
                                                @foreach ($question->options as $option)
                                                    <div class="radio">
                                                    {{$loop->iteration}} 
                                                        <label for="">                                                
                                                            <input type="radio" id='opt63827{{ $option->question_id }}' onclick="checked_option('6','63827{{$question->id}}','{{$question->id}}');" name="answer_id" value="{{ $option->id }}" />
                                                            <!-- <input type="hidden" name="answer_id" value="{{ $option->id }}"> -->                                                            
                                                            <p>{{ $option->option_text }}</p>
                                                        </label>
                                                    </div>
                                                @endforeach                                                
                                                <input type='hidden' name='QuestionType' id='QuestionType63827{{$question->id}}' value='obj'/>
                                                <input type='hidden' value='63827{{$question->id}}'/>
                                            </div>
                                            <div class='alert'>
                                                <span class='pull-left'>
                                                    <INPUT TYPE='button' value='<< Previous' class='qsetsshiny' onclick="showhide('3');">
                                                </span>
                                                &nbsp;&nbsp;
                                                <span class='pull-left'>
                                                    &nbsp;&nbsp;<INPUT TYPE='button' value='Unmark' class='qsetsshiny' onclick="resetoption('6','63827{{$question->id}}','{{$question->id}}');" ;>
                                                </span>
                                                <span class='pull-left'>
                                                    &nbsp;&nbsp;<INPUT TYPE='button' value='Mark for Review' class='qsetsshiny' onclick="markedReview('6','63827{{$question->id}}','{{$question->id}}');" ;>
                                                </span>
                                                <span class='pull-right'>
                                                    <INPUT TYPE='button' value='Next >>' class='qsetsshiny' onclick="showNext('6','63827{{$question->id}}','{{$question->id}}');">
                                                </span>
                                            </div>
                                            <span class='pull-right'>
                                                <button style='display:none' id='submit21' type='button' onclick="showNext('6','63827{{$question->id}}','{{$question->id}}');SubmitTestNew();" class='btn btn-warning btn-block score-calc'>Submit</button>
                                            </span>
                                        </div>
                                    @endforeach                             
                                    <INPUT TYPE="hidden" NAME="qsetId" id='qsetId' value='G4vCxt%2FEvAI%3D'>
                                    <INPUT TYPE="hidden" id='qset_name' NAME="qset_name" value='Number System_L1_test 1'>
                                    <input type='hidden' value='6' id='quesCount' name='quesCount'>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <script>
                var qIdStr = new Array(638272,638273,638274,638275,638276,638277);
                var qIdTimeStr = new Array(0,0,0,0,0,0);
            </script>
            <script type='text/javascript' src="{{asset('js/test2.js')}}"></script>
            <footer class="main-footer">
                <strong>
                    &copy;2025 reserved by KARAM Safety Pvt. Ltd.
                </strong>
            </footer>
        </div>
        <div class='modal fade' id='myModalNorm' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true' data-backdrop='static' data-keyboard='false'>
            <div class='modal-dialog'>
                <div class='modal-content'>
                    <div class='modal-header'>
                        <h4 class='modal-title' id='myModalLabel'>CAT Free Zone</h4>
                    </div>
                    <div class='modal-body'>
                        <div class='tabs u-unbold'>
                            <ul class='nav nav-tabs'>
                                <li class="active">
                                    <a data-toggle="tab" href="#login-user-form" aria-expanded="true" class="active">Login</a>
                                </li>
                                <li>
                                    <a data-toggle='tab' href="#register-user-form" aria-expanded='false'>Registration</a>
                                </li>
                            </ul>
                            <div class='tab-content'>
                                <div id="login-user-form" class="tab-pane active">
                                    <form id="login-popup" name="loginForm" action='' method="post">
                                        <br/>
                                        <div class="input-group" style="margin-bottom:10px;">
                                            <span class="input-group-addon">
                                                <i class="fa fa-user"></i>
                                            </span>
                                            <input class="form-control input1" id="username" type="text" name="username" placeholder="Login Id">
                                            <br/>
                                        </div>
                                        <div class='input-group' style='margin-bottom:10px;'>
                                            <span class='input-group-addon'>
                                                <i class='fa fa-lock'></i>
                                            </span>
                                            <input class='form-control input1' id='password' type='password' name='password' placeholder='Password'>
                                            <br/>
                                        </div>
                                        <input class='btn btn-primary button2' type='button' value='Proceed' onClick='return validate();' name="submit">
                                        <a href='javascript:void(0)' onClick="OpenWindow('/ForgotPass.html','Register', 800, 800)">
                                            <input class="submit_button btn btn-primary button2" type="button" value="Forgot Password" name="forget">&nbsp;&nbsp;&nbsp;
                                        </a>
                                        <span id='lodingSpan'></span>
                                        <br/>
                                        <p class="status"></p>
                                    </form>
                                </div>
                                <div id="register-user-form" class="tab-pane">
                                    <form name="form1" method="post" action='' onSubmit="return validateForm();">
                                        <br/>
                                        <input type="hidden" class="redirect_register" name="redirect_register" value=''/>
                                        <div class='input-group' style='margin-bottom:10px;'>
                                            <span class='input-group-addon'>
                                                <i class='fa fa-user'></i>
                                            </span>
                                            <input type='text' name='name' id='name' class='form-control' placeholder='Name' maxlength='100'>
                                        </div>
                                        <div class='input-group' style='margin-bottom:10px;'>
                                            <span class='input-group-addon'>
                                                <i class='fa fa-envelope'></i>
                                            </span>
                                            <input type='hidden' name='query_string' id='query_string' value='section'>
                                            <input type='text' name='email' id='email' class='form-control' placeholder='Email Id' maxlength='49'>
                                            <input type="hidden" name="valid" id="valid" value='N'>
                                        </div>
                                        <div class="input-group">
                                            <div id="msg"></div>
                                        </div>
                                        <div class="input-group" style="margin-bottom:10px;">
                                            <span class="input-group-addon">
                                                <i class="fa fa-mobile"></i>
                                            </span>
                                            <input type="text" name="mobile" id="mobile" class="form-control" placeholder="Mobile" maxlength='10'>
                                        </div>
                                        <div class="input-group" style="margin-bottom:10px;">
                                            <span class="input-group-addon">
                                                <i class="fa fa-globe"></i>
                                            </span>
                                            <input type='text' name='pincode' id='pincode' maxlength='6' class="form-control" placeholder="Pincode">
                                            <span id='result'>
                                        </div>
                                        <div class="input-group" style="margin-bottom:10px;">
                                            <span class="input-group-addon">
                                                <i class="fa fa-globe"></i>
                                            </span>
                                            <select id="tey" name="tey" class="form-control">
                                                <option value="" disabled selected>Target Exam Year</option>
                                            </select>
                                        </div>
                                        <button type="submit" id="submit-popup" class="btn btn-primary">Proceed</button>
                                    </form>
                                    <div class="clearfix"></div>
                                    <br>
                                    <div id="message-popup"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="{{asset('js/showTey.js')}}"></script>
        <script src="{{asset('js/fastclick.js')}}"></script>
        <script src="{{asset('js/app.min.js')}}"></script>
        <script type="text/javascript" src="{{asset('js/getCityByPincode.js')}}"></script>
    </body>
</html>
