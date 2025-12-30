<?php
// Settings
include 'year.php'; //Year Setup

//English
$startdate_en = $_POST['start-date-en'];
$enddate_en = $_POST['end-date-en'];
$oneday_check=$_POST['one-day'];
//Arabic Start
$startdate_ar = $_POST['start-date-ar'];
$startday_ar = $_POST['start-day-ar'];
$startmonth_ar = $_POST['start-month-ar'];

//Arabic End
$enddate_ar = $_POST['end-date-ar'];
$endday_ar = $_POST['end-day-ar'];
$endmonth_ar = $_POST['end-month-ar'];

//Extract Start Month
$start_month_en = date("F", strtotime($startdate_en));
//Extract Start Date
$start_day_en = date("jS", strtotime($startdate_en));
//Extract End Month
$end_month_en = date("F", strtotime($enddate_en));
//Extract End Date
$end_day_en = date("jS", strtotime($enddate_en));

//Weekdays Create
$days_start = date("w", strtotime($startdate_en));
$days_end = date("w", strtotime($enddate_en));
$weekdays = array("Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"); // Select Week Days bu index
$mydays_start = $weekdays[$days_start]; // Start Days
$mydays_end = $weekdays[$days_end]; // End Days

if (isset($_POST['one-day'])) {
        //If promotion Only For One Day
    $resualt_arabic = 'يسري هذا العرض لمدة يوم واحد – '.$startday_ar.' '.$startdate_ar.' '.$startmonth_ar.' ١٤٤١هـ أو حتى نفاذ الكمية';
    $resualt_english = 'This offer is valid for one day only – '.$mydays_start.' '.$start_day_en.' '.$start_month_en.' '.$year_english.' or while stocks last';
    
    $display = "none"; // Hide
} else {
   $resualt_arabic = 'يسري هذا العرض من '.$startday_ar.' '.$startdate_ar.' '.$startmonth_ar.' إلى '.$endday_ar.' '.$enddate_ar.' '.$endmonth_ar.' ١٤٤١هـ أو حتى نفاذ الكمية';
   $resualt_english = 'Offers valid from '.$mydays_start.' '.$start_day_en.' '.$start_month_en.' to '.$mydays_end.' '.$end_day_en.' '.$end_month_en.' '.$year_english.' or while stocks last';
  
   $display = "block"; // Hide
}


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

<body>
    <section class="d-flex align-items-center" id="resualt" style="width:100%;min-width:100vh;">
        <div class="container">
            <h4>Input Data :</h4>
            <h5>Promo Start Date : <?php echo $startdate_en; ?></h5>
            <h5 style="display:<?php echo $display; ?>;">Promo End Date &nbsp; : <?php echo $enddate_en; ?></h5>
            <hr>
            <h4 id="resualt-title">Your Result :</h4>
          
            <div class="row">
                <div class="col">
                    <h5 id="text-arabic" class="text-center"><?php echo $resualt_arabic; ?><br></h5>
                </div>
                <div class="col-md-12" id="resualt-box">
                    <h5 id="text-english" class="text-center"><?php echo $resualt_english; ?></h5>
                </div>
                <div class="col-md-12 float-right" id="resualt-box">
                  <a class="btn btn-danger" role="button" href="index.php">Go Back</a>
              </div>
            </div>
          
          
        </div>
    </section>
    <div class="footer" style="background-color:rgb(0,133,45);">
        <p style="margin-top:13px;">Developed By Chinthaka Deshapriya</p>
    </div>
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
</body>

</html>