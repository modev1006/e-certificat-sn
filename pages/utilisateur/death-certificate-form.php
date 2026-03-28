<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset(<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset($_SESSION['obcsuid']) || empty($_SESSION['obcsuid'])) {
  header('location:logout.php');
  } else{
       
if(isset($_POST['submit']))
{
$uid=$_SESSION['obcsuid'];
$dfname=$_POST['dfname'];
$dfmhname=$_POST['dfmhname'];
$gender=$_POST['gender'];
$dage=$_POST['dage'];
$dmaritialstatus=$_POST['dmaritialstatus'];
$dddeath=$_POST['dddeath'];
$tddeath=$_POST['tddeath'];
$ddeathplace=$_POST['ddeathplace'];
$dcdeath=$_POST['dcdeath'];
$padd=$_POST['padd'];

$rno=mt_rand(100000000, 999999999);
$dcno=date('Y')."/".date('m')."/".$rno;

$sql="insert into tbldeathcertificate(registrationNumber,userId,deceasedFullName,dnameofFMH,dgender,dAge,dMaritialStatus,dateofDeath,timeofDeath,placeofDeath,dpAddress,causeofDeath)values(:dcno,:uid,:dfname,:dfmhname,:gender,:dage,:dmaritialstatus,:dddeath,:tddeath,:ddeathplace,:padd,:dcdeath)";
$query=$dbh->prepare($sql);
$query->bindParam(':dcno',$dcno,PDO::PARAM_STR);
$query->bindParam(':uid',$uid,PDO::PARAM_STR);
$query->bindParam(':dfname',$dfname,PDO::PARAM_STR);
$query->bindParam(':dfmhname',$dfmhname,PDO::PARAM_STR);
$query->bindParam(':gender',$gender,PDO::PARAM_STR);
$query->bindParam(':dage',$dage,PDO::PARAM_STR);
$query->bindParam(':dmaritialstatus',$dmaritialstatus,PDO::PARAM_STR);
$query->bindParam(':dddeath',$dddeath,PDO::PARAM_STR);
$query->bindParam(':tddeath',$tddeath,PDO::PARAM_STR);
$query->bindParam(':ddeathplace',$ddeathplace,PDO::PARAM_STR);
$query->bindParam(':dcdeath',$dcdeath,PDO::PARAM_STR);
$query->bindParam(':padd',$padd,PDO::PARAM_STR);
 $query->execute();

   $LastInsertId=$dbh->lastInsertId();
   if ($LastInsertId>0) {
    echo '<script>alert("Demande de certificat de décès soumise avec succès")</script>';
echo "<script>window.location.href ='manage-forms.php'</script>";
  }
  else
    {
         echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
}

  ?>
<!doctype html>
<html class="no-js" lang="en">

<head>
   
    <title>Formulaire de certificat de décès | E-Certificat SN</title>
   
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i,800" rel="stylesheet">
    <!-- Bootstrap CSS
		============================================ -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Bootstrap CSS
		============================================ -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- adminpro icon CSS
		============================================ -->
    <link rel="stylesheet" href="css/adminpro-custon-icon.css">
    <!-- meanmenu icon CSS
		============================================ -->
    <link rel="stylesheet" href="css/meanmenu.min.css">
    <!-- mCustomScrollbar CSS
		============================================ -->
    <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
    <!-- animate CSS
		============================================ -->
    <link rel="stylesheet" href="css/animate.css">
    <!-- modals CSS
		============================================ -->
    <link rel="stylesheet" href="css/modals.css">
    <!-- normalize CSS
		============================================ -->
    <link rel="stylesheet" href="css/normalize.css">
    <!-- forms CSS
		============================================ -->
    <link rel="stylesheet" href="css/form/all-type-forms.css">
    <!-- style CSS
		============================================ -->
    <link rel="stylesheet" href="style.css">
    <!-- responsive CSS
		============================================ -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- modernizr JS
		============================================ -->
    <script src="js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body class="materialdesign">
  
    <div class="wrapper-pro">
   <?php include_once('includes/sidebar.php');?>
        <?php include_once('includes/header.php');?>
            <!-- Breadcome start-->
            <div class="breadcome-area mg-b-30 small-dn">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="breadcome-list shadow-reset">
                                <div class="row">
                                   
                                    <div class="col-lg-12">
                                        <ul class="breadcome-menu">
                                            <li><a href="dashboard.php">Accueil</a> <span class="bread-slash">/</span>
                                            </li>
                                            <li><span class="bread-blod">Formulaire de certificat de décès</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          
            <!-- Basic Form Start -->
            <div class="basic-form-area mg-b-15">
                <div class="container-fluid">
                   
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline12-list shadow-reset mg-t-30">
                                <div class="sparkline12-hd">
                                    <div class="main-sparkline12-hd">
                                        <h1>Formulaire de demande</h1>
                                        <div class="sparkline12-outline-icon">
                                            <span class="sparkline12-collapse-link"><i class="fa fa-chevron-up"></i></span>
                                            <span><i class="fa fa-wrench"></i></span>
                                            <span class="sparkline12-collapse-close"><i class="fa fa-times"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="sparkline12-graph">
                                    <div class="basic-login-form-ad">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="all-form-element-inner">
                                                    
                                                    <form method="post">
                                                        
                                                       
                                               
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Nom complet du défunt</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <input type="text" class="form-control" name="dfname" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Nom du père/de la mère/du mari</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <input type="text" class="form-control" required="" value="" name="dfmhname" />
                                                                </div>
                                                            </div>
                                                        </div>

         <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3 col-md-9 col-sm-9 col-xs-9">
                                                                    <label class="login2 pull-right pull-right-pro"><span class="basic-ds-n">Genre</span></label>
                                                                </div>
                                                                <div class="col-lg-9 col-md-3 col-sm-3 col-xs-3">
                                                                    <div class="bt-df-checkbox">
                                                                          <p style="text-align: left;"> <input type="radio" name="gender" id="gender" value="Male" checked="true">Masculin</p>
                                                                       <p style="text-align: left;"> <input type="radio"  name="gender" id="gender" value="Female" >Feminin</p>
                                                                      
             
                                                                 
             
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


            <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Age </label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <input type="text" class="form-control" required="true" value="" name="dage" maxlength="3" />
                                                                </div>
                                                            </div>
                                                        </div>




                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">État civil</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <select class="form-control" required="true" value="" name="dmaritialstatus">
                                                                        <option value="">Selectionner</option>
                                                                        <option value="Single">celibataire</option>
                                                                        <option value="Married">Marriee</option>
                                                                        <option value="Widowed">Veuf/Veuve</option>
                                                                         <option value="Divorced">Divorcee</option>
                                                                    </select>
                                                            
                                                                </div>
                                                            </div>
                                                        </div>

 <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Date de deces</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                            <input type="date" class="form-control datepicker" name="dddeath" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>


 <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Heure de deces</label>
                                                                </div>
                                                                <div class="col-lg-9">

                                                                    <input type="time" class="form-control" name="tddeath" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                         <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Lieu De Deces</label>
                                                                </div>
                                                                <div class="col-lg-9">

                                                                    <input type="text" class="form-control" name="ddeathplace" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Adresse du défunt</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <textarea type="text" class="form-control" name="padd" value="" required="true" /></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                         <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Cause du décès</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <textarea type="text" class="form-control" name="dcdeath" value="" required="true"/></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                
                                               
                                                    
                                                        <div class="form-group-inner">
                                                            <div class="login-btn-inner">
                                                                <div class="row">
                                                                    <div class="col-lg-3"></div>
                                                                    <div class="col-lg-9">
                                                                        <div class="login-horizental cancel-wp pull-left">
                                                                            
                                                                            <button class="btn btn-sm btn-primary login-submit-cs" type="submit" name="submit">Ajouter des détails</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Basic Form End-->

        </div>
    </div>
  <?php include_once('includes/footer.php');?>
  
    <!-- jquery
		============================================ -->
    <script src="js/vendor/jquery-1.11.3.min.js"></script>
    <!-- bootstrap JS
		============================================ -->
    <script src="js/bootstrap.min.js"></script>
    <!-- meanmenu JS
		============================================ -->
    <script src="js/jquery.meanmenu.js"></script>
    <!-- mCustomScrollbar JS
		============================================ -->
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <!-- sticky JS
		============================================ -->
    <script src="js/jquery.sticky.js"></script>
    <!-- scrollUp JS
		============================================ -->
    <script src="js/jquery.scrollUp.min.js"></script>
    <!-- counterup JS
		============================================ -->
    <script src="js/counterup/jquery.counterup.min.js"></script>
    <script src="js/counterup/waypoints.min.js"></script>
    <!-- modal JS
		============================================ -->
    <script src="js/modal-active.js"></script>
    <!-- icheck JS
		============================================ -->
    <script src="js/icheck/icheck.min.js"></script>
    <script src="js/icheck/icheck-active.js"></script>
    <!-- main JS
		============================================ -->
    <script src="js/main.js"></script>
    <script type="text/javascript">
        $(function(){
    $('.datepicker').datepicker({
        format: 'mm/dd/yyyy',
        endDate: '+0d',
        autoclose: true
    });
});
    </script>
</body>

</html><?php }  ?>SESSION['obcsuid']) || empty(<?php session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset($_SESSION['obcsuid']) || empty($_SESSION['obcsuid'])) {
  header('location:logout.php');
  } else{
       
if(isset($_POST['submit']))
{
$uid=$_SESSION['obcsuid'];
$dfname=$_POST['dfname'];
$dfmhname=$_POST['dfmhname'];
$gender=$_POST['gender'];
$dage=$_POST['dage'];
$dmaritialstatus=$_POST['dmaritialstatus'];
$dddeath=$_POST['dddeath'];
$tddeath=$_POST['tddeath'];
$ddeathplace=$_POST['ddeathplace'];
$dcdeath=$_POST['dcdeath'];
$padd=$_POST['padd'];

$rno=mt_rand(100000000, 999999999);
$dcno=date('Y')."/".date('m')."/".$rno;

$sql="insert into tbldeathcertificate(registrationNumber,userId,deceasedFullName,dnameofFMH,dgender,dAge,dMaritialStatus,dateofDeath,timeofDeath,placeofDeath,dpAddress,causeofDeath)values(:dcno,:uid,:dfname,:dfmhname,:gender,:dage,:dmaritialstatus,:dddeath,:tddeath,:ddeathplace,:padd,:dcdeath)";
$query=$dbh->prepare($sql);
$query->bindParam(':dcno',$dcno,PDO::PARAM_STR);
$query->bindParam(':uid',$uid,PDO::PARAM_STR);
$query->bindParam(':dfname',$dfname,PDO::PARAM_STR);
$query->bindParam(':dfmhname',$dfmhname,PDO::PARAM_STR);
$query->bindParam(':gender',$gender,PDO::PARAM_STR);
$query->bindParam(':dage',$dage,PDO::PARAM_STR);
$query->bindParam(':dmaritialstatus',$dmaritialstatus,PDO::PARAM_STR);
$query->bindParam(':dddeath',$dddeath,PDO::PARAM_STR);
$query->bindParam(':tddeath',$tddeath,PDO::PARAM_STR);
$query->bindParam(':ddeathplace',$ddeathplace,PDO::PARAM_STR);
$query->bindParam(':dcdeath',$dcdeath,PDO::PARAM_STR);
$query->bindParam(':padd',$padd,PDO::PARAM_STR);
 $query->execute();

   $LastInsertId=$dbh->lastInsertId();
   if ($LastInsertId>0) {
    echo '<script>alert("Demande de certificat de décès soumise avec succès")</script>';
echo "<script>window.location.href ='manage-forms.php'</script>";
  }
  else
    {
         echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
}

  ?>
<!doctype html>
<html class="no-js" lang="en">

<head>
   
    <title>Formulaire de certificat de décès | E-Certificat SN</title>
   
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i,800" rel="stylesheet">
    <!-- Bootstrap CSS
		============================================ -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Bootstrap CSS
		============================================ -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- adminpro icon CSS
		============================================ -->
    <link rel="stylesheet" href="css/adminpro-custon-icon.css">
    <!-- meanmenu icon CSS
		============================================ -->
    <link rel="stylesheet" href="css/meanmenu.min.css">
    <!-- mCustomScrollbar CSS
		============================================ -->
    <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
    <!-- animate CSS
		============================================ -->
    <link rel="stylesheet" href="css/animate.css">
    <!-- modals CSS
		============================================ -->
    <link rel="stylesheet" href="css/modals.css">
    <!-- normalize CSS
		============================================ -->
    <link rel="stylesheet" href="css/normalize.css">
    <!-- forms CSS
		============================================ -->
    <link rel="stylesheet" href="css/form/all-type-forms.css">
    <!-- style CSS
		============================================ -->
    <link rel="stylesheet" href="style.css">
    <!-- responsive CSS
		============================================ -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- modernizr JS
		============================================ -->
    <script src="js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body class="materialdesign">
  
    <div class="wrapper-pro">
   <?php include_once('includes/sidebar.php');?>
        <?php include_once('includes/header.php');?>
            <!-- Breadcome start-->
            <div class="breadcome-area mg-b-30 small-dn">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="breadcome-list shadow-reset">
                                <div class="row">
                                   
                                    <div class="col-lg-12">
                                        <ul class="breadcome-menu">
                                            <li><a href="dashboard.php">Accueil</a> <span class="bread-slash">/</span>
                                            </li>
                                            <li><span class="bread-blod">Formulaire de certificat de décès</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          
            <!-- Basic Form Start -->
            <div class="basic-form-area mg-b-15">
                <div class="container-fluid">
                   
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline12-list shadow-reset mg-t-30">
                                <div class="sparkline12-hd">
                                    <div class="main-sparkline12-hd">
                                        <h1>Formulaire de demande</h1>
                                        <div class="sparkline12-outline-icon">
                                            <span class="sparkline12-collapse-link"><i class="fa fa-chevron-up"></i></span>
                                            <span><i class="fa fa-wrench"></i></span>
                                            <span class="sparkline12-collapse-close"><i class="fa fa-times"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="sparkline12-graph">
                                    <div class="basic-login-form-ad">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="all-form-element-inner">
                                                    
                                                    <form method="post">
                                                        
                                                       
                                               
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Nom complet du défunt</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <input type="text" class="form-control" name="dfname" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Nom du père/de la mère/du mari</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <input type="text" class="form-control" required="" value="" name="dfmhname" />
                                                                </div>
                                                            </div>
                                                        </div>

         <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3 col-md-9 col-sm-9 col-xs-9">
                                                                    <label class="login2 pull-right pull-right-pro"><span class="basic-ds-n">Genre</span></label>
                                                                </div>
                                                                <div class="col-lg-9 col-md-3 col-sm-3 col-xs-3">
                                                                    <div class="bt-df-checkbox">
                                                                          <p style="text-align: left;"> <input type="radio" name="gender" id="gender" value="Male" checked="true">Masculin</p>
                                                                       <p style="text-align: left;"> <input type="radio"  name="gender" id="gender" value="Female" >Feminin</p>
                                                                      
             
                                                                 
             
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


            <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Age </label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <input type="text" class="form-control" required="true" value="" name="dage" maxlength="3" />
                                                                </div>
                                                            </div>
                                                        </div>




                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">État civil</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <select class="form-control" required="true" value="" name="dmaritialstatus">
                                                                        <option value="">Selectionner</option>
                                                                        <option value="Single">celibataire</option>
                                                                        <option value="Married">Marriee</option>
                                                                        <option value="Widowed">Veuf/Veuve</option>
                                                                         <option value="Divorced">Divorcee</option>
                                                                    </select>
                                                            
                                                                </div>
                                                            </div>
                                                        </div>

 <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Date de deces</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                            <input type="date" class="form-control datepicker" name="dddeath" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>


 <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Heure de deces</label>
                                                                </div>
                                                                <div class="col-lg-9">

                                                                    <input type="time" class="form-control" name="tddeath" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                         <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Lieu De Deces</label>
                                                                </div>
                                                                <div class="col-lg-9">

                                                                    <input type="text" class="form-control" name="ddeathplace" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Adresse du défunt</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <textarea type="text" class="form-control" name="padd" value="" required="true" /></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                         <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Cause du décès</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <textarea type="text" class="form-control" name="dcdeath" value="" required="true"/></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                
                                               
                                                    
                                                        <div class="form-group-inner">
                                                            <div class="login-btn-inner">
                                                                <div class="row">
                                                                    <div class="col-lg-3"></div>
                                                                    <div class="col-lg-9">
                                                                        <div class="login-horizental cancel-wp pull-left">
                                                                            
                                                                            <button class="btn btn-sm btn-primary login-submit-cs" type="submit" name="submit">Ajouter des détails</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Basic Form End-->

        </div>
    </div>
  <?php include_once('includes/footer.php');?>
  
    <!-- jquery
		============================================ -->
    <script src="js/vendor/jquery-1.11.3.min.js"></script>
    <!-- bootstrap JS
		============================================ -->
    <script src="js/bootstrap.min.js"></script>
    <!-- meanmenu JS
		============================================ -->
    <script src="js/jquery.meanmenu.js"></script>
    <!-- mCustomScrollbar JS
		============================================ -->
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <!-- sticky JS
		============================================ -->
    <script src="js/jquery.sticky.js"></script>
    <!-- scrollUp JS
		============================================ -->
    <script src="js/jquery.scrollUp.min.js"></script>
    <!-- counterup JS
		============================================ -->
    <script src="js/counterup/jquery.counterup.min.js"></script>
    <script src="js/counterup/waypoints.min.js"></script>
    <!-- modal JS
		============================================ -->
    <script src="js/modal-active.js"></script>
    <!-- icheck JS
		============================================ -->
    <script src="js/icheck/icheck.min.js"></script>
    <script src="js/icheck/icheck-active.js"></script>
    <!-- main JS
		============================================ -->
    <script src="js/main.js"></script>
    <script type="text/javascript">
        $(function(){
    $('.datepicker').datepicker({
        format: 'mm/dd/yyyy',
        endDate: '+0d',
        autoclose: true
    });
});
    </script>
</body>

</html><?php }  ?>SESSION['obcsuid'])) {
  header('location:logout.php');
  } else{
       
if(isset($_POST['submit']))
{
$uid=$_SESSION['obcsuid'];
$dfname=$_POST['dfname'];
$dfmhname=$_POST['dfmhname'];
$gender=$_POST['gender'];
$dage=$_POST['dage'];
$dmaritialstatus=$_POST['dmaritialstatus'];
$dddeath=$_POST['dddeath'];
$tddeath=$_POST['tddeath'];
$ddeathplace=$_POST['ddeathplace'];
$dcdeath=$_POST['dcdeath'];
$padd=$_POST['padd'];

$rno=mt_rand(100000000, 999999999);
$dcno=date('Y')."/".date('m')."/".$rno;

$sql="insert into tbldeathcertificate(registrationNumber,userId,deceasedFullName,dnameofFMH,dgender,dAge,dMaritialStatus,dateofDeath,timeofDeath,placeofDeath,dpAddress,causeofDeath)values(:dcno,:uid,:dfname,:dfmhname,:gender,:dage,:dmaritialstatus,:dddeath,:tddeath,:ddeathplace,:padd,:dcdeath)";
$query=$dbh->prepare($sql);
$query->bindParam(':dcno',$dcno,PDO::PARAM_STR);
$query->bindParam(':uid',$uid,PDO::PARAM_STR);
$query->bindParam(':dfname',$dfname,PDO::PARAM_STR);
$query->bindParam(':dfmhname',$dfmhname,PDO::PARAM_STR);
$query->bindParam(':gender',$gender,PDO::PARAM_STR);
$query->bindParam(':dage',$dage,PDO::PARAM_STR);
$query->bindParam(':dmaritialstatus',$dmaritialstatus,PDO::PARAM_STR);
$query->bindParam(':dddeath',$dddeath,PDO::PARAM_STR);
$query->bindParam(':tddeath',$tddeath,PDO::PARAM_STR);
$query->bindParam(':ddeathplace',$ddeathplace,PDO::PARAM_STR);
$query->bindParam(':dcdeath',$dcdeath,PDO::PARAM_STR);
$query->bindParam(':padd',$padd,PDO::PARAM_STR);
 $query->execute();

   $LastInsertId=$dbh->lastInsertId();
   if ($LastInsertId>0) {
    echo '<script>alert("Demande de certificat de décès soumise avec succès")</script>';
echo "<script>window.location.href ='manage-forms.php'</script>";
  }
  else
    {
         echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
}

  ?>
<!doctype html>
<html class="no-js" lang="en">

<head>
   
    <title>Formulaire de certificat de décès | E-Certificat SN</title>
   
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i,800" rel="stylesheet">
    <!-- Bootstrap CSS
		============================================ -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Bootstrap CSS
		============================================ -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- adminpro icon CSS
		============================================ -->
    <link rel="stylesheet" href="css/adminpro-custon-icon.css">
    <!-- meanmenu icon CSS
		============================================ -->
    <link rel="stylesheet" href="css/meanmenu.min.css">
    <!-- mCustomScrollbar CSS
		============================================ -->
    <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
    <!-- animate CSS
		============================================ -->
    <link rel="stylesheet" href="css/animate.css">
    <!-- modals CSS
		============================================ -->
    <link rel="stylesheet" href="css/modals.css">
    <!-- normalize CSS
		============================================ -->
    <link rel="stylesheet" href="css/normalize.css">
    <!-- forms CSS
		============================================ -->
    <link rel="stylesheet" href="css/form/all-type-forms.css">
    <!-- style CSS
		============================================ -->
    <link rel="stylesheet" href="style.css">
    <!-- responsive CSS
		============================================ -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- modernizr JS
		============================================ -->
    <script src="js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body class="materialdesign">
  
    <div class="wrapper-pro">
   <?php include_once('includes/sidebar.php');?>
        <?php include_once('includes/header.php');?>
            <!-- Breadcome start-->
            <div class="breadcome-area mg-b-30 small-dn">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="breadcome-list shadow-reset">
                                <div class="row">
                                   
                                    <div class="col-lg-12">
                                        <ul class="breadcome-menu">
                                            <li><a href="dashboard.php">Accueil</a> <span class="bread-slash">/</span>
                                            </li>
                                            <li><span class="bread-blod">Formulaire de certificat de décès</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          
            <!-- Basic Form Start -->
            <div class="basic-form-area mg-b-15">
                <div class="container-fluid">
                   
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline12-list shadow-reset mg-t-30">
                                <div class="sparkline12-hd">
                                    <div class="main-sparkline12-hd">
                                        <h1>Formulaire de demande</h1>
                                        <div class="sparkline12-outline-icon">
                                            <span class="sparkline12-collapse-link"><i class="fa fa-chevron-up"></i></span>
                                            <span><i class="fa fa-wrench"></i></span>
                                            <span class="sparkline12-collapse-close"><i class="fa fa-times"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="sparkline12-graph">
                                    <div class="basic-login-form-ad">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="all-form-element-inner">
                                                    
                                                    <form method="post">
                                                        
                                                       
                                               
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Nom complet du défunt</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <input type="text" class="form-control" name="dfname" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Nom du père/de la mère/du mari</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <input type="text" class="form-control" required="" value="" name="dfmhname" />
                                                                </div>
                                                            </div>
                                                        </div>

         <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3 col-md-9 col-sm-9 col-xs-9">
                                                                    <label class="login2 pull-right pull-right-pro"><span class="basic-ds-n">Genre</span></label>
                                                                </div>
                                                                <div class="col-lg-9 col-md-3 col-sm-3 col-xs-3">
                                                                    <div class="bt-df-checkbox">
                                                                          <p style="text-align: left;"> <input type="radio" name="gender" id="gender" value="Male" checked="true">Masculin</p>
                                                                       <p style="text-align: left;"> <input type="radio"  name="gender" id="gender" value="Female" >Feminin</p>
                                                                      
             
                                                                 
             
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


            <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Age </label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <input type="text" class="form-control" required="true" value="" name="dage" maxlength="3" />
                                                                </div>
                                                            </div>
                                                        </div>




                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">État civil</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <select class="form-control" required="true" value="" name="dmaritialstatus">
                                                                        <option value="">Selectionner</option>
                                                                        <option value="Single">celibataire</option>
                                                                        <option value="Married">Marriee</option>
                                                                        <option value="Widowed">Veuf/Veuve</option>
                                                                         <option value="Divorced">Divorcee</option>
                                                                    </select>
                                                            
                                                                </div>
                                                            </div>
                                                        </div>

 <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Date de deces</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                            <input type="date" class="form-control datepicker" name="dddeath" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>


 <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Heure de deces</label>
                                                                </div>
                                                                <div class="col-lg-9">

                                                                    <input type="time" class="form-control" name="tddeath" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                         <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Lieu De Deces</label>
                                                                </div>
                                                                <div class="col-lg-9">

                                                                    <input type="text" class="form-control" name="ddeathplace" value="" required="true" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Adresse du défunt</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <textarea type="text" class="form-control" name="padd" value="" required="true" /></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                         <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                                                    <label class="login2 pull-right pull-right-pro">Cause du décès</label>
                                                                </div>
                                                                <div class="col-lg-9">
                                                                    <textarea type="text" class="form-control" name="dcdeath" value="" required="true"/></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    
                                                
                                               
                                                    
                                                        <div class="form-group-inner">
                                                            <div class="login-btn-inner">
                                                                <div class="row">
                                                                    <div class="col-lg-3"></div>
                                                                    <div class="col-lg-9">
                                                                        <div class="login-horizental cancel-wp pull-left">
                                                                            
                                                                            <button class="btn btn-sm btn-primary login-submit-cs" type="submit" name="submit">Ajouter des détails</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Basic Form End-->

        </div>
    </div>
  <?php include_once('includes/footer.php');?>
  
    <!-- jquery
		============================================ -->
    <script src="js/vendor/jquery-1.11.3.min.js"></script>
    <!-- bootstrap JS
		============================================ -->
    <script src="js/bootstrap.min.js"></script>
    <!-- meanmenu JS
		============================================ -->
    <script src="js/jquery.meanmenu.js"></script>
    <!-- mCustomScrollbar JS
		============================================ -->
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <!-- sticky JS
		============================================ -->
    <script src="js/jquery.sticky.js"></script>
    <!-- scrollUp JS
		============================================ -->
    <script src="js/jquery.scrollUp.min.js"></script>
    <!-- counterup JS
		============================================ -->
    <script src="js/counterup/jquery.counterup.min.js"></script>
    <script src="js/counterup/waypoints.min.js"></script>
    <!-- modal JS
		============================================ -->
    <script src="js/modal-active.js"></script>
    <!-- icheck JS
		============================================ -->
    <script src="js/icheck/icheck.min.js"></script>
    <script src="js/icheck/icheck-active.js"></script>
    <!-- main JS
		============================================ -->
    <script src="js/main.js"></script>
    <script type="text/javascript">
        $(function(){
    $('.datepicker').datepicker({
        format: 'mm/dd/yyyy',
        endDate: '+0d',
        autoclose: true
    });
});
    </script>
</body>

</html><?php }  ?>