<?php
//Settings
include 'year.php';
    
/*Version Info
 v1 - (2018)
 Demo Release
 v2 - (2018)
 Year and veriable data get from out side file
 v3 - (2019 - 1)
 Open New Page after submit form
 
 */
    
    
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo Date Gen</title>
    <link rel="icon" type="image/png" href="favicon.png" />
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Raleway">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body style="height:648px;">
    <form target="_blank" style="margin-top:52px;" method="post" action="view.php">
<h3 class="text-center form-title">Promo Day Generate</h3>
        <div class="container" id="formbox" style="max-width:967px;width:600px;">
            <div class="form-row">
              <div class="col-md-12">
                    <div class="form-group"><label class="one-day">One Day Promo &nbsp;</label>
                      <input type="checkbox" name="one-day" value="oneday" id="myCheck"  onclick="myFunction()"></div>
                </div>
                <div class="col-sm-6 col-md-6">
                    <div class="form-group"><label>Start Date<span class="lang-en">En</span></label>
                      <input class="form-control" type="date" name="start-date-en" data-date="" data-date-format="DD MMMM YYYY" ></div>
                </div>
             
                <div class="col-sm-6 col-md-6" id="hide1" style="display:block;">
                    <div class="form-group"><label>End Date<span class="lang-en">En</span></label>
                      <input class="form-control" type="date" name="end-date-en"></div>
                </div>
      
                <div class="col-md-12">
                    <hr>
                </div>
                <div class="col-sm-4 col-md-4">
                    <div class="form-group"><label>Start Date<span class="lang-ar">Ar</span></label>
                      <input class="form-control arabic-input" type="text" name="start-date-ar" maxlength="2"></div>
                </div>
                <div class="col-sm-4 col-md-4">
                    <div class="form-group"><label>Start Day<span class="lang-ar">Ar</span></label>
                      <select class="form-control" name="start-day-ar">
                        <optgroup label="Select Day">
                          <option value="الأحد" selected="">Sunday	الأحد</option>
                          <option value="الاثنين">Monday	الاثنين</option>
                          <option value="الثلاثاء">Tuesday	الثلاثاء</option>
                          <option value="الأربعاء">Wednesday	الأربعاء</option>
                          <option value="الخميس">Thursday 	الخميس</option>
                          <option value="الجمعة">Friday	الجمعة</option>
                          <option value="السبت">Saturday	السبت</option>
                        </optgroup>
                      </select>
                  </div>
                </div>
                <div class="col-sm-4 col-md-4">
                    <div class="form-group"><label>Start Month<span class="lang-ar">Ar</span></label>
                      <select class="form-control" name="start-month-ar">
                        <optgroup label="Select Month Arabic">
                          <option value="محرم" selected="">Muḥarram محرم</option>
                          <option value="صَفَر">Ṣafar صَفَر</option>
                          <option value="رَبِيع ٱلْأَوَّل">Rabī‘ al-awwal رَبِيع ٱلْأَوَّل</option>
                          <option value="رَبِيع الثاني">Rabī‘ ath-thānī رَبِيع الثاني</option>
                          <option value="جُمَادَىٰ ٱلْأُولَىٰ">Jumādá al-ūlá جُمَادَىٰ ٱلْأُولَىٰ</option>
                          <option value="جُمَادَىٰ الثاني">Jumādá al-ākhirah جُمَادَىٰ الثاني</option>
                          <option value="رَجَب">Rajab رَجَب</option>
                          <option value="شَعْبَان">Sha‘bān شَعْبَان</option>
                          <option value="رَمَضَان">Ramaḍān رَمَضَان</option>
                          <option value="شَوَّال">Shawwāl شَوَّال</option>
                          <option value="ذُو ٱلْقَعْدَة">Dhū al-Qa‘dah ذُو ٱلْقَعْدَة</option>
                          <option value="ذُو ٱلْحِجَّة">Dhū al-Ḥijjah ذُو ٱلْحِجَّة</option>
                        </optgroup>
                      </select>
                  </div>
                </div>
              
            
              
                 <div class="col-sm-4 col-md-4" id="hide2" style="display:block;">
                    <div class="form-group"><label>End Date<span class="lang-ar">Ar</span></label>
                      <input class="form-control arabic-input" type="text" name="end-date-ar" maxlength="2"></div>
                </div>
                <div class="col-sm-4 col-md-4" id="hide3" style="display:block;">
                    <div class="form-group"><label>End Day<span class="lang-ar">Ar</span></label>
                      <select class="form-control" name="end-day-ar"><optgroup label="Select Day">
                        <option value="الأحد" selected="">Sunday	الأحد</option>
                        <option value="الاثنين">Monday	الاثنين</option>
                        <option value="الثلاثاء">Tuesday	الثلاثاء</option>
                        <option value="الأربعاء">Wednesday	الأربعاء</option>
                        <option value="الخميس">Thursday 	الخميس</option>
                        <option value="الجمعة">Friday	الجمعة</option>
                        <option value="السبت">Saturday	السبت</option>
                        </optgroup>
                      </select>
                  </div>
                </div>
                <div class="col-sm-4 col-md-4" id="hide4" style="display:block;">
                    <div class="form-group"><label>End Month<span class="lang-ar">Ar</span></label>
                      <select class="form-control" name="end-month-ar">
                        <optgroup label="Select Month Arabic">
                          <option value="محرم" selected="">Muḥarram محرم</option>
                          <option value="صَفَر">Ṣafar صَفَر</option>
                          <option value="رَبِيع ٱلْأَوَّل">Rabī‘ al-awwal رَبِيع ٱلْأَوَّل</option>
                          <option value="رَبِيع الثاني">Rabī‘ ath-thānī رَبِيع الثاني</option>
                          <option value="جُمَادَىٰ ٱلْأُولَىٰ">Jumādá al-ūlá جُمَادَىٰ ٱلْأُولَىٰ</option>
                          <option value="جُمَادَىٰ الثاني">Jumādá al-ākhirah جُمَادَىٰ الثاني</option>
                          <option value="رَجَب">Rajab رَجَب</option>
                          <option value="شَعْبَان">Sha‘bān شَعْبَان</option>
                          <option value="رَمَضَان">Ramaḍān رَمَضَان</option>
                          <option value="شَوَّال">Shawwāl شَوَّال</option>
                          <option value="ذُو ٱلْقَعْدَة">Dhū al-Qa‘dah ذُو ٱلْقَعْدَة</option>
                          <option value="ذُو ٱلْحِجَّة">Dhū al-Ḥijjah ذُو ٱلْحِجَّة</option>
                        </optgroup>
                      </select>
                  </div>
                </div>
              
              
               
                <div class="col-md-6"><input type="submit" class="btn btn-primary" value="GENARATE"></div>
              
                <hr>
                <br>
    <a href="..\\"><p>Auto Adjust</p></a>
                
            </div>
        </div>
    </form>
    


    <div class="footer" style="background-color:rgb(0,133,45);">
        <p style="margin-top:13px;">Developed By Chinthaka Deshapriya &nbsp;© 2018</p>
    </div>
  
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
  
<script>
function myFunction() {
    var checkBox = document.getElementById("myCheck");
    var text = document.getElementById("hide1");
    if (checkBox.checked == true){
        text.style.display = "none";
    } else {
       text.style.display = "block";
    }
  
  var text = document.getElementById("hide2");
    if (checkBox.checked == true){
        text.style.display = "none";
    } else {
       text.style.display = "block";
    }
  
  var text = document.getElementById("hide3");
    if (checkBox.checked == true){
        text.style.display = "none";
    } else {
       text.style.display = "block";
    }
  
  var text = document.getElementById("hide4");
    if (checkBox.checked == true){
        text.style.display = "none";
    } else {
       text.style.display = "block";
    }
}
  

</script>
</body>

</html>
