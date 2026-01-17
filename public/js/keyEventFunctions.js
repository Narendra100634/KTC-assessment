var x = document.createElement('script');
x.src = '/js/jquery.min.js';
document.getElementsByTagName("head")[0].appendChild(x);

	function stopRKey(e)
	{	
		 if(window.event)
		 {
			var e = (e) ? e : ((event) ? event : null);

			if(e.keyCode==17)
			{
				alert ("Ctrl Key not Allowed");
				disableCtrlKeyCombination;
			}
			else if(e.keyCode == 97 || e.keyCode == 8 || e.keyCode == 9 || e.keyCode ==13 || (e.keyCode > 15 && e.keyCode < 21) || e.keyCode == 27 || (e.keyCode > 32 && e.keyCode < 41) || e.keyCode == 45 || e.keyCode == 46 || (e.keyCode > 47 && e.keyCode < 124) || e.keyCode == 145 || e.keyCode == 145  || (e.keyCode > 185 && e.keyCode < 193) || (e.keyCode > 218 && e.keyCode < 223))
				return false;
		}
		else
		{
			if(e.which==17)
			{
				alert ("Ctrl Key not Allowed");
				disableCtrlKeyCombination
			}
			else if(e.which == 97 || e.which == 8 || e.which == 9 || e.which ==13 || (e.which > 15 && e.which < 21) || e.which == 27 || (e.which > 32 && e.which < 41) || e.which == 45 || e.which == 46 || (e.which > 47 && e.which < 124) || e.which == 145 || e.which == 145  || (e.which > 185 && e.which < 193) || (e.which > 218 && e.which < 223))
				return false;
		}
	}

	function stopRUPKey(e)
	{	
		 if(window.event)
		 {
			var e = (e) ? e : ((event) ? event : null);
			if(e.keyCode==17)
				disableCtrlKeyCombination;
			else if(e.keyCode == 97 || e.keyCode == 8 || e.keyCode == 9 || e.keyCode ==13 || (e.keyCode > 15 && e.keyCode < 21) || e.keyCode == 27 || (e.keyCode > 32 && e.keyCode < 41) || e.keyCode == 45 || e.keyCode == 46 || (e.keyCode > 47 && e.keyCode < 124) || e.keyCode == 145 || e.keyCode == 145  || (e.keyCode > 185 && e.keyCode < 193) || (e.keyCode > 218 && e.keyCode < 223))
				return false;
		}
		else
		{
			if(e.which==17)
				disableCtrlKeyCombination
			else if(e.which == 97 || e.which == 8 || e.which == 9 || e.which ==13 || (e.which > 15 && e.which < 21) || e.which == 27 || (e.which > 32 && e.which < 41) || e.which == 45 || e.which == 46 || (e.which > 47 && e.which < 124) || e.which == 145 || e.which == 145  || (e.which > 185 && e.which < 193) || (e.which > 218 && e.which < 223))
				return false;
		}
	}

	function stopMKey(e)
	{	
		 if(window.event)
		 {
			var e = (e) ? e : ((event) ? event : null);
			if(parseInt(eval(e.button)) > 1 )
			{
				alert("Only mouse left click is allowed");
				return false;
			}
		}
		else
		{	
			if(e.button != 0 )
			{
				alert("Only mouse left click is allowed");
				return false;
			}
		}
	}

	function stopUPKey(e)
	{	
		 if(window.event)
		 {
			var e = (e) ? e : ((event) ? event : null);
			if(e.button != 1 )
				return false;
		}
		else
		{
			if(e.button != 0 )
				return false;
		}
	}

	function disableCtrlKeyCombination(e)
	{
		//list all CTRL + key combinations you want to disable
		var forbiddenKeys = new Array('a', 'n', 'c', 'x', 'v', 'j','p','s');
		var key;
		var isCtrl;

		if(window.event)
		{
			key = window.event.keyCode;     //IE
			if(window.event.ctrlKey)
				isCtrl = true;
			else
				isCtrl = false;
		}
		else
		{
			key = e.which;     //firefox
			if(e.ctrlKey)
				isCtrl = true;
			else
				isCtrl = false;
		}

		alert(" is Ctrl "+ isCtrl);

		if(isCtrl)
		{
			for(i=0; i<forbiddenkeys .length; i++)
			{
				//case-insensitive comparation
				if(forbiddenKeys[i].toLowerCase() == String.fromCharCode(key).toLowerCase())
				{
					alert('Key combination CTRL + '+String.fromCharCode(key)+' has been disabled.');
					return false;
				}
			}
		}

		return true;
	}
	
	function killCopy(e){
return false
}
function reEnable(){
return true
}
document.onselectstart=new Function ("return false")
if (window.sidebar){
document.onmousedown=killCopy
document.onclick=reEnable
}
$('*').off('keyup keydown keypress');

window.addEventListener("keyup", checkKeyPressed, false);

function checkKeyPressed(e) {
	e.keyCode = 0;
	return false;
}



 $(window).on('keydown',function(event)
    {
    if(event.keyCode==123)
    {
		return false;
    }
	else if(event.ctrlKey)
	{
		return false;
	}
	else if(event.ctrlKey && event.keyCode==73)
    {
        return false;  
    }
	else if( event.shiftKey && event.keyCode==73)
    {
        return false;  
    }
    else if(event.ctrlKey && event.shiftKey && event.keyCode==73)
    {
		return false;  
    }
    else if(event.ctrlKey && event.keyCode==73)
    {
		return false;  
	}
	event.keyCode = 0;
});

$(document).on("contextmenu",function(e)
{
alert('Right Click Not Allowed')
e.preventDefault();
});
/*$('html').bind('keypress', function(e)
{
	return false;
});*/


function clp_clear() {
   var content=window.clipboardData.getData("Text");
   if (content==null) {
      window.clipboardData.clearData();}
   setTimeout("clp_clear();",100);}
