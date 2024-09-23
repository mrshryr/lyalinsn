<head lang="en"><style class="darkreader darkreader--fallback" media="screen"></style><style class="darkreader darkreader--text" media="screen"></style><style class="darkreader darkreader--invert" media="screen">.jfk-bubble.gtx-bubble, .captcheck_answer_label > input + img, span#closed_text > img[src^="https://www.gstatic.com/images/branding/googlelogo"], span[data-href^="https://www.hcaptcha.com/"] > #icon, ::-webkit-calendar-picker-indicator, img.Wirisformula {
    filter: invert(100%) hue-rotate(180deg) contrast(90%) !important;
}</style><style class="darkreader darkreader--inline" media="screen">[data-darkreader-inline-bgcolor] {
  background-color: var(--darkreader-inline-bgcolor) !important;
}
[data-darkreader-inline-bgimage] {
  background-image: var(--darkreader-inline-bgimage) !important;
}
[data-darkreader-inline-border] {
  border-color: var(--darkreader-inline-border) !important;
}
[data-darkreader-inline-border-bottom] {
  border-bottom-color: var(--darkreader-inline-border-bottom) !important;
}
[data-darkreader-inline-border-left] {
  border-left-color: var(--darkreader-inline-border-left) !important;
}
[data-darkreader-inline-border-right] {
  border-right-color: var(--darkreader-inline-border-right) !important;
}
[data-darkreader-inline-border-top] {
  border-top-color: var(--darkreader-inline-border-top) !important;
}
[data-darkreader-inline-boxshadow] {
  box-shadow: var(--darkreader-inline-boxshadow) !important;
}
[data-darkreader-inline-color] {
  color: var(--darkreader-inline-color) !important;
}
[data-darkreader-inline-fill] {
  fill: var(--darkreader-inline-fill) !important;
}
[data-darkreader-inline-stroke] {
  stroke: var(--darkreader-inline-stroke) !important;
}
[data-darkreader-inline-outline] {
  outline-color: var(--darkreader-inline-outline) !important;
}
[data-darkreader-inline-stopcolor] {
  stop-color: var(--darkreader-inline-stopcolor) !important;
}
[data-darkreader-inline-bg] {
  background: var(--darkreader-inline-bg) !important;
}
[data-darkreader-inline-invert] {
    filter: invert(100%) hue-rotate(180deg);
}</style><style class="darkreader darkreader--variables" media="screen">:root {
   --darkreader-neutral-background: #131516;
   --darkreader-neutral-text: #d8d4cf;
   --darkreader-selection-background: #004daa;
   --darkreader-selection-text: #e8e6e3;
}</style><style class="darkreader darkreader--root-vars" media="screen"></style><style class="darkreader darkreader--user-agent" media="screen">@layer {
html {
    background-color: #181a1b !important;
}
html {
    color-scheme: dark !important;
}
iframe {
    color-scheme: initial;
}
html, body {
    background-color: #181a1b;
}
html, body {
    border-color: #736b5e;
    color: #e8e6e3;
}
a {
    color: #3391ff;
}
table {
    border-color: #545b5e;
}
mark {
    color: #e8e6e3;
}
::placeholder {
    color: #b2aba1;
}
input:-webkit-autofill,
textarea:-webkit-autofill,
select:-webkit-autofill {
    background-color: #404400 !important;
    color: #e8e6e3 !important;
}
::-webkit-scrollbar {
    background-color: #202324;
    color: #aba499;
}
::-webkit-scrollbar-thumb {
    background-color: #454a4d;
}
::-webkit-scrollbar-thumb:hover {
    background-color: #575e62;
}
::-webkit-scrollbar-thumb:active {
    background-color: #484e51;
}
::-webkit-scrollbar-corner {
    background-color: #181a1b;
}
::selection {
    background-color: #004daa !important;
    color: #e8e6e3 !important;
}
::-moz-selection {
    background-color: #004daa !important;
    color: #e8e6e3 !important;
}
}</style><meta charset="utf-8"><meta http-equiv="X-UA-Compatible" content="IE=edge"><meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <title>

</title>

    <!-- Bootstrap -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet"><style class="darkreader darkreader--sync" media="screen"></style><link href="assets/css/bootstrap-theme.min.css" rel="stylesheet"><style class="darkreader darkreader--sync" media="screen"></style><link href="assets/css/LoginMaster.css" rel="stylesheet"><style class="darkreader darkreader--sync" media="screen"></style><link href="assets/plugins/bootstrap-fileinput/bootstrap-fileinput.css" rel="stylesheet"><style class="darkreader darkreader--sync" media="screen"></style><link href="../assets/plugins/font-awesome-4.7.0/css/font-awesome.min.css" rel="stylesheet"><style class="darkreader darkreader--sync" media="screen"></style>



    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->


    <style>
        input[type=checkbox]{

        }
    </style><style class="darkreader darkreader--sync" media="screen"></style>

    


    
    <script type="text/javascript">

        function validateTextID() {
            var textID = document.getElementById('ContentPlaceHolder1_UserSSN').value;
            var textIDPattern = /^(1|2)\d{9}$/; // Should start with 1 or 2 and have 10 digits
            var textSSNError = document.getElementById("textSSNError"); // Error message span
            if (!textIDPattern.test(textID) || !onlyNumbersPattern.test(textID)) {
                textSSNError.textContent = "من فضلك، ادخل رقم (هويه / إقامه) صحيح";
                document.getElementById('ContentPlaceHolder1_UserSSN').value = "";
            }
            else {
                textSSNError.textContent = ""; // Clear the error message
                ValidateAllMandatoryFields(); // Disable the button when there's an error
            }
        }

        function validatePhoneNumber() {
            var phoneNumber = document.getElementById('ContentPlaceHolder1_PhoneNumber').value;
            var phoneNumberPattern = /^05\d{8}$/; // Should start with 05 and have 10 digits
            if (!phoneNumberPattern.test(phoneNumber) || !onlyNumbersPattern.test(phoneNumber)) {
                phoneNumberError.textContent = "من فضلك، ادخل رقم جوال صحيح مكون من 10 ارقام و يبدا بـ 05";
                document.getElementById('ContentPlaceHolder1_PhoneNumber').value = ""; // Clear the input field

            } else {
                phoneNumberError.textContent = ""; // Clear the error message
                ValidateAllMandatoryFields(); // Disable the button when there's an error
            }
        }

        function validateFile(sender, args) {
            var fu = document.getElementById(sender.controltovalidate);
            var file = fu.files[0];
            var allowedExtensions = /(\.pdf|\.png|\.jpeg|\.jpg)$/i; // Allowed file extensions
            var maxSize = 7 * 1024 * 1024; // Max file size (7MB)

            if (!allowedExtensions.exec(file.name.toLowerCase())) {
                args.IsValid = false;
                fu.value = "";
                return;
            }

            if (file.size > maxSize) {
                args.IsValid = false;
                fu.value = "";
                return;
            }

            args.IsValid = true;
        }

        function checkOpenFileFields() {

            var numPatientType = document.getElementById('ContentPlaceHolder1_ddlPatientType').value;
            var userSSN = document.getElementById('ContentPlaceHolder1_UserSSN').value;
            var txtFirstNameAr = document.getElementById('ContentPlaceHolder1_FirstNameAr').value;
            var txtFatherNameAr = document.getElementById('ContentPlaceHolder1_FatherNameAr').value;
            var txtGFatherNameAr = document.getElementById('ContentPlaceHolder1_GFatherNameAr').value;
            var txtFamilyNameAr = document.getElementById('ContentPlaceHolder1_FamilyNameAr').value;
            var txtFirstNameEn = document.getElementById('ContentPlaceHolder1_FirstNameEn').value;
            var txtFatherNameEn = document.getElementById('ContentPlaceHolder1_FatherNameEn').value;
            var txtGFatherNameEn = document.getElementById('ContentPlaceHolder1_GFatherNameEn').value;
            var txtFamilyNameEn = document.getElementById('ContentPlaceHolder1_FamilyNameEn').value;
            var textBIRTH = document.getElementById('ContentPlaceHolder1_dateOfBirthInput').value;
            var textStreet = document.getElementById('ContentPlaceHolder1_Street').value;
            var textDistrict = document.getElementById('ContentPlaceHolder1_District').value;
            var textCity = document.getElementById('ContentPlaceHolder1_City').value;
            var PhoneNumber = document.getElementById('ContentPlaceHolder1_PhoneNumber').value;
            var numPatientsGender = document.getElementById('ContentPlaceHolder1_ddlPatientsGender').value;
            var numMaritalStatus = document.getElementById('ContentPlaceHolder1_ddlMaritalStatus').value;
            var numNationality = document.getElementById('ContentPlaceHolder1_ddlNationality').value;
            var numReligion = document.getElementById('ContentPlaceHolder1_ddlReligion').value;
            var numPreferedLanguage = document.getElementById('ContentPlaceHolder1_ddlPreferedLanguage').value;
            var fuIDFile = document.getElementById('ContentPlaceHolder1_fuIDFile').value; /*< !--ID FILE-- >*/
            var fuReportFile = document.getElementById('ContentPlaceHolder1_fuReportFile').value; /*< !--REPORT FILE-- >*/
            var fuRFSFMSFile = document.getElementById('ContentPlaceHolder1_fuRFSFMSFile').value; /*< !--Referral From Security Forces Medical Services FILE-- >*/
            var fuUnIdCardFile = document.getElementById('ContentPlaceHolder1_fuUnIdCardFile').value; /*< !--University ID Card FILE-- >*/
            var fuUnStatementFile = document.getElementById('ContentPlaceHolder1_fuUnStatementFile').value; /*< !--University Statement & Proof of kinship FILE-- >*/
            var fuRFKAUMSFile = document.getElementById('ContentPlaceHolder1_fuRFKAUMSFile').value; /*< !--Referral from KAU Medical Services FILE-- >*/

            var btnSend = document.getElementById('ContentPlaceHolder1_btnSend');

            // Check if any of the fields are empty
            if (numPatientType === "0" || userSSN === "" || txtFirstNameAr === "" || txtFatherNameAr === "" || txtGFatherNameAr === "" || txtFamilyNameAr === "" ||
                txtFirstNameEn === "" || txtFatherNameEn === "" || txtGFatherNameEn === "" || txtFamilyNameEn === "" || textBIRTH === "" ||
                textStreet === "" || textDistrict === "" || textCity === "" || PhoneNumber === "" || numPatientsGender === "0" ||
                numMaritalStatus === "0" || numNationality === "0" || numReligion === "0" || numPreferedLanguage === "0" || fuIDFile === "") {
                btnSend.disabled = true;
                return false;
            }
            else {
                btnSend.disabled = false;
                return true;
            }
        }
    </script>
<meta name="darkreader" content="c9d0caa8acef40aca71f3c022b319a25"><style class="darkreader darkreader--override" media="screen">.vimvixen-hint {
    background-color: #7b5300 !important;
    border-color: #d8b013 !important;
    color: #f3e8c8 !important;
}
#vimvixen-console-frame {
    color-scheme: light !important;
}
::placeholder {
    opacity: 0.5 !important;
}
#edge-translate-panel-body,
.MuiTypography-body1,
.nfe-quote-text {
    color: var(--darkreader-neutral-text) !important;
}
gr-main-header {
    background-color: #0f3a48 !important;
}
.tou-z65h9k,
.tou-mignzq,
.tou-1b6i2ox,
.tou-lnqlqk {
    background-color: var(--darkreader-neutral-background) !important;
}
.tou-75mvi {
    background-color: #032029 !important;
}
.tou-ta9e87,
.tou-1w3fhi0,
.tou-1b8t2us,
.tou-py7lfi,
.tou-1lpmd9d,
.tou-1frrtv8,
.tou-17ezmgn {
    background-color: #0a0a0a !important;
}
.tou-uknfeu {
    background-color: #231603 !important;
}
.tou-6i3zyv {
    background-color: #19576c !important;
}
div.mermaid-viewer-control-panel .btn {
    background-color: var(--darkreader-neutral-background);
    fill: var(--darkreader-neutral-text);
}
svg g rect.er {
    fill: var(--darkreader-neutral-background) !important;
}
svg g rect.er.entityBox {
    fill: var(--darkreader-neutral-background) !important;
}
svg g rect.er.attributeBoxOdd {
    fill: var(--darkreader-neutral-background) !important;
}
svg g rect.er.attributeBoxEven {
    fill: var(--darkreader-selection-background);
    fill-opacity: 0.8 !important;
}
svg rect.er.relationshipLabelBox {
    fill: var(--darkreader-neutral-background) !important;
}
svg g g.nodes rect,
svg g g.nodes polygon {
    fill: var(--darkreader-neutral-background) !important;
}
svg g rect.task {
    fill: var(--darkreader-selection-background) !important;
}
svg line.messageLine0,
svg line.messageLine1 {
    stroke: var(--darkreader-neutral-text) !important;
}
div.mermaid .actor {
    fill: var(--darkreader-neutral-background) !important;
}
mitid-authenticators-code-app > .code-app-container {
    background-color: white !important;
    padding-top: 1rem;
}
iframe#unpaywall[src$="unpaywall.html"] {
    color-scheme: light !important;
}
embed[type="application/pdf"][src="about:blank"] { filter: invert(100%) contrast(90%); }</style></head>

<body class="" style="">
     
    <form method="post" action="./OpenFile_NEW.aspx" id="form1">
<div class="aspNetHidden">
<input type="hidden" name="__EVENTTARGET" id="__EVENTTARGET" value="">
<input type="hidden" name="__EVENTARGUMENT" id="__EVENTARGUMENT" value="">
<input type="hidden" name="__LASTFOCUS" id="__LASTFOCUS" value="">
<input type="hidden" name="__VIEWSTATE" id="__VIEWSTATE" value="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">
</div>

<script type="text/javascript">
//<![CDATA[
var theForm = document.forms['form1'];
if (!theForm) {
    theForm = document.form1;
}
function __doPostBack(eventTarget, eventArgument) {
    if (!theForm.onsubmit || (theForm.onsubmit() != false)) {
        theForm.__EVENTTARGET.value = eventTarget;
        theForm.__EVENTARGUMENT.value = eventArgument;
        theForm.submit();
    }
}
//]]>
</script>


<script src="/WebResource.axd?d=pynGkmcFUV13He1Qd6_TZL6WZ1lpfI03xsB_U-qNilKxBtIbAjlW77eMrHIBYrVWlXX_o_WldBQz86zcr2ZTHw2&amp;t=636042827952281841" type="text/javascript"></script>

<div class="aspNetHidden">

	<input type="hidden" name="__VIEWSTATEGENERATOR" id="__VIEWSTATEGENERATOR" value="CD309D6D">
	<input type="hidden" name="__EVENTVALIDATION" id="__EVENTVALIDATION" value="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">
</div>

        <nav id="main-header" class="navbar navbar-static-top">
            <div class="container-fluid">
                


                

                <ul class="nav navbar-nav">
                    <li>
                        
                        
                        <a id="lnkChangeLanguage" title="English" href="javascript:WebForm_DoPostBackWithOptions(new WebForm_PostBackOptions(&quot;ctl00$lnkChangeLanguage&quot;, &quot;&quot;, true, &quot;&quot;, &quot;&quot;, false, true))" style="font-family: arial; font-size: 18px; color: white !important; --darkreader-inline-color: #e8e6e3;" data-darkreader-inline-color="">English</a>
                       
                    </li>
                    
                </ul>

                <ul class="nav navbar-nav navbar-right">
                    
                    <li>
                        
                        <a id="lnkNewPatient" href="javascript:WebForm_DoPostBackWithOptions(new WebForm_PostBackOptions(&quot;ctl00$lnkNewPatient&quot;, &quot;&quot;, true, &quot;&quot;, &quot;&quot;, false, true))">فتح حساب</a>
                        
                    </li>
                    <li>
                        <a id="lnkbtnToHomePage" title="Home" href="javascript:WebForm_DoPostBackWithOptions(new WebForm_PostBackOptions(&quot;ctl00$lnkbtnToHomePage&quot;, &quot;&quot;, true, &quot;&quot;, &quot;&quot;, false, true))">الصفحة الرئيسية</a>
                    </li>
                </ul>
            </div>
        </nav>


        <div class="vertival-center">

        <div class="container" role="main">
         


            
            <img class="center-block" id="logo" src="../IndexPageFiles/images/logo-ar11.png" width="300px">


            <div class="text-center">
          
            </div>
            <br>


            <div id="main-container" class="jumbotron center-block ">
                
    <div id="ContentPlaceHolder1_pnlForm" onkeypress="javascript:return WebForm_FireDefaultButton(event, 'ContentPlaceHolder1_btnSend')">
	
        <div class="center-block" style="text-align: center; align-content: center;">

            <h4>
                <span id="ContentPlaceHolder1_lblTitle" style="color: rgb(113, 112, 117); font-weight: bold; font-family: MyFontBold, Verdana, Arial, helvetica, Geneva, sans-serif; --darkreader-inline-color: #a0978b;" data-darkreader-inline-color="">فتح ملف طبي جديد للمريض</span>
            </h4>
            
            <div class="row">
                
                <div class="col-sm-12 FormSubTitles">
                    <div style="color: red; font-size: 16px; --darkreader-inline-color: #ff1a1a;" data-darkreader-inline-color="">
                        <span id="ContentPlaceHolder1_lblWarningAlert">جميع الحقول مطلوبة</span>
                    </div>
                </div>
            </div>
            <br>
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblPatientType">فئة مقدم الطلب</span>
                </div>
                <select name="ctl00$ContentPlaceHolder1$ddlPatientType" onchange="javascript:setTimeout('__doPostBack(\'ctl00$ContentPlaceHolder1$ddlPatientType\',\'\')', 0)" id="ContentPlaceHolder1_ddlPatientType" class="form-control" oninput="checkOpenFileFields()" style="direction:rtl;">
		<option selected="selected" value="0">&lt;&lt;أنقر هنا لإختيار الفئة</option>
		<option value="1">اعضاء هيئة التدريس بجامعة الملك عبدالعزيز بجدة</option>
		<option value="2">منسوبي جامعة الملك عبد العزيز من غير اعضاء هيئة التدريس</option>
		<option value="3">قوى الأمن</option>
		<option value="4">عام</option>
		<option value="5">برنامج إحالتي</option>

	</select>
            </div>
            <br>
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblSSNTitle">رقم الهوية / الاقامة</span>
                </div>
                <input name="ctl00$ContentPlaceHolder1$UserSSN" type="text" maxlength="10" id="ContentPlaceHolder1_UserSSN" class="LoginPagesContentText" oninput="checkOpenFileFields()" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" onblur="validateTextID()" placeholder="رقم الهوية / الاقامة" style="display: block;">
                <span id="textSSNError" style="color: red; --darkreader-inline-color: #ff1a1a;" data-darkreader-inline-color=""></span>
                <!--this span for error message -->
            </div>
            <br>
            
            
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblNameAr">الإسم عربي</span>
                </div>
                <div class="col-sm-3">
                    <input name="ctl00$ContentPlaceHolder1$FirstNameAr" type="text" id="ContentPlaceHolder1_FirstNameAr" class="LoginPagesContentText" oninput="checkOpenFileFields()" placeholder="الاسم الأول" style="display: block;">
                </div>
                <div class="col-sm-3">
                    <input name="ctl00$ContentPlaceHolder1$FatherNameAr" type="text" id="ContentPlaceHolder1_FatherNameAr" class="LoginPagesContentText" oninput="checkOpenFileFields()" placeholder="اسم الأب" style="display: block;">
                </div>
                <div class="col-sm-3">
                    <input name="ctl00$ContentPlaceHolder1$GFatherNameAr" type="text" id="ContentPlaceHolder1_GFatherNameAr" class="LoginPagesContentText" oninput="checkOpenFileFields()" placeholder="اسم الجد" style="display: block;">
                </div>
                <div class="col-sm-3">
                    <input name="ctl00$ContentPlaceHolder1$FamilyNameAr" type="text" id="ContentPlaceHolder1_FamilyNameAr" class="LoginPagesContentText" oninput="checkOpenFileFields()" placeholder="اسم العائلة" style="display: block;">
                </div>
            </div>
            <br>
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblNameEn">الإسم إنجليزي</span>
                </div>
                <div class="col-sm-3">
                    <input name="ctl00$ContentPlaceHolder1$FirstNameEn" type="text" id="ContentPlaceHolder1_FirstNameEn" class="LoginPagesContentText" oninput="checkOpenFileFields()" placeholder="الاسم الأول" style="display: block;">
                </div>
                <div class="col-sm-3">
                    <input name="ctl00$ContentPlaceHolder1$FatherNameEn" type="text" id="ContentPlaceHolder1_FatherNameEn" class="LoginPagesContentText" oninput="checkOpenFileFields()" placeholder="اسم الأب" style="display: block;">
                </div>
                <div class="col-sm-3">
                    <input name="ctl00$ContentPlaceHolder1$GFatherNameEn" type="text" id="ContentPlaceHolder1_GFatherNameEn" class="LoginPagesContentText" oninput="checkOpenFileFields()" placeholder="اسم الجد" style="display: block;">
                </div>
                <div class="col-sm-3">
                    <input name="ctl00$ContentPlaceHolder1$FamilyNameEn" type="text" id="ContentPlaceHolder1_FamilyNameEn" class="LoginPagesContentText" oninput="checkOpenFileFields()" placeholder="اسم العائلة" style="display: block;">
                </div>
            </div>
            <br>
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblBirthDate">تاريخ الميلاد - ميلادي</span>
                </div>
                <input name="ctl00$ContentPlaceHolder1$dateOfBirthInput" type="date" id="ContentPlaceHolder1_dateOfBirthInput" class="form-control" oninput="checkOpenFileFields()">
            </div>
            <br>
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblAddress">العنوان</span>
                </div>
                <input name="ctl00$ContentPlaceHolder1$Street" type="text" id="ContentPlaceHolder1_Street" class="LoginPagesContentText" oninput="checkOpenFileFields()" placeholder="الشارع" style="display: block;">
                <input name="ctl00$ContentPlaceHolder1$District" type="text" id="ContentPlaceHolder1_District" class="LoginPagesContentText" oninput="checkOpenFileFields()" placeholder="الحي" style="display: block;">
                <input name="ctl00$ContentPlaceHolder1$City" type="text" id="ContentPlaceHolder1_City" class="LoginPagesContentText" oninput="checkOpenFileFields()" placeholder="المدينة" style="display: block;">
            </div>
            <br>
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblPhoneNumber">معلومات الإتصال</span>
                </div>
                <input name="ctl00$ContentPlaceHolder1$PhoneNumber" type="text" maxlength="10" id="ContentPlaceHolder1_PhoneNumber" class="LoginPagesContentText" oninput="checkOpenFileFields()" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" onblur="validatePhoneNumber()" placeholder="05xxxxxxxx رقم الجوال" style="display: block;">
                <span id="phoneNumberError" style="color: red; --darkreader-inline-color: #ff1a1a;" data-darkreader-inline-color=""></span>
                <!--this span for error message -->
            </div>
            <br>
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblGender">الجنس</span>
                </div>
                <select name="ctl00$ContentPlaceHolder1$ddlPatientsGender" id="ContentPlaceHolder1_ddlPatientsGender" class="form-control" oninput="checkOpenFileFields()" style="direction:rtl;">
		<option value="0">&lt;&lt;أنقر هنا لإختيار الجنس</option>
		<option value="1">ذكر</option>
		<option value="2">أنثى</option>

	</select>
            </div>
            <br>
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblMaritalStatus">الحالة الإجتماعية</span>
                </div>
                <select name="ctl00$ContentPlaceHolder1$ddlMaritalStatus" id="ContentPlaceHolder1_ddlMaritalStatus" class="form-control" oninput="checkOpenFileFields()" style="direction:rtl;">
		<option value="0">&lt;&lt;أنقر هنا لإختيار الحالة الإجتماعية</option>
		<option value="1">أعزب</option>
		<option value="2">متزوج</option>
		<option value="3">أرمل</option>
		<option value="4">مطلق</option>

	</select>
            </div>
            <br>
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblNationality">الجنسية</span>
                </div>
                <select name="ctl00$ContentPlaceHolder1$ddlNationality" id="ContentPlaceHolder1_ddlNationality" class="LoginPagesDropDownList form-control" oninput="checkOpenFileFields()" style="direction:rtl;">
		<option value="0">&gt;&gt; أنقر هنا لإختيار الجنسية</option>
		<option value="155">سعودي</option>
		<option value="55">أثيوبي</option>
		<option value="90">أردني</option>
		<option value="7">أرمينيا</option>
		<option value="53">إريتري</option>
		<option value="165">إسباني</option>
		<option value="8">أسترالي</option>
		<option value="1">أفغانستاني</option>
		<option value="49">إكوادوري</option>
		<option value="2">ألباني</option>
		<option value="65">ألماني</option>
		<option value="188">إماراتي</option>
		<option value="190">أمريكي</option>
		<option value="4">أندوري</option>
		<option value="83">أندونيسي</option>
		<option value="5">أنغولي</option>
		<option value="191">أورغواني</option>
		<option value="192">أوزباكستاني</option>
		<option value="186">أوغندي</option>
		<option value="187">أوكراني</option>
		<option value="84">إيراني</option>
		<option value="86">إيرلنداي</option>
		<option value="81">آيسلنداي</option>
		<option value="87">إيطالي</option>
		<option value="54">استوني</option>
		<option value="6">الأرجنتيني </option>
		<option value="19">البوسنة و الهرسك</option>
		<option value="122">الجبل الأسو </option>
		<option value="197">الجزر العذراء الأمريكي</option>
		<option value="196">الجزر العذراء البريطانية</option>
		<option value="47">الجمهورية الدومينيكية</option>
		<option value="29">الرأس الأخضر</option>
		<option value="199">الصحراء الغربية</option>
		<option value="153">المناطق</option>
		<option value="9">النمسا</option>
		<option value="140">باراغوايي</option>
		<option value="203">باكستاني</option>
		<option value="137">بالاوي</option>
		<option value="10">بحريني</option>
		<option value="21">برازيلي</option>
		<option value="144">برتغالي</option>
		<option value="22">بروني</option>
		<option value="189">بريطاني</option>
		<option value="13">بلجيكي</option>
		<option value="23">بلغاري</option>
		<option value="11">بنغلاديشي</option>
		<option value="139">بنمي</option>
		<option value="15">بنيني</option>
		<option value="17">بوتاني</option>
		<option value="20">بوتسواني</option>
		<option value="145">بورتو ريكو</option>
		<option value="24">بوركينا فاسو</option>
		<option value="25">بوروندي</option>
		<option value="143">بولوني</option>
		<option value="18">بوليفيا</option>
		<option value="61">بولينيزيا الفرنسية</option>
		<option value="141">بيروي</option>
		<option value="14">بيليزي</option>
		<option value="176">تايلندي</option>
		<option value="173">تايواني</option>
		<option value="177">تبتي</option>
		<option value="184">تركمانستاني</option>
		<option value="183">تركي</option>
		<option value="181">ترينيداد وتوباغو</option>
		<option value="31">تشادي</option>
		<option value="43">تشيكي</option>
		<option value="175">تنزاني</option>
		<option value="179">توغو</option>
		<option value="185">توفالي</option>
		<option value="182">تونسي</option>
		<option value="180">تونغا</option>
		<option value="178">تيمور الشرقية</option>
		<option value="48">تيمور الشرقية</option>
		<option value="67">جبل طارق</option>
		<option value="69">جرينلاندي</option>
		<option value="3">جزائري </option>
		<option value="129">جزر الأنتيل الهولندي</option>
		<option value="35">جزر القمر</option>
		<option value="16">جزر برمودا</option>
		<option value="71">جزر جوادلوب</option>
		<option value="162">جزر سليمان</option>
		<option value="56">جزر فارو</option>
		<option value="37">جزر كوك</option>
		<option value="114">جزر مارشال</option>
		<option value="88">جمايكي</option>
		<option value="30">جمهورية أفريقيا الوسطى</option>
		<option value="36">جمهورية الكونغو الديمقراطية</option>
		<option value="164">جنوب أفريقي</option>
		<option value="72">جوامي</option>
		<option value="45">جيبوتي</option>
		<option value="64">جيورجي</option>
		<option value="44">دنماركي</option>
		<option value="46">دومينيكي</option>
		<option value="150">رواندي</option>
		<option value="149">روسي</option>
		<option value="12">روسيا البيضاء</option>
		<option value="148">روماني</option>
		<option value="147">ريونيوني</option>
		<option value="201">زامبي</option>
		<option value="202">زمبابوي</option>
		<option value="39">ساحل العاج</option>
		<option value="154">سان مارينو</option>
		<option value="151">سانت كيتس ونيفس</option>
		<option value="152">سانت لوسيا</option>
		<option value="166">سريلانكي</option>
		<option value="51">سلفادوري</option>
		<option value="160">سلوفاكي</option>
		<option value="161">سلوفيني</option>
		<option value="159">سنغافوري</option>
		<option value="156">سنغالي</option>
		<option value="169">سوازيلندي</option>
		<option value="167">سوداني</option>
		<option value="172">سوري</option>
		<option value="168">سورينامي</option>
		<option value="170">سويدي</option>
		<option value="171">سويسري</option>
		<option value="158">سيراليوني</option>
		<option value="32">شيلي</option>
		<option value="157">صربي</option>
		<option value="163">صومالي</option>
		<option value="33">صيني</option>
		<option value="174">طاجيكستاني</option>
		<option value="85">عراقي</option>
		<option value="136">عُماني</option>
		<option value="62">غابوني</option>
		<option value="63">غامبي</option>
		<option value="66">غاني</option>
		<option value="70">غرينادي</option>
		<option value="73">غواتيمالي</option>
		<option value="60">غويانا الفرنسية</option>
		<option value="76">غياني</option>
		<option value="74">غيني</option>
		<option value="75">غينيا-بيساو</option>
		<option value="52">غينيي</option>
		<option value="193">فاتيكاني</option>
		<option value="59">فرنسي</option>
		<option value="138">فلسطيني</option>
		<option value="142">فليبيني</option>
		<option value="194">فنزويلي</option>
		<option value="58">فنلندي</option>
		<option value="195">فيتنامي</option>
		<option value="57">فيجي</option>
		<option value="42">قبرصي</option>
		<option value="146">قطري</option>
		<option value="97">قيرغيزستاني</option>
		<option value="91">كازاخستاني</option>
		<option value="130">كاليدوني</option>
		<option value="27">كاميروني</option>
		<option value="40">كرواتي</option>
		<option value="26">كمبودي</option>
		<option value="28">كندي</option>
		<option value="41">كوبا</option>
		<option value="95">كوري جنوبي</option>
		<option value="94">كوري شمالي</option>
		<option value="38">كوستاريكي</option>
		<option value="34">كولومبي</option>
		<option value="96">كويتي</option>
		<option value="93">كيريباتي</option>
		<option value="92">كيني</option>
		<option value="99">لاتفي</option>
		<option value="98">لاوسي</option>
		<option value="100">لبنانب</option>
		<option value="104">لتواني</option>
		<option value="105">لوكسمبورغي</option>
		<option value="103">ليبي</option>
		<option value="102">ليبيري</option>
		<option value="101">ليسوتي</option>
		<option value="115">مارتينيكي</option>
		<option value="106">ماكاوي</option>
		<option value="109">مالاوي </option>
		<option value="113">مالطي</option>
		<option value="112">مالي</option>
		<option value="110">ماليزي</option>
		<option value="118">مايكرونيزي </option>
		<option value="80">مجري</option>
		<option value="108">مدغشقري</option>
		<option value="50">مصري</option>
		<option value="123">مغربي</option>
		<option value="107">مقدوني</option>
		<option value="117">مكسيكي</option>
		<option value="111">ملديفي</option>
		<option value="121">منغولي</option>
		<option value="116">موريتاني</option>
		<option value="204">موريشيوس</option>
		<option value="124">موزمبيقي</option>
		<option value="119">مولدافي</option>
		<option value="120">موناكو</option>
		<option value="125">ميانماري</option>
		<option value="126">ناميبي</option>
		<option value="135">نرويجي</option>
		<option value="127">نيبالي</option>
		<option value="133">نيجري</option>
		<option value="134">نيجيري</option>
		<option value="132">نيكاراجوي</option>
		<option value="131">نيوزيلندي</option>
		<option value="77">هايتي</option>
		<option value="78">هندوراسي</option>
		<option value="82">هندي</option>
		<option value="128">هولندي</option>
		<option value="79">هونغ كونغ</option>
		<option value="198">والس وفوتونا </option>
		<option value="89">ياباني</option>
		<option value="200">يمني</option>
		<option value="68">يوناني</option>

	</select>
                
            </div>
            <br>
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblReligion">الديانة</span>
                </div>
                <select name="ctl00$ContentPlaceHolder1$ddlReligion" id="ContentPlaceHolder1_ddlReligion" class="form-control" oninput="checkOpenFileFields()" style="direction:rtl;">
		<option value="0">&lt;&lt;أنقر هنا لإختيار الديانة</option>
		<option value="1">مسلم</option>
		<option value="2">مسيحي</option>
		<option value="3">بوذي</option>
		<option value="4">هندوسي</option>
		<option value="5">أخرى</option>

	</select>
            </div>
            <br>
            
            <div class="row">
                <div class="col-sm-12 FormSubTitles">
                    <span id="ContentPlaceHolder1_lblPreferedLanguage">اللغة المفضلة</span>
                </div>
                <select name="ctl00$ContentPlaceHolder1$ddlPreferedLanguage" id="ContentPlaceHolder1_ddlPreferedLanguage" class="form-control" oninput="checkOpenFileFields()" style="direction:rtl;">
		<option value="0">&lt;&lt;أنقر هنا لإختيار اللغة المفضلة</option>
		<option value="1">العربية</option>
		<option value="2">الإنجليزية</option>

	</select>
            </div>
            <br>
            
            


            

            

            

            

            

            

            
            

            <!----------------------------------------------------------------Send Button---------------------------------------------------------------->
            <br>
            <input type="submit" name="ctl00$ContentPlaceHolder1$btnSend" value="إرسال الطلب"
             onclick="javascript:WebForm_DoPostBackWithOptions(new WebForm_PostBackOptions(&quot;ctl00$ContentPlaceHolder1$btnSend&quot;
             , &quot;&quot;, true, &quot;&quot;, &quot;&quot;, false, false))" id="ContentPlaceHolder1_btnSend" 
             class="btn LoginPagesSubmitButton" style="display: block;">
            <br>
            <!----------------------------------------------------------------Send Button---------------------------------------------------------------->

            <div class="row">
                <div class="col-sm-12 chk">
                    <span id="ContentPlaceHolder1_MessageLabel" style="font-weight: bold; color: red; font-size: 16px; text-align: center; --darkreader-inline-color: #ff1a1a;" data-darkreader-inline-color=""></span>
                </div>
            </div>

        </div>
    
</div>


    <div id="ConditionsMessage" class="modal fade" aria-hidden="true" data-keyboard="false" data-backdrop="static" role="dialog" style="display: none;">
        <div class="modal-dialog">

            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">
                        <span id="ContentPlaceHolder1_TitleLabel">شروط اهلية تلقي العلاج في مستشفى جامعة الملك عبدالعزيز</span>
                    </h4>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-xs-12">
                            <p style="direction: rtl;">
            1- تقبل <span style="font-weight:bold;text-decoration:underline;">فقط</span> طلبات العلاج الإلكترونية عبر تعبئة نموذج طلب العلاج على موقع "شفاء" الخاص بمستشفى جامعة الملك عبدالعزيز بصورة كاملة ، مع رفع المستندات والوثائق المطلوبة عبر الموقع .
        </p>
        <p style="direction: rtl;">
            2- وجود تقرير طبي حديث لطالب العلاج لا يتجاوز تاريخه
            <span style="font-weight:bold;text-decoration:underline;">شهر واحد</span> .
        </p>
        <p style="direction: rtl;">
            3- يجب ألا يكون المريض منوم حاليا في مستشفى آخر.
        </p>
        <p style="direction: rtl;">
            4- بالضغط على موافق فـ أنت/ي توافق على الشروط والأحكام لمستشفى جامعة الملك عبدالعزيز.
        </p>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <input type="submit" name="ctl00$ContentPlaceHolder1$btnCloseConditions" value="موافق"
                     onclick="return ClosePopupWindow('ConditionsMessage');
                     WebForm_DoPostBackWithOptions(new WebForm_PostBackOptions(&quot;ctl00$ContentPlaceHolder1$btnCloseConditions&quot;
                     , &quot;&quot;, true, &quot;&quot;, &quot;&quot;, false, false))" id="ContentPlaceHolder1_btnCloseConditions"
                      class="btn btn-danger">
                </div>
            </div>

        </div>
    </div>

            </div>

                </div>

             </div>


         <!-- footer begin here  -->

     <div class="container">

      

        <div class="row">
            <div class="col-xs-12" style="text-align: center; color: rgb(109, 129, 135); --darkreader-inline-color: #9b9285;" data-darkreader-inline-color="">
                <h4>
                <span id="copyrightdiv">جميع الحقوق محفوظة لإدارة تقنية المعلومات بمستشفى جامعة الملك عبد العزيز @ 2017</span>
                    </h4>
                
            </div>
        </div>

    </div>



          </form>
    <script src="assets/js/jquery-3.2.1.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jsPopupWindow.js"></script>
    <script src="assets/plugins/bootstrap-fileinput/bootstrap-fileinput.js"></script>

      <script type="text/javascript">
          $(function () {
              var tabName = $("[id*=TabName]").val() != "" ? $("[id*=TabName]").val() : "personal";
              $('#Tabs a[href="#' + tabName + '"]').tab('show');
              $("#Tabs a").click(function () {
                  $("[id*=TabName]").val($(this).attr("href").replace("#", ""));
              });
          });
</script>

     
    <script type="text/javascript">
        // Function to check if the pop-up should be shown
        function shouldShowPopup() {
            var popupCookie = getCookie("PopupShown");
            return popupCookie == null || popupCookie !== "true";
        }

        // Function to set the pop-up cookie
        function setPopupCookie() {
            var expirationDate = new Date();
            expirationDate.setSeconds(expirationDate.getSeconds() + 30); // Adjust the expiration time as needed

            document.cookie = "PopupShown=true;expires=" + expirationDate.toUTCString() + ";path=/";
        }

        // Function to get the value of a cookie by name
        function getCookie(name) {
            var cookies = document.cookie.split(';');
            for (var i = 0; i < cookies.length; i++) {
                var cookie = cookies[i].trim();
                if (cookie.indexOf(name + '=') === 0) {
                    return cookie.substring((name + '=').length, cookie.length);
                }
            }
            return null;
        }

        // Show the pop-up if needed
        if (shouldShowPopup()) {
            ShowPopup('0', 'ConditionsMessage');
            setPopupCookie();
        }
    </script>


     




      </body>