<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');



  ?>
<!doctype html>
<html class="no-js" lang="en">

<head>
   
    <title>Recherche de certificat de décès | E-Certificat SN</title>
  
    <!-- Google Fonts
		============================================ -->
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
    <!-- normalize CSS
		============================================ -->
    <link rel="stylesheet" href="css/data-table/bootstrap-table.css">
    <link rel="stylesheet" href="css/data-table/bootstrap-editable.css">
    <!-- normalize CSS
		============================================ -->
    <link rel="stylesheet" href="css/normalize.css">
    <!-- charts CSS
		============================================ -->
    <link rel="stylesheet" href="css/c3.min.css">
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
      <?php //include_once('includes/sidebar.php');?>
        <?php //include_once('includes/header.php');?>
       
            <!-- Breadcome start-->
            <div class="breadcome-area mg-b-30 small-dn">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="breadcome-list shadow-reset">
                                <div class="row">
                                    
                                    <div class="col-lg-12">
                                        <ul class="breadcome-menu">
                                            <li><a href="../index.php">Accueil</a> <span class="bread-slash">/</span>
                                            </li>
                                            <li><span class="bread-blod">Vérifier le certificat de décès</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Breadcome End-->

            <!-- Static Table Start -->
            <div class="data-table-area mg-b-15">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sparkline13-list shadow-reset">
                                <div class="sparkline13-hd">
                                    <div class="main-sparkline13-hd">
                                        <h1>Search <span class="table-project-n"></span> Vérifier le certificat de décès</h1>
                                        <div class="sparkline13-outline-icon">
                                            <span class="sparkline13-collapse-link"><i class="fa fa-chevron-up"></i></span>
                                            <span><i class="fa fa-wrench"></i></span>
                                            <span class="sparkline13-collapse-close"><i class="fa fa-times"></i></span>
                                        </div>
                                    </div>
                                </div>
                               
                                <div class="sparkline13-graph">
                                    <div class="datatable-dashv1-list custom-datatable-overright">
                                        
                                         <form method="post">
                                                     
                                                        <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                    <label class="login2 pull-right pull-right-pro">Numéro de portable enregistré</label></div>
<div class="col-lg-7">
<input id="regmob" type="text" name="regmob" required="true" class="form-control" placeholder="Registered Mobile Number">
</div>
</div>
</div>
       

                                                <div class="form-group-inner">
                                                            <div class="row">
                                                                <div class="col-lg-3">
                                    <label class="login2 pull-right pull-right-pro">Numéro du certificat</label></div>
<div class="col-lg-7">
<input id="certificateno" type="text" name="certificateno" required="true" class="form-control" placeholder="Certificate Number">
</div>
</div>
</div>


                                                     
                                                  
<div class="form-group-inner">
<div class="login-btn-inner">
  <div class="row">
<div class="col-lg-3"></div>
<div class="col-lg-9">
<div class="login-horizental cancel-wp pull-left">
                                                                            
 <button class="btn btn-sm btn-primary login-submit-cs" type="submit" name="search">Verifier</button>
</div>
</div>
</div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    
                                          <?php
if(isset($_POST['search']))
{ 

$regmob=$_POST['regmob'];
$certificateno=$_POST['certificateno'];
  ?>
  <h4 align="center">Result against Reg Mobile no. <?php echo $regmob;?> and Certificate no. <?php echo $certificateno;?>  </h4>
                                                                        <h3 align="center">Certificat de naissance</h3>
                                        <hr />
                                        <p align="left">Je certifie que les informations suivantes ont été extraites de l'enregistrement original de décès.</p>
                                       
     <?php
                               $vid=$_GET['viewid'];

$sql="SELECT tbldeathcertificate.*,tbluser.FirstName,tbluser.LastName,tbluser.MobileNumber,tbluser.Address from  tbldeathcertificate join  tbluser on tbldeathcertificate.userId=tbluser.ID where tbluser.MobileNumber=:regmob and  tbldeathcertificate.registrationNumber=:certificateno";
$query = $dbh -> prepare($sql);
$query-> bindParam(':regmob', $regmob, PDO::PARAM_STR);
$query-> bindParam(':certificateno', $certificateno, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                                <table border="1" class="table table-bordered">
 <tr align="center">
<td colspan="4" style="font-size:20px;color:blue">
 Details d'utilisateur</td></tr>
<tr align="center">
<td colspan="4" style="font-size:20px;color:red">
Numéro de demande :<?php  echo $row->registrationNumber;?></td></tr>
    <tr>
    <th scope>prenom</th>
    <td><?php  echo $row->FirstName;?></td>
    <th scope>Nom</th>
    <td><?php  echo $row->LastName;?></td>
  </tr>
  <tr>
    <th scope>Numéro de portable</th>
    <td><?php  echo $row->MobileNumber;?></td>
    <th>Address</th>
    <td><?php  echo $row->Address;?></td>
  </tr>
<tr align="center">
<td colspan="4" style="font-size:20px;color:blue">
Détails de la demande</td></tr>

 <tr>
         <th scope>Date de la demande</th>
    <td colspan="3"><?php  echo $row->regDate;?></td>
 </tr>
 <tr>
    <th scope>Nom du defunt</th>
    <td><?php  echo $row->deceasedFullName;?></td>
    <th scope>Nom du père/de la mère/du mari</th>
    <td><?php  echo $row->dnameofFMH;?></td>
  </tr>
   <tr>
    <th scope>Genre</th>
    <td><?php  echo $row->dgender;?></td>
    <th scope>Age</th>
    <td><?php  echo $row->dAge;?></td>
  </tr>
  <tr>
    <th scope>Etat civil</th>
    <td><?php  echo $row->dMaritialStatus;?></td>
       <th scope>Date de deces</th>
    <td><?php  echo $row->dateofDeath;?></td>

  </tr>
   <tr>
<th scope>Heure de Decces</th>
    <td><?php  echo $row->timeofDeath;?></td>
    <th scope>Lieu de Decces</th>
    <td><?php  echo $row->placeofDeath;?></td>

  </tr>
   <tr>
        <th scope>Adresse permanente du défunt</th>
    <td><?php  echo $row->dpAddress;?></td>
    <th scope>Cause du décès</th>
    <td><?php  echo $row->causeofDeath;?></td>

  </tr>
  <tr>
    <th scope>Remarque</th>
    <?php if($row->adminRemark==""){ ?>

                     <td><?php echo "Your apllication still pending"; ?></td>
<?php } else { ?>                  <td><?php  echo htmlentities($row->adminRemark);?>
                  </td>
                  <?php } ?>
    <th scope>Status</th>
    <?php if($row->status==""){ ?>

                     <td><?php echo "Pending"; ?></td>
<?php } else { ?>                  <td><?php  echo htmlentities($row->status);?>
                  </td>
                  <?php } ?>
  </tr>
     <tr>
        <th scope> Date de mise à jour</th>
    <td><?php  echo $row->updationDate;?></td>


  </tr>
 
  <?php  if($row->status=='Verified'): ?>
    <tr>
        <td colspan="4" style="text-align:center;">
    <a href="download-d-certificate.php?dcid=<?php  echo $row->id;?>" class="btn btn-danger">
    Télécharger le certificat</a></td>
</tr>
<?php endif;?>

  <?php }}?>
</table>
<?php } ?>
         
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Static Table End -->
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
    <!-- peity JS
		============================================ -->
    <script src="js/peity/jquery.peity.min.js"></script>
    <script src="js/peity/peity-active.js"></script>
    <!-- sparkline JS
		============================================ -->
    <script src="js/sparkline/jquery.sparkline.min.js"></script>
    <script src="js/sparkline/sparkline-active.js"></script>
    <!-- data table JS
		============================================ -->
    <script src="js/data-table/bootstrap-table.js"></script>
    <script src="js/data-table/tableExport.js"></script>
    <script src="js/data-table/data-table-active.js"></script>
    <script src="js/data-table/bootstrap-table-editable.js"></script>
    <script src="js/data-table/bootstrap-editable.js"></script>
    <script src="js/data-table/bootstrap-table-resizable.js"></script>
    <script src="js/data-table/colResizable-1.5.source.js"></script>
    <script src="js/data-table/bootstrap-table-export.js"></script>
    <!-- main JS
		============================================ -->
    <script src="js/main.js"></script>


</body>


