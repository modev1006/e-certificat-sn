<?php
namespace Dompdf;
require_once 'dompdf/autoload.inc.php';
ob_start();
$con=mysqli_connect("localhost", "root", "", "obdcmsdb");
if(mysqli_connect_errno()){
echo "Connection Fail".mysqli_connect_error();
}

?>
<!DOCTYPE html>
<html>
<head>
	<title>Certificat de Naissance</title>
<style>
table, td, th {
  border: 1px solid;

}
th, td {
  padding: 15px;
}

table {
  width: 100%;
  border-collapse: collapse;
}
</style>
</head>
<body>
<h2 align="center">Détails du Certificat de Naissance</h2>

	<?php 

$cid=intval($_GET['cid']);
	$ret=mysqli_query($con,"SELECT tblapplication.*,tbluser.FirstName,tbluser.LastName,tbluser.MobileNumber,tbluser.Address from  tblapplication join  tbluser on tblapplication.UserID=tbluser.ID where tblapplication.ApplicationID='$cid'");

while ($row=mysqli_fetch_array($ret)) { ?>
<h3>Numéro de Demande / Certificat: <?php  echo $row['ApplicationID'];?></h3>
<table  align="center" border="1" width="100%">

<tr>
    <th width="150">Nom Complet</th>
    <td width="250"><?php  echo $row['FullName'];?></td>
    <th width="150">Genre</th>
    <td><?php  echo $row['Gender'];?></td>
  </tr>
   <tr>
    <th scope>Date de Naissance</th>
    <td><?php  echo $row['DateofBirth'];?></td>
    <th scope>Lieu de Naissance</th>
    <td><?php  echo $row['PlaceofBirth'];?></td>
  </tr>
</table>

  <table  align="center" border="1" width="100%" style="margin-top:3%;">
  <tr>
    <th width="150">Nom de la Mère</th>
    <td width="250"><?php  echo $row['NameOfMother'];?></td>
       <th width="150">Nom du Père</th>
    <td><?php  echo $row['NameofFather'];?></td>

  </tr>
   <tr>
<th scope>Adresse Permanente des Parents</th>
    <td><?php  echo $row['PermanentAdd'];?></td>
    <th scope>Adresse Postale Permanente des Parents</th>
    <td><?php  echo $row['PostalAdd'];?></td>

  </tr>
   <tr>
        <th scope>Numéro de Téléphone des Parents</th>
    <td><?php  echo $row['MobileNumber'];?></td>
    <th scope>Email des Parents</th>
    <td><?php  echo $row['Email'];?></td>

  </tr>


</table>

<table  align="center" border="1" width="100%" style="margin-top:3%;">
<tr>
	    <th width="150">Numéro de Certificat</th>
    <td><?php  echo $row['ApplicationID'];?></td>
    <th >Date de Demande</th>
    <td><?php  echo $row['Dateofapply'];?></td>

  </tr>
   <tr>
    <th width="150">Date de Délivrance</th>
    <td colspan="3"><?php  echo $row['UpdationDate'];?></td>
  </tr>
</table>

<?php } ?>

<p>CECI EST UN CERTIFICAT GÉNÉRÉ PAR ORDINATEUR. </p>
</body>
</html>
<?php
$html = ob_get_clean();
$dompdf->setPaper('A4', 'landscape');
$dompdf->load_html($html);
$dompdf->render();
//For view
//$dompdf->stream("",array("Attachment" => false));
// for download
$dompdf->stream("Certificat-de-Naissance.pdf");
?>