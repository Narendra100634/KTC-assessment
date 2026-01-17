window.history.forward();
function noBack() {
    window.history.forward();
}
function showhide(src) {
    var count = '6';
    for (var i = 1; i <= count; i++) {
        if (i == src)
            document.getElementById('answerLink' + i).style.display = "block";
        else
            document.getElementById('answerLink' + i).style.display = "none";
    }
}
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
            
            var qIdStr = new Array(638272,638273,638274,638275,638276,638277);
            var qIdTimeStr = new Array(0,0,0,0,0,0);
        