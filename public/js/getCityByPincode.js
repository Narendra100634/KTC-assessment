
	$("#pincode").blur(function(){
	  $.ajax({url: "/mapp/leadsquared/GetPincode.jsp?pincode="+$("#pincode").val(), success: function(result){  
		  if(result.indexOf("FAIL")==-1)
		  {$("#result").html("<font color='green'>"+result+"</font>");}
		  else
		  {
				$("#pincode").val("");$("#result").html("<font color='red'>Pincode not found</font>");
		  }
    }});
});


