$(document).ready(function () {
  $('#mobile').on('input', function(event) {
    let input = $(this).val();
    input = input.replace(/\D/g, '');
    input = input.slice(0, 10);
    $(this).val(input);
  });
    $('#pincode').on('input', function(event) {
    let input = $(this).val();
    input = input.replace(/\D/g, '');
    input = input.slice(0, 6);
    $(this).val(input);
  });

 showTey();

});

		function submitTest()
		{
			//var qIdStr = new Array(<%=quesListStr%>);
		    //var qIdTimeStr = new Array(<%=quesTimeStrSB%>);
			var allFlag = 0;
			for(var i=0;i<qIdStr.length;i++)
			{
				var obj = document.getElementsByName("opt"+qIdStr[i]);
				var flag = 0;
				var j = 0;
				while (flag ==0 && j < obj.length) 
				{
					if(obj[j].checked)
					{
						flag = 1;
						break;
					}
					j++;
				}
				if (flag==1)
					allFlag = 1;
				else
					allFlag = 0;
			}
			if(allFlag == 0)
			{
				alert("Please review your answer. You have one or more question unanswered");
				return false;
			}

			perQuesTime ='';
			for(var i=0;i<qIdStr.length;i++)
			{
				perQuesTime += qIdStr[i]+':'+qIdTimeStr[i]+'#';
			}
			for(var i=0;i<qIdStr.length;i++)
			{
				 ansStr=document.qpaper.opt433799.value;
				 //var obj = document.getElementsByName("opt"+qIdStr[i]);
				//perQuesTime += qIdStr[i]+':'+qIdTimeStr[i]+'#';
				alert(qIdStr[i]="    "+ansStr);
			}
			document.qpaper.perQuesTime.value = perQuesTime;

			document.getElementById("questionTime").innerHTML= perQuesTime;
			
			//document.getElementById("qpaperId").submit();

		}
		function validate() {
	//alert("hello");
  if (document.loginForm.username.value == null || document.loginForm.username.value == "" || document.loginForm.username.value == "") {
            alert("Please enter User name!");
            document.loginForm.username.focus();
            return false;
        } else if (document.loginForm.password.value == null || document.loginForm.password.value == "") {
            alert("Please enter Password!");
            document.loginForm.password.focus();
            return false;
        } else {

            validateEnroll();
        }
    }
	 function validateForm()
    {
		//var qIdStr = new Array(<%=quesListStr%>);
		//var qIdTimeStr = new Array(<%=quesTimeStrSB%>);
		var ansStr='';
		for(var i=0;i<qIdStr.length;i++)
		{
		var QuestionType=document.getElementById("QuestionType"+qIdStr[i]).value;
		//alert("QuestionType  "+QuestionType);
	    if(QuestionType=='sub')
		{
			var ans=document.getElementById("ans"+qIdStr[i]).value;
			if(ans==null || ans=='')
               ansStr=ansStr+",x";
			else
			  ansStr=ansStr+","+ans;
		}
		else
		{
		var obj = document.getElementsByName("opt"+qIdStr[i]);
		var flag = 0;
		var j = 0;
		while (flag ==0 && j < obj.length) 
		{
			if(obj[j].checked)
			{
				ansStr=ansStr+","+obj[j].value;
				flag = 1;
				break;
			}
			j++;
		}
		if(flag==0)
		{
		  ansStr=ansStr+",x";
		}
		}
		}

		var qsetId = $("#qsetId").val();
		var qset_name = $("#qset_name").val();
		var query="qsetId="+qsetId+"&ansStr="+ansStr.substring(1)+"&qset_name="+qset_name;
				$("#query_string").val(query)
         if (ChkBlank("form1.name","Please enter your name.") == false)
        {
            document.form1.name.focus();
            return false
        }

        if (ChkSpChars("form1.name","Please enter a valid Name.") == false)
        {
            document.form1.name.focus();
            return false
        }
        if (ChkDgChars("form1.name","Please enter a valid Name.") == false)
        {
            document.form1.name.focus();
            return false
        }
      
        if (ChkBlank("form1.email","Please enter your email address.") == false) return false;
        if (ChkEmail("form1.email","Email must be a valid email address.") == false) return false

        if (ChkBlankSpace("form1.email","Email cannot include spaces.") == false)
        {
            document.form1.email.focus();
            return false
        }

       
        if (ChkBlank("form1.mobile","Please enter your mobile number (Number Only).") == false) return false
        if (ChkNumber("form1.mobile","Please enter a valid mobile number (Number Only).") == false) return false
        if(ChkMinLength("form1.mobile","Please enter a valid mobile number. Mobile number should have 10 digits.","10") == false) return false;
        if(ChkDotInMobile("form1.mobile","Please enter a valid mobile number (Number Only).","10") == false) return false;

        /*if(document.form1.city.value=="")
        {
            alert("Please select your city.");
            document.form1.city.focus();
            return false;
        }*/
		if (ChkBlank("form1.pincode","Please enter your pincode.") == false) return false
		if (ChkBlank("form1.tey","Please select Target Year.") == false) return false
        //alert(""+query);
		document.form1.action = "/cat-mba/freecatmock/take-test/Process.jsp?"+query;
		var form1 = document.forms.form1;
		//form1.submit();
    }


    function validateEnroll() {
		//var qIdStr = new Array(<%=quesListStr%>);
		//var qIdTimeStr = new Array(<%=quesTimeStrSB%>);
        var username = document.loginForm.username.value;
        var password = document.loginForm.password.value;
		var qsetId = $("#qsetId").val();
		var qset_name = $("#qset_name").val();
		var ansStr='';
		for(var i=0;i<qIdStr.length;i++)
		{
		var QuestionType=document.getElementById("QuestionType"+qIdStr[i]).value;
		//alert("QuestionType  "+QuestionType);
	    if(QuestionType=='sub')
		{
			var ans=document.getElementById("ans"+qIdStr[i]).value;
			if(ans==null || ans=='')
               ansStr=ansStr+",x";
			else
			  ansStr=ansStr+","+ans;
		}
		else
		{
		var obj = document.getElementsByName("opt"+qIdStr[i]);
		var flag = 0;
		var j = 0;
		while (flag ==0 && j < obj.length) 
		{
			if(obj[j].checked)
			{
				ansStr=ansStr+","+obj[j].value;
				flag = 1;
				break;
			}
			j++;
		}
		if(flag==0)
		{
		  ansStr=ansStr+",x";
		}
		}
		}
        var query="qsetId="+qsetId+"&ansStr="+ansStr.substring(1)+"&qset_name="+qset_name;
		//alert("hello");
        $.post('/cat-mba/freecatmock/take-test/ChkAuth.jsp?username=' + username + '&password=' + password, function(data) {
            if (data.indexOf("failure") != -1) {
                $('#lodingSpan').html("<label style='color:red; font-size:12px;'>oops.. Wrong Login Credential !!!</label>");
            }
			else {
				window.location = "/cat-mba/freecatmock/take-test/SubmitTest.jsp?"+query;
            }
        });
    }
	function SubmitTestNew() {
		//var qIdStr = new Array(<%=quesListStr%>);
		//var qIdTimeStr = new Array(<%=quesTimeStrSB%>);
		var qsetId = $("#qsetId").val();
		var qset_name = $("#qset_name").val();
		var ansStr='';
		for(var i=0;i<qIdStr.length;i++)
		{
		var QuestionType=document.getElementById("QuestionType"+qIdStr[i]).value;
		if(QuestionType=='sub')
		{
			var ans=document.getElementById("ans"+qIdStr[i]).value;
			if(ans==null || ans=='')
               ansStr=ansStr+",x";
			else
			  ansStr=ansStr+","+ans;
		}
		else
		{
		var obj = document.getElementsByName("opt"+qIdStr[i]);
		var flag = 0;
		var j = 0;
		while (flag ==0 && j < obj.length) 
		{
			if(obj[j].checked)
			{
				ansStr=ansStr+","+obj[j].value;
				flag = 1;
				break;
			}
			j++;
		}
		if(flag==0)
		{
		  ansStr=ansStr+",x";
		}
		}
		}
        var query="qsetId="+qsetId+"&ansStr="+ansStr.substring(1)+"&qset_name="+qset_name;
		var result = confirm("Caution: You cannot resume this test after this step. Are you sure ?");
		if (result) {
			window.location = "/cat-mba/freecatmock/take-test/SubmitTest.jsp?"+query;
		}
	     //here we give exam id
    }
	function SubmitTestTimmer() {
		//var qIdStr = new Array(<%=quesListStr%>);
		//var qIdTimeStr = new Array(<%=quesTimeStrSB%>);
		var qsetId = $("#qsetId").val();
		var qset_name = $("#qset_name").val();
		var ansStr='';
		for(var i=0;i<qIdStr.length;i++)
		{
		var QuestionType=document.getElementById("QuestionType"+qIdStr[i]).value;
		if(QuestionType=='sub')
		{
			var ans=document.getElementById("ans"+qIdStr[i]).value;
			//alert("ans "+ans);
			if(ans==null || ans=='')
               ansStr=ansStr+",x";
			else
			  ansStr=ansStr+","+ans;
		}
		else
			{
		var obj = document.getElementsByName("opt"+qIdStr[i]);
		var flag = 0;
		var j = 0;
		while (flag ==0 && j < obj.length) 
		{
			if(obj[j].checked)
			{
				ansStr=ansStr+","+obj[j].value;
				flag = 1;
				break;
			}
			j++;
		}
		if(flag==0)
		{
		  ansStr=ansStr+",x";
		}
		}
		}
        var query="qsetId="+qsetId+"&ansStr="+ansStr.substring(1)+"&qset_name="+qset_name;
		//var result = confirm("Your time is left?");
		//if (result) {
			alert("Your time has elapsed. Submitting your test...");
			window.location = "/cat-mba/freecatmock/take-test/SubmitTest.jsp?"+query;
		//}
	     //here we give exam id
    }