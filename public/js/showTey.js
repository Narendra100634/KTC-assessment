function showTey() {

      var d = new Date();
      var year = d.getYear()
      var mon = d.getMonth();
      var currentYear = (new Date()).getFullYear();
      var ddlYears = document.getElementById("tey");
      var cl_prod_category_element = document.getElementById("cl_prod_category");
	  var cl_prod_category="";
	  if (cl_prod_category_element) {
        cl_prod_category = cl_prod_category_element.value;
      }
	  console.log("cl_prod_category"+cl_prod_category);

	  //var campaign = document.clForm.cl_campaign.value;
      //alert(mon);
      /*if (mon > 4) {
        currentYear = currentYear + 1;
      }*/

      //Loop and add the Year values to DropDownList.
	 /* if(campaign == 'MBA - CAT Online Classes'){
           for (var i = currentYear + 2; i >= (currentYear); i--) {
			var option = document.createElement("OPTION");
			option.innerHTML = i;
			option.value = i;
			ddlYears.appendChild(option);
      }
	  
	  }else{*/
      /*if(cl_prod_category == 'AFTER-12'){

      for (var i = currentYear+1; i <= (currentYear + 3 ); i++) {
        var option = document.createElement("OPTION");
        option.innerHTML = i;
        option.value = i;
        ddlYears.appendChild(option);
      }
	  }
	  else if(cl_prod_category == 'CUET'){

      for (var i = currentYear+1; i <= (currentYear + 3 ); i++) {
        var option = document.createElement("OPTION");
        option.innerHTML = i;
        option.value = i;
        ddlYears.appendChild(option);
      }

	  } else if(cl_prod_category == 'GMAT'){

      for (var i = currentYear+1; i <= (currentYear + 3 ); i++) {
        var option = document.createElement("OPTION");
        option.innerHTML = i;
        option.value = i;
        ddlYears.appendChild(option);
      }

	  }else if(cl_prod_category == 'CLASS-11'){

      for (var i = currentYear+1; i <= (currentYear + 3 ); i++) {
        var option = document.createElement("OPTION");
        option.innerHTML = i;
        option.value = i;
        ddlYears.appendChild(option);
      }

	  }else if(cl_prod_category == 'OVERSEAS'){

      for (var i = currentYear+1; i <= (currentYear + 3 ); i++) {
        var option = document.createElement("OPTION");
        option.innerHTML = i;
        option.value = i;
        ddlYears.appendChild(option);
      }

	  }else if(cl_prod_category == 'Admission Consulting'){

      for (var i = currentYear+1; i <= (currentYear + 3 ); i++) {
        var option = document.createElement("OPTION");
        option.innerHTML = i;
        option.value = i;
        ddlYears.appendChild(option);
      }

	  }else if(cl_prod_category == 'MBA'){

      for (var i = currentYear+1; i <= (currentYear + 3 ); i++) {
        var option = document.createElement("OPTION");
        option.innerHTML = i;
        option.value = i;
        ddlYears.appendChild(option);
      }

	  }else{*/
	  
	    for (var i = currentYear; i <= (currentYear + 2 ); i++) {
        var option = document.createElement("OPTION");
        option.innerHTML = i;
        option.value = i;
        ddlYears.appendChild(option);
      }
	//  }

	 // }
      //console.log("The current month is " + monthNames[d.getMonth()]);
    }

