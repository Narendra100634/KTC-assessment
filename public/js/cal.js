
<!-- Begin
var Memory = 0;
var Number1 = "";
var Number2 = "";
var NewNumber = "blank";
var opvalue = "";

function reverse(seq)
{
	var val=eval("document.getElementById('ans"+seq+"').value");
	var len=(val.length)-1;
	var newVal="";
	if(len==0)
		newVal="";
	else
		newVal=(val).substring(0,len);
	//alert("val="+val+" len="+len+" newVal="+newVal);
	eval("document.getElementById('ans"+seq+"').value='"+newVal+"'");
}

function ChkBlank(_1,_2)
{
	var _3=eval("String(document."+_1+".value)");
	var i;
	for(i=0;i<_3.length;i++){
		if(_3.charAt(i)!=" ")
		{
			break;
		}
	}
	if(i==_3.length){
	alert(_2);
	eval("String(document."+_1+".focus())");
	return false;
	}
	else{
	return true;
	}
}

function addValue(seq,valStr)
{
	var val=eval("document.getElementById('ans"+seq+"').value");
	var newVal=val;
	if(val.indexOf(valStr)<0)
	{
		newVal+=valStr;
		eval("document.getElementById('ans"+seq+"').value='"+newVal+"'");
	}
}
function addValueNegative(seq,valStr)
{
	var ansVal=eval("document.getElementById('ans"+seq+"')");
	
	if(ansVal.value.indexOf("-")<0)
		ansVal.value = valStr+ansVal.value;

}
 function hidecal()
{
	document.getElementById("calculatorId").style.display='none';
	document.getElementById("showcalcId").style.display='block';
}
function showcal()
{
	document.getElementById("calculatorId").style.display='block';
	document.getElementById("showcalcId").style.display='none';
}
function Display(displaynumber) {
document.calculator.answer.value = displaynumber;
}

function MemoryClear() {
Memory = 0;
document.calculator.mem.value = "";
}

function MemoryRecall(answer) {
if(NewNumber != "blank") {
Number2 += answer;
} else {
Number1 = answer;
}
NewNumber = "blank";
Display(answer);
}

function MemorySubtract(answer) {
Memory = Memory - eval(answer);
}

function MemoryAdd(answer) {
Memory = Memory + eval(answer);
document.calculator.mem.value = " M ";
NewNumber = "blank";
}

function ClearCalc() {
Number1 = "";
Number2 = "";
NewNumber = "blank";
Display("");
}

function Backspace(answer) {
answerlength = answer.length;
answer = answer.substring(0, answerlength - 1);
if (Number2 != "") {
Number2 = answer.toString();
Display(Number2);
} else {
Number1 = answer.toString();
Display(Number1);
   }
}

function CECalc() {
Number2 = "";
NewNumber = "yes";
Display("");
}

function CheckNumber(answer) {
if(answer == ".") {
Number = document.calculator.answer.value;
if(Number.indexOf(".") != -1) {
answer = "";
   }
}
if(NewNumber == "yes") {
Number2 += answer;
Display(Number2);
}
else {
if(NewNumber == "blank") {
Number1 = answer;
Number2 = "";
NewNumber = "no";
}
else {
Number1 += answer;
}
Display(Number1);
   }
}
function AddButton(x) {
if(x == 1) EqualButton();
if(Number2 != "") {
Number1 = parseFloat(Number1) + parseFloat(Number2);
}
NewNumber = "yes";
opvalue = '+';
Display(Number1);
}
function SubButton(x) {
if(x == 1) EqualButton();
if(Number2 != "") {
Number1 = parseFloat(Number1) - parseFloat(Number2);
}
NewNumber = "yes";
opvalue = '-';
Display(Number1);
}
function MultButton(x) {
if(x == 1) EqualButton();
if(Number2 != "") {
Number1 = parseFloat(Number1) * parseFloat(Number2);
}
NewNumber = "yes";
opvalue = '*';
Display(Number1);
}
function DivButton(x) {
if(x == 1) EqualButton();
if(Number2 != "") {
Number1 = parseFloat(Number1) / parseFloat(Number2);
}
NewNumber = "yes";
opvalue = '/';
Display(Number1);
}
function SqrtButton() {
Number1 = Math.sqrt(Number1);
NewNumber = "blank";
Display(Number1);
}
function PercentButton() {
if(NewNumber != "blank") {
Number2 *= .01;
NewNumber = "blank";
Display(Number2);
   }
}
function RecipButton() {
Number1 = 1/Number1;
NewNumber = "blank";
Display(Number1);
}
function NegateButton() {
Number1 = parseFloat(-Number1);
NewNumber = "no";
Display(Number1);
}
function EqualButton() {
if(opvalue == '+') AddButton(0);
if(opvalue == '-') SubButton(0);
if(opvalue == '*') MultButton(0);
if(opvalue == '/') DivButton(0);
Number2 = "";
opvalue = "";
}