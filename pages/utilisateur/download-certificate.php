<?php
namespace Dompdf;
require_once '../admin/dompdf/autoload.inc.php';
ob_start();
$con=mysqli_connect("localhost", "root", "", "mouha");
if(mysqli_connect_errno()){
echo "Connection Fail".mysqli_connect_error();
}

?>
<!DOCTYPE html>
<html>
<head>
	<title>Certificat de naissance</title>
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
<h2 align="center">Détails du certificat de naissance</h2>

	<?php 

$cid=intval($_GET['cid']);
	$ret=mysqli_query($con,"SELECT tblapplication.*,tbluser.FirstName,tbluser.LastName,tbluser.MobileNumber,tbluser.Address from  tblapplication join  tbluser on tblapplication.UserID=tbluser.ID where tblapplication.ApplicationID='$cid'");

while ($row=mysqli_fetch_array($ret)) { ?>
<h3>Numéro de demande / de certificat :<?php  echo $row['ApplicationID'];?></h3>
<table  align="center" border="1" width="100%">

<tr>
    <th width="150">Nom complet</th>
    <td width="250"><?php  echo $row['FullName'];?></td>
    <th width="150">Genre</th>
    <td><?php  echo $row['Gender'];?></td>
  </tr>
   <tr>
    <th scope>Date de naissance</th>
    <td><?php  echo $row['DateofBirth'];?></td>
    <th scope>Lieu de naissance</th>
    <td><?php  echo $row['PlaceofBirth'];?></td>
  </tr>
</table>

  <table  align="center" border="1" width="100%" style="margin-top:3%;">
  <tr>
    <th width="150">Nom de la mère</th>
    <td width="250"><?php  echo $row['NameOfMother'];?></td>
       <th width="150">Nom du pere</th>
    <td><?php  echo $row['NameofFather'];?></td>

  </tr>
   <tr>
<th scope>Adresse permanente des parents</th>
    <td><?php  echo $row['PermanentAdd'];?></td>
    <th scope>Adresse postale et adresse permanente des parents</th>
    <td><?php  echo $row['PostalAdd'];?></td>

  </tr>
   <tr>
        <th scope>Numéro de téléphone mobile des parents</th>
    <td><?php  echo $row['MobileNumber'];?></td>
    <th scope>Email des parents</th>
    <td><?php  echo $row['Email'];?></td>

  </tr>


</table>

<table  align="center" border="1" width="100%" style="margin-top:3%;">
<tr>
	    <th width="150">Numéro du certificat</th>
    <td><?php  echo $row['ApplicationID'];?></td>
    <th >Date de demande</th>
    <td><?php  echo $row['Dateofapply'];?></td>

  </tr>
   <tr>
    <th width="150">Date d'émission</th>
    <td colspan="3"><?php  echo $row['UpdationDate'];?></td>
  </tr>
</table>

<?php } ?>

<p>Ceci est un certificat généré par ordinateur.</p>
</body>
</html>
<?php
$html = ob_get_clean();
$dompdf = new DOMPDF();
$dompdf->setPaper('A4', 'landscape');
$dompdf->load_html($html);
$dompdf->render();
//For view
//$dompdf->stream("",array("Attachment" => false));
// for download
$dompdf->stream("Birth-Certificate.pdf");
?>
?>