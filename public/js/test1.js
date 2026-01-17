	// function checked_option(totNoOfQues,quesNo,quesSeq){
	// 	//alert("quesNo  "+quesNo);
	// 	var obj = document.getElementsByName("opt"+quesNo);
	// 	var flag = 0;
	// 	var j=0;
	// 	var ansStr='';
	// 	var QuestionType=document.getElementById("QuestionType"+quesNo).value;
	// 	if(QuestionType!=null && QuestionType=="sub"){
	// 		if(document.getElementById("ans"+quesNo).value==null || document.getElementById("ans"+quesNo).value==""){
	// 			$("#marked"+quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
	// 		}
	// 		else{
	// 			$("#marked"+quesNo).removeClass('btn btn-default').addClass('btn attempted');
	// 			$("#marked"+quesNo).removeClass('btn not-attempted').addClass('btn attempted');	
	// 			$("#marked"+quesNo).removeClass('btn to-be-reviewed').addClass('btn attempted');	
	// 		}
	// 	}
	// 	else{
	// 		while (flag ==0 && j < obj.length) {
	// 			if(obj[j].checked){
	// 				flag = 1;
	// 				break;
	// 			}
	// 			j++;
	// 		}
	// 		if(flag==1){ 
	// 			$("#marked"+quesNo).removeClass('btn btn-default').addClass('btn attempted');
	// 			$("#marked"+quesNo).removeClass('btn not-attempted').addClass('btn attempted');	
	// 			$("#marked"+quesNo).removeClass('btn to-be-reviewed').addClass('btn attempted');	
	// 		}
	// 	}	
	// }

    // function markedReview(totNoOfQues,quesNo,quesSeq){

	// 	// console.log(123);
	// 	var QuestionType=document.getElementById("QuestionType"+quesNo).value;

	// 	// var QuestionType=$("QuestionType"+quesNo).val();

	// 	var obj = document.getElementsByName("opt"+quesNo);
	// 	var flag = 0;
	// 	var j=0;
	// 	var ansStr='';
	// 	var checkedans =$('#opt'+quesNo+':checked').val();

	// 	// console.log('Narendra Singh '+checkedans);
	// 	// console.log(checkedans);

	//     if(QuestionType!= null && QuestionType=="obj"){
		
	// 		if(checkedans =="" || checkedans == null || checkedans ==='undefined'){
	// 		    $("#marked"+quesNo).removeClass('btn btn-default').addClass('btn to-be-reviewed');
	// 		}else{
	// 		    // console.log('narendra safgtwytu');
	// 		    $("#marked"+quesNo).removeClass('btn btn-default').addClass('btn to-be-reviewed-evaluation');
							    
	// 		}

	// 		// $("#marked"+quesNo).removeClass('btn btn-default').addClass('btn to-be-reviewed');
	// 	}else{
	// 		/*for(var i=0;i<obj.length;i++){
	// 			if(obj[i].checked)
	// 			{
	// 				obj[i].checked = false;
	// 				//$("#marked"+quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
	// 			}
	// 		}*/
	// 	 	// $("#marked"+quesNo).removeClass('btn btn-default').addClass('btn to-be-reviewed');
	// 	}
	// 	return 'test narendra';
		
	// }
	
    function showTetsNotAttempt(quesNo){
		//alert("quesNo  "+quesNo);
		var obj = document.getElementsByName("opt"+quesNo);
		var flag = 0;
		var j=0;
		var ansStr='';
		var className = $("#marked"+quesNo).attr('class');
		if(className!=null && className=="btn btn-default")
		  $("#marked"+quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
	}

	// function resetoption(totNoOfQues,quesNo,quesSeq){
	// 	var obj = document.getElementsByName("opt"+quesNo);
	// 	var flag = 0;
	// 	var j=0;
	// 	var ansStr='';
    //      //alert("hello");
		 
	// 	var QuestionType=document.getElementById("QuestionType"+quesNo).value;
	// 	// console.log(QuestionType);

	// 	//alert(QuestionType);
	// 	if(QuestionType!=null && QuestionType=="obj"){
	// 		console.log('sdfbhjbnjvfds gfrre Himanshu');
	// 			//alert(document.getElementById("QuestionType"+quesNo).value);
	// 			// document.getElementById("ans"+quesNo).value='';
	// 			//alert("hello");

	// 			// $("#marked"+quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
	// 			// $("#marked"+quesNo).removeClass('btn to-be-reviewed').addClass('btn not-attempted');
				
	// 			$("#opt"+quesNo).prop('checked', false);
	// 			$("#marked"+quesNo).removeClass('attempted to-be-reviewed-evaluation btn').addClass('btn not-attempted');

				
	// 	}else{
	// 		// for(var i=0;i<obj.length;i++){
	// 		// 	if(obj[i].checked){
	// 		// 	obj[i].checked = false;
	// 		// 	$("#marked"+quesNo).removeClass('btn btn-default').addClass('btn not-attempted');
	// 		// 	$("#marked"+quesNo).removeClass('btn to-be-reviewed').addClass('btn not-attempted');
	// 		// 	}
	// 		// }
	// 	}
	
	// }

	function showPrev(totNoOfQues,quesNo,quesSeq){
		if(quesSeq>0){
			document.getElementById("ques"+quesSeq).className = 'nvisible';
			document.getElementById("ques"+(parseInt(quesSeq)-1)).className= 'visible';
			updQuesTime(quesNo);
			
			document.getElementById("currQues").innerHTML=(parseInt(quesSeq));
			//document.qpaper.currQues.value=(parseInt(quesSeq)-1);
		}				 		
	}

	// function disableF5(e) { 
	// 	if ((e.which || e.keyCode) == 116 || (e.which || e.keyCode) == 82) e.preventDefault(); 
	// };

//    $(document).ready(function(){
//     $(document).on("keydown", disableF5);
//     });
