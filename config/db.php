<!DOCTYPE html>
<html
  lang="ar"
  class="light-style layout-menu-fixed"
  dir="rtl"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>   
    <title>Test</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/apex-charts/apex-charts.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="../assets/js/config.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>  

  </head>

  <body>

<style>
body{
  font-family: system-ui !important;
}
  aside#layout-menu{
    right: 0;
  }
  /* ----content -------*/
  .layout-page {
    /* left: 0; */
    margin-right: 290px;
    margin-left: 0;
    width: 266px;
    padding-left: 40px !important;
    margin-top: -12px !important;
}
.text-muted {
    --bs-text-opacity: 1;
    /* color: #a1acb8 !important; */
    font-size: larger;
    /* font-weight: bold; */
    font-weight: bold !important;
    color: #00000099 !important;
    margin-right: 28px;
    }

h4 {
    font-size: 1.2rem;
}

/* -----navbaar -------*/
nav#layout-navbar {
    width: 960px;
    height: 103px;
    margin-right: 14px;
}

.navbar-nav.align-items-center {
    margin-right: 661px;
  }

a.Dashboard2 {
    color: black;
    margin-top: 9px;
    font-size: 18px;
    font-weight: 700;
    margin-right: 8px;
    cursor: pointer;
}

a.Dashboard2:hover {
    color: #00000080;
}
nav#layout-navbar {
    width: 1017px;
    height: 100px;
    margin-right: -5px;
    margin-top: -1;
    /* margin-top: -1px; */
}
/* Style the tab */
.tab {
  overflow: hidden;
  
}

/* Style the buttons inside the tab */
.tab button {
  float: left;
  border: none;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  transition: 0.3s;
  font-size: 17px;
}

/* Change background color of buttons on hover */
.tab button:hover {
  background-color: #ddd;
}

/* Create an active/current tablink class */
.tab button.active {
  background-color: #ccc;
}

/* Style the tab content */
.tabcontent {
  display: none;
  padding: 6px 12px;
  border-top: none;
  margin-right: 51px;
  margin-top: 21px;
}
/* .btn-primary {
  color: #3a3838;
  background-color: #dde9d5;
  border-color: #767676;
  box-shadow: 0 0.125rem 0.25rem 0 rgb(105 108 255 / 40%);
  width: 225px;
  margin-right: 17px;
} */

button#myBtn {
  border: none;
  background-color: #dde9d5;
}
button#myBtn:hover {
  border: none;
  background-color: #dde9d5;
}
.btn-primary:hover {
  border: none;
  background-color: #dde9d5;
  color: black;
}
span.fa.fa-plus.hidden-sm.hidden-xs {
  color: black;
}

button#myBtn {
    border: none;
    background-color: #dde9d5 !important;
    color: #3a3838;
}
span.fa.fa-plus.hidden-sm.hidden-xs {
    color: #3a3838;
}

/* @media (min-width: 768px) */
.col-md-10 {
    flex: 0 0 auto;
    width: 83.33333333%;
    float: left;
    margin-top: -24px;
    /* margin-right: -23px; */
    /* margin-right: 86px; */
    padding-right: 36px;
}




p,
label {
    font: 1rem 'Fira Sans', sans-serif;
}

input {
    margin: 0.4rem;
}

.person {
    margin-right: 143px;
    margin-top: -24px;
}

.jobs {
    margin-right: 233px;
    margin-top: -27px;
}

.personal{
  cursor: pointer;
}
.job{
  cursor: pointer;
}

div#customer_type {
    color: black;
    /* font-family: Arial, Helvetica, sans-serif; */

}


.modal-body {
    color: black;
    /* font-family: Arial, Helvetica, sans-serif; */
}


/* #newwwwwwwwwwwwwwwwwwwwwwwwwwwwwww */




button.dropbtn.menu-link.menu-toggle {
    padding-left: 15px;
    /* padding-right: 9px; */
}

form.names {
    margin-right: 145px ;
    margin-top: -37px;
    border-block-width: -6px;
}

i.fa.fa-user.fa-lg.contact {
    padding-left: 3px !important;
    margin-right: 30px !important;
    margin-top: 21px !important;
}
input.namee {
    height: 45px;
    border: outset;
    border-color: #efebeb;
    margin-top: -12px;
}

form.names2 {
    margin-right: 62px ;
    margin-top: -45px;
    /* font-family: Arial, Helvetica, sans-serif; */
      
}
input.namee2 {
    height: 45px;
    border: outset;
    border-color: #efebeb;
    width: 420px;
    margin-right: 7px;
    margin-top: -15px;
}

form.names3 {
    margin-right: 87px ;
    margin-top: -45px;
    font-family: Arial, Helvetica, sans-serif;
      
}
input.namee3 {
    height: 45px;
    border: outset;
    border-color: #efebeb;
    width: 420px;
    margin-right: 7px;
    margin-top: -15px;
}
form.names4 {
    margin-right: 87px ;
    margin-top: -45px;
    font-family: system-ui;
      
}
input.namee4 {
    height: 45px;
    border: outset;
    border-color: #efebeb;
    width: 418px;
    margin-right: 7px;
    margin-top: -15px;
    border-radius: 5px;
}

label.country {
    margin-right: 110px;
    margin-top: 15px;
    font-family: system-ui;
}


.success {
  background-color:#46a049 ;
  width: 97px;
  font-size: 22px;
} 
.success:hover {
  background-color: #5cb85c;
  }
  button.btn.success {
    color: beige;
    margin-top: 11px !important;
    margin-right: 466px;
}
input#fname {
    margin-right:20px;
    /* margin-top: -83px; */
    width: 197px;
    border-radius: 6px;
}
.newcustomer {
    font-size: 24px;
    /* margin-left: 844px; */
    /* font-size: xx-large; */
    color: #fffffff7;
    /* text-align: center; */
    /* text-align: right; */
    margin-left:710px;
    margin-top: 19px;
    /* font-family: arial; */
    font-size: x-large;
    right: 0;
}
 
/* The Modal (background) */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    padding-top: 100px; /* Location of the box */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
    position: relative;
    background-color: #fefefe;
    margin: auto;
    padding: 0;
    border: 1px solid #888;
    width: 69%;
    box-shadow: 0 4px 8px 0 rgb(0 0 0 / 20%), 0 6px 20px 0 rgb(0 0 0 / 19%);
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.4s;
    animation-name: animatetop;
    animation-duration: 0.4s;
    margin-right: 335px;
    margin-top: 38px;
    font-family: system-ui !important;
}



/* Add Animation */
@-webkit-keyframes animatetop {
    from {top:-300px; opacity:0} 
    to {top:0; opacity:1}
}

@keyframes animatetop {
    from {top:-300px; opacity:0}
    to {top:0; opacity:1}
}

/* The Close Button */
.close {
    color: #fffffff7;
    float: right;
    font-size: 28px;
    font-weight: bold;
    left: 0%;
}

.close:hover,
.close:focus {
    color: #00000070;
    text-decoration: none;
    cursor: pointer;
}

.modal-header {
padding: 2px 16px;
background-color: #5cb85c;
color: #fffffff7;

}

.modal-body {
    padding: 2px 16px;
}

.modal-footer {
    padding: 2px 16px;
    background-color: #5cb85c;
    color: white;
}

h4 {
    color: #000000b5;
    font-weight: 600;
}

input#country {
    height: 48px;
    border: outset;
    border-color: #efebeb;
    width: 419px;
}

label.name1 {
    margin-right: 30px;
    /* padding-bottom: 5px; */
    /* margin-bottom: -9px; */
}

label.name2 {
    margin-right: 32px;
    margin-top: 4px;
}


              
.col-md-2 {
flex: 0 0 auto;
width: 16.66666667%;
margin-top: 8px;
margin-right: 93px;
padding-left: 0px; 
/* margin-left: -43px; */
font-weight: 600;
font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
} 

.person {
    margin-right: 143px;
    margin-top: -24px;
}
          
.tabcontent {
    display: none;
    padding: 6px 12px;
    border-top: none;
    margin-right: 51px;
    margin-top: 21px;
}

p.cntct {
    font-weight: 800;
    font-size: 19px;
     font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif; 
}
.tit {
    margin-right: 94px;
    margin-top: 42px;
}

button.dropbtn.menu-link.menu-toggle {
    padding-left: 15px;
    /* padding-right: 9px; */
}

form.names {
    margin-right: 145px ;
    margin-top: -37px;
    border-block-width: -6px;
}
label.personal.tablinks {
    font-family: system-ui;
}
label.job.tablinks {
    font-family: system-ui;
    margin-right: -2px;
}

input.namee {
    height: 45px;
    border: outset;
    border-color: #efebeb;
}

form.names2 {
    margin-right: 62px ;
    margin-top: -45px;
    /* font-family: Arial, Helvetica, sans-serif; */
      
}
input.namee2 {
    height: 45px;
    border: outset;
    border-color: #efebeb;
    width: 420px;
    margin-right: 7px;
    margin-top: -15px;
}

form.names3 {
    margin-right: 87px ;
    margin-top: -45px;
    font-family: Arial, Helvetica, sans-serif;
      
}
input.namee3 {
    height: 45px;
    border: outset;
    border-color: #efebeb;
    width: 420px;
    margin-right: 7px;
    margin-top: -15px;
}
form.names4 {
    margin-right: 87px ;
    margin-top: -45px;
    font-family: system-ui;
      
}

label.Region {
    margin-right: 35px !important;
    font-family: system-ui;
}

.success {
  background-color:#46a049 ;
  width: 97px;
  font-size: 22px;
} 
.success:hover {
  background-color: #5cb85c;
  }
  button.btn.success {
    color: beige;
    margin-top: 11px !important;
    margin-right: 466px;
}

    .success {
        background-color: #46a049;
        width: 97px;
        font-size: 22px;
    }

button.btn.success {
    color: beige;
    margin-top: 24px !important;
    margin-right: 466px;
}

button#save:hover {
    background-color: #46a04fc7;
}


input.namee3{
height: 45px;
border: outset;
border-color: #efebeb;
width: 420px;
margin-right: 7px;
margin-top: -15px;
border-radius: 7px;
}
label.email.email2 {
margin-right: 55px;
margin-top: 6px;
font-family: system-ui;
}
label.email.email22 {
    margin-right: 85px;
    font-family: system-ui;
}
input#lname {
    width: 213px;
    border-radius: 5px;
    margin-right: -1px;
}
label.jobname {
    font-family: system-ui;
    margin-top: 6px;
}
</style>

 <!-- Layout wrapper -->
 <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      <!-- Menu -->

      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

        <style>

          img, svg {
            vertical-align: middle;
        
           }
           .bg-menu-theme {
            background-color: rgb(221, 233, 213) !important;
            color: #697a8d;
           }

           /*   لوغو اغصان   */
           img.logo1 {
            width: 186px;
            position: fixed;
            margin-top: 18px;
            }

            /*    حساب المسؤول    */
            a#admin1 {
                margin-top: 37px;
                margin-right: 26px;
                font-weight: 600;
                /* font-family: Arial, Helvetica, sans-serif; */
               
                padding-bottom: 23px;
            }
            #admin1::after {
                right: 9rem !important;
                /* border-bottom: 2px; */
                /* border-bottom: 2rem !important; */
                /* border-left: 0; */
                transform: translateY(-170%) rotate(131deg);
            }
            .bg-menu-theme .menu-link, .bg-menu-theme .menu-horizontal-prev, .bg-menu-theme .menu-horizontal-next {
                color: #1b1b1b;
            }
            .bg-menu-theme .menu-inner > .menu-item.active > .menu-link {
            color: #1a1b1a !important;
            /* background-color: #d2ebdc; */
            /* background-color: #c9e5cd; */
            background-color: #b4d6bd !important;
            /* background-color: #dde9d5 !important; */
            }

        .btn-primary {
          color: #3a3838;
          background-color: #dde9d5;
          border-color: #767676;
          box-shadow: 0 0.125rem 0.25rem 0 rgb(105 108 255 / 40%);
          width: 225px;
          margin-right: 17px;
          }
          .btn-primary:hover{
            border: none;
          }
          .nav > li > a i {
              margin-right: 6px;
          }
          .fa {
              display: inline-block;
              font: normal normal normal 14px/1 FontAwesome;
              font-size: inherit;
              text-rendering: auto;
              -webkit-font-smoothing: antialiased;
              -moz-osx-font-smoothing: grayscale;
          }

          i.fa.fa-user {
              padding-left: 6px;
              margin-right: 13px;
          }
          i.fa.fa-calendar {
              padding-left: 6px;
              margin-right: 30px;
          }
          i#worker {
              margin-right: 30px;
          }
          i.fa.fa-envelope {
              padding-left: 6px;
              margin-right: 9px;
          }
          i.fa.fa-smile-o {
              padding-left: 6px;
              margin-right: 11px;
          }
          i.fa.fa-cog {
              padding-left: 6px;
              margin-right: 12px;
          }














       </style>



        <div class="app-brand demo">
          <a href="index.html" class="app-brand-link">
            <span class="app-brand-logo demo">
            </span>
            <img class="logo1" src="image/WhatsApp_Image_2023-02-06_at_10.31.40_PM-removebg-preview.png">
          </a>

          <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
          </a>
        </div>

      
        <!-- -------------   حساب المسؤول  ---------------------->
      <li class="menu-item" id="admin2" >
        <a href="javascript:void(0);" class="menu-link menu-toggle" id="admin1">
          <div data-i18n="Misc">حساب المسؤول</div>
        </a>
        <ul class="menu-sub" id="aaaa">
          <li class="menu-item">
            <a href="pages-misc-under-maintenance.html" class="menu-link" id="a1">
              <div data-i18n="Under Maintenance"> حسابي</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="pages-misc-under-maintenance.html" class="menu-link">
              <div data-i18n="Under Maintenance"> رسائلي</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="forgot-password.php" class="menu-link">
              <div data-i18n="Under Maintenance"> تغيير كلمة السر</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="changeemail.php" class="menu-link">
              <div data-i18n="Under Maintenance"> تغيير البريد الإلكتروني</div>
            </a>
          </li>
          <li class="menu-item">
            <a href="logout.php" class="menu-link">
              <div data-i18n="Under Maintenance"> تسجيل الخروج</div>
            </a>
          </li>
        </ul>
      </li>
          <!-- ---------------انتهاء حساب المسؤول ------------------->

        <ul class="menu-inner py-1">
          <!-- Dashboard -->

          <li class="menu-item active">
            <a href="index.html" class="menu-link">
              <i class="menu-icon tf-icons bx bx-home-circle"></i>
              <div data-i18n="Analytics">الصفحة الرئيسية</div>
            </a>
          </li>


          <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
              <i class="menu-icon tf-icons bx bx-layout"></i>
              <div data-i18n="Layouts">الحجوزات</div>
            </a>

            <ul class="menu-sub">
              
              <li data-v-2645087b="" class="menu-button"><a data-v-2645087b="" href="createNew.php" class="btn btn-outline btn-primary">
              <span data-v-2645087b="" class="fa fa-plus hidden-sm hidden-xs"></span>
               انشاء حجز جديد </a>
            </li>

              <li class="menu-item">
                <a href="layouts-without-navbar.html" class="menu-link">
                  <div data-i18n="Without navbar">اليوم</div>
                </a>
              </li>
              <li class="menu-item">
                <a href="layouts-container.html" class="menu-link">
                  <div data-i18n="Container">غداً</div>
                </a>
              </li>
              <li class="menu-item">
                <a href="layouts-fluid.html" class="menu-link">
                  <div data-i18n="Fluid">مستقبلاً</div>
                </a>
              </li>
              <li class="menu-item">
                <a href="layouts-blank.html" class="menu-link">
                  <div data-i18n="Blank">كل الحجوزات</div>
                </a>
              </li>
            </ul>
          </li>








          <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
              <!-- <i class="menu-icon tf-icons bx bx-dock-top"></i> -->
              <i data-v-2645087b="" class="fa fa-user"></i>
                <div data-i18n="Account Settings">الزبائن</div>
            </a>

            <ul class="menu-sub">
         
              <li data-v-2645087b="" class="menu-button">
                <a data-v-2645087b="" class="btn btn-outline btn-primary">
              <!-- Trigger/Open The Modal -->
              <span data-v-2645087b="" class="fa fa-plus hidden-sm hidden-xs"></span>
              <button id="myBtn"  >إنشاء زبون جديد</button>
              </a></li>
              <!-- The Modal -->
              <div id="myModal" class="modal">
              
                <!-- Modal content -->
                <div class="modal-content">
                  <div class="modal-header">
                    <span class="close">&times;</span>
                    <p class="newcustomer">  إنشاء زبون جديد</p>
                    
                  </div>
                 <br>
                 <form method="POST"  id="savecustomer_form" >
                  <div class="modal-body">

                  <div class="form-group" id="customer_type">
                    <label class="col-md-2 control-label no-padding-right">النوع<span style="color:#ff0000">*</span></label>
                
                </div> 
                
                    <div class="person">
                      <input type="radio" id="personal" name="drone" id="drone" value="personal"onclick="openCity(event, 'Paris')"
                             checked>
                      <label for="personal" class="personal tablinks" >شخصي</label>
                    </div>
                
                    <div class="jobs">
                      <input type="radio" id="job" name="drone" id="drone" value="job"onclick="openCity(event, 'London')">
                      <label for="job" class="job  tablinks" >محترف</label>
                    </div>

                    
                    <div id="London" class="tabcontent">
                      <label class="jobname">الإسم التجاري<span style="color:#ff0000">*</span></label>
                      <input type="text" placeholder="الإسم التجاري الخاص بك" name="tradename"  id="tradename" class="namee4"/> 
                    </div>
                    
                    <div id="Paris" class="tabcontent">
                    </div>
                    
             
                    <script>
                    function openCity(evt, cityName) {
                      var i, tabcontent, tablinks;
                      tabcontent = document.getElementsByClassName("tabcontent");
                      for (i = 0; i < tabcontent.length; i++) {
                        tabcontent[i].style.display = "none";
                      }
                      tablinks = document.getElementsByClassName("tablinks");
                      for (i = 0; i < tablinks.length; i++) {
                        tablinks[i].className = tablinks[i].className.replace(" active", "");
                      }
                      document.getElementById(cityName).style.display = "block";
                      evt.currentTarget.className += " active";
                    }
                    </script>





                    <div class="tit">
                      <p class="cntct"> الإتصال الرئيسي</p>
                     
                      <i class="fa fa-user fa-lg contact" >&nbsp;</i>
                     
                   


          
                    <input type="text" placeholder="الإسم الأول" name="fname" id="fname" class="namee"/> 
                    <input type="text" placeholder="الإسم الأخير" name="lname" id="lname" class="namee"/> 
                </div>

                  <br> 

                
                    <label class="email email2" >البريدالإلكتروني</label>
                    <input type="email" placeholder=" البريد الإلكتروني" name="email" id="email" class="namee3"/> 
        

                  <br> <br>

               
                    <label class="email email22" >رقم الهاتف</label>
                    <input type="text" placeholder=" رقم الهاتف" name="phone" id="phone" class="namee3"/> 
                  


<br> 
<hr width="contain">
                  <div class="tit">
                    <p class="cntct">  عنوان وصول الفواتير</p>
                  </div>
                
                  <label class="country">الدولة<span style="color:#ff0000">*</span></label>
                  <input type="text" placeholder=" الدولة المقيم فيها" name="country" id="country" class="namee3"/> 
<br> <br>
                  <label class="Region ">الولاية / المنطقة <span style="color:#ff0000">*</span></label>
                  <input type="text" placeholder=" المنطقة المقيم فيها" name="city"  id="city" class="namee3"/> 
                  
                  <div class="save">
                  <button type="submit" class="btn success" id="save" name="save">حفظ</button>
                  </div>
                  </div>
</form>
              </div>

              <br><br>

              </div>
              
          <script>
            // Get the modal
            var modal = document.getElementById("myModal");
            
            // Get the button that opens the modal
            var btn = document.getElementById("myBtn");
            
            // Get the <span> element that closes the modal
            var span2 = document.getElementsByClassName("close")[0];
            
            // When the user clicks the button, open the modal 
            btn.onclick = function() {
              modal.style.display = "block";
            }
            
            // When the user clicks on <span> (x), close the modal
            span2.onclick = function() {
              modal.style.display ="none";
            }
            
              // When the user clicks anywhere outside of the modal, close it
          window.onclick = function(event) {
            if (event.target == modal) {
              modal.style.display = "none";
            }
          }
            </script>
            
         

          
              <script > $(document).ready(function() {

                $('#save').on('click',function(){
                  // check for required fields
            
                  var type =$('#type').val();
                
                  var city =$('#city').val();
                  var country =$('#country').val();
           
  
                  // get the form's data
                  var data = $('#savecustomer_form').serialize();
                  // check if any required input is empty
                  if(type=='' ||phone==''|| country==''||city=='' ){
                    alert('الرجاء تعبئة كافة الحقول المطلوبة!');
                  }
          
                      else{
                       
                        $.ajax({
                          type:'POST',
                          data: data,
                          url:"newCustomer.php",
                          
                          success:function(data){ 
                            console.log(data);
                           
                            if(data == 1){
                            
                             alert("تم حفظ البيانات بنجاح");
          
                            }
                            else{
                              alert(" لم يتم حفظ البيانات ");
                            }
                            
          
                          }
          
                        });
                      }
          
                    })
                    
             
                 
          
          
                  });
          
          
                
          
             
              </script>
              
              <li class="menu-item">
                <a href="pages-account-settings-account.html" class="menu-link">
                 
                  <div data-i18n="Account">كل الزبائن</div>
                </a>
              </li>
              <li class="menu-item">
                <a href="pages-account-settings-notifications.html" class="menu-link">
                  <div data-i18n="Notifications">حذف الزبائن</div>
                </a>
              </li>
            </ul>
          </li>

      
                
        



       


          <li class="menu-item">
            <a href="calendar.html" class="menu-link">
              <i data-v-2645087b="" class="fa fa-calendar"></i>
                              <div data-i18n="Basic">التقويم</div>
            </a>
          </li>

          <li class="menu-item">
            <a href="pages-account-settings-account.html" class="menu-link">
              <i data-v-2645087b="" class="fa fa-user" id="worker"></i>
              <div data-i18n="Basic"  >الموظفين </div>
            </a>
          </li>


     
        
          <!-- User interface -->


          <!-- Settings -->
          <li class="menu-item">
            <a href="javascript:void(0)" class="menu-link menu-toggle">
              <i data-v-2645087b="" class="fa fa-cog"></i>
              <div data-i18n="Extended UI">الإعدادات</div>
            </a>
            <ul class="menu-sub">
              <li class="menu-item">
                <a href="add.php" class="menu-link">
                  <div data-i18n="Perfect Scrollbar">الخدمات</div>
                </a>
              </li>
              <li class="menu-item">
                <a href="extended-ui-text-divider.html" class="menu-link">
                  <div data-i18n="Text Divider">Text Divider</div>
                </a>
              </li>
            </ul>
          </li>
          
        </ul>
      </aside>
      <div class="layout-page">
        <!-- Navbar -->

        <nav
          class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
          id="layout-navbar"
        >



        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

          <a class="Dashboard2" href="index.html">الصفحة الرئيسية</a>
          
         <a class="Dashboard2" href="calendar.html">/ الخدمات</a> <br>
         
        </div>
         

          <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <!-- Search -->
            <!-- <div class="navbar-nav align-items-center">
              <div class="nav-item d-flex align-items-center">
                <i class="bx bx-search fs-4 lh-0"></i>
                <input
                  type="text"
                  class="form-control border-0 shadow-none"
                  placeholder="Search..."
                  aria-label="Search..."
                />
              </div>
            </div> -->
            <!-- /Search -->

          
          </div>
        </nav>

        <!-- / Navbar -->

   

                </div>
                </div>
<!--***************************************************** -->
<div class="fieldworker col-7 " style="margin: 10%; margin-right:0%">
  <form   method="POST" action="addservice.php" id="form_service" enctype="multipart/form-data" 
  >
                      <div class="marjin">
                          <div class="container">
                        
                              <div class="row mt-5">
                                  <div class="col-md-6">
  
                                      <label class="label-form m-b-sm " style="font-size: 30px;color:#5cb85c">عنوان الخدمة
                                      <span style="color:#ff0000">*</span></label>
                                      <br>
                                       <input type="text" name="nameservice" id="nameservice" class="form-control classToValidate">
                                       </div>
                                       </div>
  
                                      <label class="label-form m-b-sm mt-2 " id="info"
                                          style="font-size: 30px;color:#5cb85c">معلومات عن الخدمة</label>
                                          <br><br>
                                       <textarea name="description"class="form-control classToValidate"  > </textarea>
                           
  
  
                              <br>
  
                              <div class="container">
                                  <div class="col-md-12">
                                      <span class="col-md-4" style="padding-left:0px !important;">
                                          <label class="label-form padding5 " style="font-size: 20px ;color:#5cb85c"
                                              id="videoz">فيديوهات
                                              الخدمة
                                              <input type="file" class="btn btn-primary btn-service-white m-2"
                                                  style="margin-top: -10px;" id="video" name="video" >
                                                
                                      </span>
                                  </div>
                              </div>
  
                              <br>
  
  
                              <div class="container">
                                  <div class="col-md-12">
                                      <span class="col-md-4" style="padding-left:0px !important;">
                                          <label class="label-form padding5  p-2 " style="font-size: 20px ;color:#5cb85c"
                                              id="as">صور
                                              الخدمة
                                              <input type="file" class="btn btn-primary btn-service-white m-3"
                                                  style="margin-top: -10px;" id="photo" name="photo" >
                                      </span>
                                  </div>
                              </div>
  
                              <br>
  
                              <div class="container">
                                  <div class="col-md-12">
                                      <span class="col-md-4" style="padding-left:0px !important;">
                                          <label class="label-form padding5 " style="font-size: 20px ;color:#5cb85c"
                                              id="video">مرفقات
                                              الخدمة
                                              <input type="file" class="btn btn-primary btn-service-white m-2"
                                                  style="margin-top: -10px;" id="attached" name="attached">
                                      </span>
                                  </div>
                              </div>
  
                              <br>
                              <br>
                          </div>
                      </div>
  
                      <hr>
  
                      <div class="container">
                          <div class="marjin">
                              <label class="label-form m-b-sm mt-3 " style="font-size: 20px;  color:#5cb85c;">كم تتقاضى
                                  مقابل خدمتك؟
                              </label>
                              <br>
                              <input id="price" name="price" class="form-control classToValidate"/>
                              <div class="form-group service_duration">
                                  <label style="color:#5cb85c">مدة الخدمة</label>
                                  <br>
                                  <div class="row">
                                      <div class="col-md-6">
                                          <select class="form-control service_time_unit" name="time" id="time">
                                              <option value="15 Min">15 دقيقة</option>
                                              <option value="30 Min">30 دقيقة</option>
                                              <option value="hour">ساعة</option>
                                              <option value="day">يومياً</option>
                                              <option value="week">أسبوعياُ</option>
                                              <option value="fortnight">كل أسبوعين</option>
                                              <option value="month">شهرياً</option>
                                          </select>
                                      </div>
                                  </div>
                                  <input type="submit" class="btn success" name ="saveservice" id="saveservice"></input>
                                  
                              </div>
                          </div>
                      </div>
                      </form>
                    </div>
                  </div>
                    
                  
        
  
  
      <style>
          #address_Modal_admin .gm-style-iw {
              max-height: 40px !important;
          }
      </style>
  
  
  
  <script > 
  $(document).ready(function() {
  
      $('#saveservice').on('click',function(){
        // check for required fields\
        
        var nameservice =$('#nameservice').val();
       
        
  
      // اذا باقي الانبوت التعليم وهدول مهمين مفروض نعرفهم هنا ك متغيرات ونحطهم بجملة ال اف 
        // get the form's data
     
        // check if any required input is empty
        if(nameservice==''){
          alert('الرجاء تعبئةاسم الخدمة !');
        }
        else{
          // check for the password and confirm password
          document.getElementById("form_service").submit();
          alert('تم اضافة البيانات بنجاح ');
        
     
        }
               
              
                            });
                  
                    
                  
    });
      </script>
  
      </div>
      </div>
       <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../assets/js/pages-account-settings-account.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
