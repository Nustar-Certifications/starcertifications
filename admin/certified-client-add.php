<?php
require_once './system/main.php';

/* ---------- INSERT ---------- */
if (isset($_POST['submit'])) {

    $standard = $_POST['standard'];
    $companyName = $_POST['companyName'];
    $certificationNumber = $_POST['certificationNumber'];
    $address = $_POST['address'];
    $scheme = $_POST['scheme'];

    // dd/mm/yyyy → Y-m-d
    $validTill = date('Y-m-d', strtotime(str_replace('/', '-', $_POST['validTill'])));

    mysqli_query($con, "INSERT INTO r_certification 
        (standard, companyName, certificationNumber, address, scheme, validTill, createdOn)
        VALUES
        ('$standard','$companyName','$certificationNumber','$address','$scheme','$validTill',NOW())
    ");

    echo "<script>window.location='certified-client-view.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Certified Add | Star ISO</title>
    <?php require_once './parts/head.php'; ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

<?php require_once './parts/nav.php'; ?>

<div class="content-wrapper">

<section class="content-header">
    <h1>Add New Certification <small>Control panel</small></h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo base_url; ?>admin/dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Add New Certification</li>
    </ol>
</section>

<section class="content">
<div class="row">
<div class="col-md-12">

<div class="box box-danger">
<div class="box-header">
    <h3 class="box-title msg">Add new certification</h3>
</div>

<form method="post">
<div class="box-body">

<div class="form-group">
    <label>Standard</label>
    <input type="text" class="form-control" name="standard" required>
</div>

<div class="form-group">
    <label>Company name</label>
    <input type="text" class="form-control" name="companyName" required>
</div>

<div class="form-group">
    <label>Certification Number</label>
    <input type="text" class="form-control" name="certificationNumber" required>
</div>

<div class="form-group">
    <label>Address</label>
    <textarea class="form-control" rows="3" name="address"></textarea>
</div>

<div class="form-group">
    <label>Scope</label>
    <input type="text" class="form-control" name="scheme">
</div>

<div class="form-group">
    <label>Valid upto</label>
    <div class="input-group">
        <div class="input-group-addon"><i class="fa fa-calendar"></i></div>
        <input type="text" name="validTill" class="form-control"
               data-inputmask="'alias': 'dd/mm/yyyy'" data-mask required>
    </div>
</div>

</div>

<div class="box-footer">
    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
</div>

</form>

</div>
</div>
</div>
</section>

</div>

<?php require_once './parts/footer.php'; ?>
</div>

<?php require_once './parts/footer_script.php'; ?>

<script src="<?php echo base_url; ?>assets/admin/plugins/input-mask/jquery.inputmask.js"></script>
<script src="<?php echo base_url; ?>assets/admin/plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
<script src="<?php echo base_url; ?>assets/admin/plugins/input-mask/jquery.inputmask.extensions.js"></script>

<script>
$(function () {
    $("[data-mask]").inputmask();
});
</script>

</body>
</html>
