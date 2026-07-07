<?php
//end
/*
$parse = parse_ini_file('../includes/submission_grade.ini', FALSE, INI_SCANNER_RAW);
$config = $parse['date'];
$result = explode('|', $config);
$exam = $result[0];
$open = $result[1];
$close = $result[2];
*/


require_once '../includes/mysqli_conn.php';
require '../includes/user-access.php';
session_start();

// 1️⃣ Get the latest semester & school year from enrolment
$sql_latest = "
    SELECT syear, semester
    FROM enrolment
    WHERE course LIKE 'BACHELOR%'
    ORDER BY 
        syear DESC,
        CASE semester
            WHEN '2nd' THEN 2
            WHEN '1st' THEN 1
            ELSE 0
        END DESC
    LIMIT 1
";

$res_latest = $conn_i->query($sql_latest);

if ($res_latest && $res_latest->num_rows > 0) {
    $latest = $res_latest->fetch_assoc();

    $school_year = $latest['syear'];
    $semester    = $latest['semester'];

    // Save into session
    $_SESSION['ins-yr']  = $school_year;
    $_SESSION['ins-sem'] = $semester;
} else {
    die("No enrolment data found.");
}


// 2️⃣ Query PRELIM open date and FINAL close date
$sql = "
    SELECT 
        (SELECT open_date 
         FROM submission_dates 
         WHERE school_year = ? 
           AND semester = ? 
           AND exam = 'prelim' 
         LIMIT 1) AS open_date,
        (SELECT close_date 
         FROM submission_dates 
         WHERE school_year = ? 
           AND semester = ? 
           AND exam = 'final' 
         LIMIT 1) AS close_date
";
$stmt = $conn_i->prepare($sql);
$stmt->bind_param("ssss", $school_year, $semester, $school_year, $semester);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// Validate close_date exists
if (empty($data['close_date'])) {
    die('Close date not set for FINAL exam.');
}

$exam   = "FINAL";
$today   = date('Y-m-d'); // today's date
$close  = $data['close_date'];
// FIX #1: flipTimer needs full datetime (YYYY-MM-DD HH:MM:SS)
if (strlen($close) == 10) { // If only date (YYYY-MM-DD), add time
    $close = $close . ' 23:59:59';
}
$seyear = $school_year;
$semes  = $semester;
// Use session or fallback to variable

$instruct_id = $_SESSION['teach_id'];
$instruct_access = instruct_user_access($instruct_id, $conn_i);

//start
?>




<link rel="stylesheet" href="../css/flipTimer.css" />
<link rel="stylesheet" href="../css/teacher_sidebar.css" type="text/css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- SweetAlert2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<style>
  /* Sweetalert Design*/

.swal2-title-custom {
  font-size: 2rem !important;
  font-weight: bold !important;
  font-weight: 600 !important;
  color: #333 !important;
}

.swal2-popup-custom {
  border-radius: 20px !important;
  box-shadow: 0 5px 25px rgba(0,0,0,0.2) !important;
}

.swal2-confirm-custom {
  font-size: 1rem !important;
  padding: 10px 25px !important;
  border-radius: 8px !important;
}

.swal2-cancel-custom {
  font-size: 1rem !important;
  padding: 10px 25px !important;
  border-radius: 8px !important;
}


/* For the body text */
.swal2-popup-custom .swal2-html-container {
    font-size: 1.2rem !important; /* default is ~1rem */
    line-height: 1.6;
}

/* Optional: make buttons bigger */
.swal2-confirm-custom, 
.swal2-cancel-custom {
    font-size: 1rem !important;
    padding: 0.6em 1.5em;
}


</style>
<div class="sidebar" data-color="white">
        <!--
          Tip 1: You can change the color of the sidebar using: data-color="blue | green | orange | red | yellow"
      -->
    <div id="timer" class="flipTimer" style="margin-top: 30px;">
          <!--<?php
         if($datetostart > $today){
            $label = 'Submission Date';
          }else{
            $label = 'Submission Date';
          }
          ?> -->
        <label style="color: rgba(255, 255, 255, 1);"></label><br>
        <div class="days" style="position: relative;">
          <label style="position:absolute;bottom:25px;color:#fff;font-size:15px;">Days</label>
        </div>
        <div class="hours" style="position: relative;">
          <label style="position:absolute;bottom:25px;color:#fff;font-size:15px;">Hrs</label></div>
        <div class="minutes" style="position: relative;">
          <label style="position:absolute;bottom:25px;color:#fff;font-size:15px;">Min.</label></div>
        <div class="seconds" style="position: relative;">
          <label style="position:absolute;bottom:25px;color:#fff;font-size:15px;">Sec.</label></div>
    </div>
    <div class="logo" style="text-align: center;">
      <a class="simple-text logo-normal">
       Submission Time
      </a>
      <a style="color: maroon; font-weight: bold;">
        <?php if($exam == 'sfinal')
        {
          $textexam = 'semi-finals';
          echo strtoupper($textexam);
        }
        else
        {
          echo strtoupper($exam);
        }
      ?>
      </a>
    </div>
    <div class="sidebar-wrapper ps ps--active-y" id="sidebar-wrapper">
      <ul class="navi">
        <?php if($passwordcheck != 'myPassword'){?>
        <li class="">

          <a class="" href="instructor_load.php">
              <i class="now-ui-icons business_badge"></i>
              <p><i class="fa fa-book" aria-hidden="true"></i> Instructor Load</p>
          </a>
        </li>
        <h6 style="text-align: center;"><?php    echo 'Current Sem:     '.$semester.' | Year: '.$school_year; ?></h6>
      <?php }?>
       <?php if(isset($_GET['id'])){?>
        <ul class="subnav" style="overflow-y: scroll;max-height: 360px;">
           <?php
          $sql_msubj = "SELECT * FROM subjects WHERE instructor = '".$userid."' AND semester = '".$_GET['sem']."' AND year_offered = '".$_GET['year']."'";
          $qry_msubj = $conn_i->query($sql_msubj);
              while($infoTitle1 = $qry_msubj->fetch_assoc()){
                  $title1 = $infoTitle1['title'];
                  $description1 = $infoTitle1['description'];
                  $units1 = $infoTitle1['units'];
                  $days1 = $infoTitle1['days'];
                  $days2 = $infoTitle1['days2'];
                  $daysched = $days2==0?$days1:$days1.' | '.$days2;
                  $time1 = $infoTitle1['time'];
                  $time2 = $infoTitle1['time2'];
                  $timeched = $time2==0?$time1:$time1.' | '.$time2;
                  $room1 = $infoTitle1['room'];
                  $syear1 = $infoTitle1['year_offered'];
                  $semester1 = $infoTitle1['semester'];
                  if($semester1 == "firstSem"){
                   $semester1 = "1st";
                  }elseif($semester1 == "secondSem"){
                    $semester1 = "2nd";
                  }else{
                    $semester1 = "Summer";
                  }
                  if($infoTitle1['id'] == $_GET['subid']){$style = 'style="color: green !important;"';}else{$style='';};
                  ?>
              <li>
                <a href="gradesheet_check.php?id=<?php echo $title1.'@@@'.$syear1.'@@@'.$semester1.'@@@'.$days1.'@@@'.$days2.'@@@'.$time1.'@@@'.$time2.'@@@'.$room1.'@@@'.$description1.'@@@'.$units1; ?>&subid=<?php echo $infoTitle1['id'];?>&year=<?php echo $_GET['year'];?>&sem=<?php echo $_GET['sem'];?>">
                    <i class="now-ui-icons business_badge"></i>
                    <!-- <p <?php echo $style;?>><?php echo ucwords($title1).' - '.$units1.', '.$daysched.' <br>'.$timeched.'';?></p> -->
                     <p><b>Subject ID:</b> <i><?php echo $infoTitle1['id']; ?></i></p>
                    <p <?php echo $style;?>><?php echo ucwords($title1).' - '.$daysched.' <br>'.$timeched.'';?></p>
                </a>
              </li>

      <?php }?></ul><?php }?>
        <!-- <li class="">
          <a class="" href="settings.php">
              <i class="now-ui-icons education_agenda-bookmark"></i>
              <p><i class="fa fa-cog"></i> Settings</p>
          </a>
        </li> -->
        <?php if(in_array("ecr_reports_nav", $instruct_access)){ ?>
          <li class="">
            <a class="" href="grade-submission-reports.php">
              <i class="now-ui-icons education_agenda-bookmark"></i>
              <p><i class="fa fa-bar-chart" aria-hidden="true"></i> ECR Reports</p>
            </a>
          </li>
        <?php } ?>

        <!-- <li class="btn-logout">
          <a class="" href="javascript:void(0)">
            <i class="now-ui-icons education_agenda-bookmark"></i>
            <p><i class="fa fa-sign-out" aria-hidden="true"></i>Logout</p>
          </a>
        </li> -->

      </ul>
    </div>
  </div>
  <?php
    require '../php-file/modal/confirm-class-modal.php';
  ?>

  <!-- Load flipTimer from CDN (jsdelivr serves GitHub files) -->
  <script src="https://cdn.jsdelivr.net/gh/object505/jQuery-FlipTimer@master/jquery.flipTimer.js"></script>
  <script type="module" src="../js/logout.js"></script>
  <?php
  // FIX #3: REMOVED duplicate query - we already have correct semester from above
  // No need to re-query enrolment with wrong ordering
  ?>
  <script>
  // Debug: Check the close date value
  console.log('Close date:', '<?php echo $close; ?>');
  
  // Wait for flipTimer plugin to load
  var flipTimerRetryCount = 0;
  var flipTimerMaxRetries = 50; // Max 5 seconds (50 * 100ms)
  
  function initFlipTimer() {
    // Check if jQuery is available
    if (typeof jQuery === 'undefined' || typeof $ === 'undefined') {
      console.error('jQuery is not loaded');
      return;
    }
    
    // Check if flipTimer plugin is loaded
    if (typeof $.fn.flipTimer === 'undefined') {
      flipTimerRetryCount++;
      if (flipTimerRetryCount >= flipTimerMaxRetries) {
        console.error('flipTimer plugin failed to load after ' + flipTimerMaxRetries + ' attempts. Please ensure ../js/jquery.flipTimer.js exists.');
        return;
      }
      // Retry after 100ms if plugin hasn't loaded yet
      setTimeout(initFlipTimer, 100);
      return;
    }
    
    // Initialize flipTimer
    try {
      $('.flipTimer').flipTimer({
        direction: 'down',
        date: '<?php echo $close; ?>',
        callback: function () {
          console.log('Countdown finished');
        }
      });
      console.log('flipTimer initialized successfully');
    } catch(e) {
      console.error('Error initializing flipTimer:', e);
    }
  }
  
  // Start initialization when document is ready
  if (typeof jQuery !== 'undefined') {
    $(document).ready(function () {
      initFlipTimer();
    });
  } else {
    // Fallback: wait for window load
    window.addEventListener('load', function() {
      initFlipTimer();
    });
  }

$(function(){
//start
const navi = $('.navi li').toArray();
$('.navi li').removeClass('act');
if(getPageName() == 'instructor_load.php' || getPageName() == 'grade_entry.php'){
  $(navi[0]).addClass('act');
}else if(getPageName() == 'settings.php'){
  $(navi[1]).addClass('act');
}else if(getPageName() == 'grade-submission-reports.php'){
  $(navi[2]).addClass('act');
}

function getPageName() {
    return window.location.pathname.split('/').pop(); // Get the pathname and extract the last part
}
//end
});
  </script>
