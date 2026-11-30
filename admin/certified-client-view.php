<?php

require_once './system/main.php';

 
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

            <!-- Content Wrapper. Contains page content -->

            <div class="content-wrapper">

                <!-- Content Header (Page header) -->

                <section class="content-header">

                    <h1>

                        All Certified Client

                        <small>Control panel</small>

                    </h1>

                    <ol class="breadcrumb">

                        <li><a href="<?php echo base_url; ?>admin/dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>

                        <li class="active">All Certified Client</li>

                    </ol>

                </section>



                <!-- Main content -->

                <section class="content">

                    <div class="row">

                        <div class="col-xs-12">

                            <div class="box">

                                <div class="box-header">

                                    <h3 class="box-title">view Certified client</h3>

                                </div>

                                <!-- /.box-header -->

                                <div class="box-body">

                                    <table id="example1" class="table table-bordered table-striped">

                                       <?php
 

/* ---------- DELETE ---------- */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($con, "DELETE FROM r_certification WHERE id=$id");
    echo "<script>
    window.location='certified-client-view.php';
    </script>";
    exit;
}

/* ---------- UPDATE ---------- */
if (isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $certificationNumber = $_POST['certificationNumber'];
    $companyName = $_POST['companyName'];
    $address = $_POST['address'];
    $scheme = $_POST['scheme'];
    $standard = $_POST['standard'];
    $validTill = date('Y-m-d', strtotime($_POST['validTill']));

    mysqli_query($con, "UPDATE r_certification SET
        certificationNumber='$certificationNumber',
        companyName='$companyName',
        address='$address',
        scheme='$scheme',
        standard='$standard',
        validTill='$validTill',
        updatedOn=NOW()
        WHERE id=$id
    ");

      echo "<script>
    window.location='certified-client-view.php';
    </script>";
    exit;
}

/* ---------- FETCH FOR EDIT ---------- */
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($con, "SELECT * FROM r_certification WHERE id=$id");
    $editData = mysqli_fetch_assoc($res);
}

/* ---------- PAGINATION ---------- */
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$total = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM r_certification"))[0];
$pages = ceil($total / $limit);

$list = mysqli_query($con, "SELECT * FROM r_certification ORDER BY id DESC LIMIT $start,$limit");
?>

 
<style>
table {border-collapse: collapse; width:100%}
th,td {border:1px solid #ccc; padding:8px}
form {background:#f5f5f5; padding:15px; margin-bottom:15px}
</style>
</head>

<body>

<h2>Certified Clients</h2>

<?php if ($editData) { ?>

<section class="content">
<div class="row">
<div class="col-md-12">

<div class="box box-danger">
<div class="box-header">
    <h3 class="box-title msg">Update Certification</h3>
</div>

<form method="post">
<div class="box-body">

<input type="hidden" name="id" value="<?= $editData['id'] ?>">

<div class="form-group">
    <label>Standard</label>
    <input type="text" class="form-control" name="standard"
           value="<?= $editData['standard'] ?>" required>
</div>

<div class="form-group">
    <label>Company name</label>
    <input type="text" class="form-control" name="companyName"
           value="<?= $editData['companyName'] ?>" required>
</div>

<div class="form-group">
    <label>Certification Number</label>
    <input type="text" class="form-control" name="certificationNumber"
           value="<?= $editData['certificationNumber'] ?>" required>
</div>

<div class="form-group">
    <label>Address</label>
    <textarea class="form-control" rows="3" name="address"><?= $editData['address'] ?></textarea>
</div>

<div class="form-group">
    <label>Scope</label>
    <input type="text" class="form-control" name="scheme"
           value="<?= $editData['scheme'] ?>">
</div>

<div class="form-group">
    <label>Valid upto</label>
    <div class="input-group">
        <div class="input-group-addon">
            <i class="fa fa-calendar"></i>
        </div>
        <input type="date" class="form-control" name="validTill"
               value="<?= $editData['validTill'] ?>" required>
    </div>
</div>

</div>

<div class="box-footer">
    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="certified-client-view.php" class="btn btn-default">Cancel</a>
</div>

</form>
</div>

</div>
</div>
</section>

<?php } ?>


<table>
<tr>
<th>#</th>
<th>Cert No</th>
<th>Company</th>
<th>Address</th>
<th>Scope</th>
<th>Standard</th>
<th>Valid Till</th>
<th>Action</th>
</tr>

<?php $i=$start+1; while($r=mysqli_fetch_assoc($list)){ ?>
<tr>
<td><?= $i++ ?></td>
<td><?= $r['certificationNumber'] ?></td>
<td><?= $r['companyName'] ?></td>
<td><?= $r['address'] ?></td>
<td><?= $r['scheme'] ?></td>
<td><?= $r['standard'] ?></td>
<td><?= date('d-m-Y',strtotime($r['validTill'])) ?></td>
<td>
<a href="?edit=<?= $r['id'] ?>" class="btn btn-primary btn-sm">Edit</a> 
<a href="?delete=<?= $r['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<br>
<?php for ($p=1; $p<=$pages; $p++): ?>
<a class="btn-sm btn  btn-info" style="margin:3px !important;" href="?page=<?= $p ?>"><?= $p ?></a>
<?php endfor; ?>

 



                                    </table>

                                </div>

                                <!-- /.box-body -->

                                <!-- Modal -->

                                <div id="editBox" class="modal fade" role="dialog">

                                    <div class="modal-dialog">



                                        <!-- Modal content-->

                                        <div class="modal-content">



                                            <div class="modal-header">

                                                <button type="button" class="close" data-dismiss="modal">&times;</button>

                                                <h4 class="modal-title" id='certificationTitle'>Certified Number</h4>

                                            </div>

                                            <div class="modal-body">

                                                <div class='overlay'><i class="fa fa-spinner text-center" aria-hidden="true"></i></div>



                                                <div class="row">

                                                    <div class="col-md-12">

                                                        <div class="msg"></div>



                                                        <form id='editCertification' data-toggle="validator" role="form" method='post' action='<?php echo base_url; ?>process/editCertification.php'>

                                                            <div class="box-body">

															 <div class="form-group">

                                                                    <label for="standard">Standard</label>

                                                                  <input type="text" class="form-control" id="standard" name='standard' placeholder="standard">

                                                                </div>

                                                                

                                                                <div class="form-group">

                                                                    <label for="companyName">Company name</label>

                                                                    <input type="text" class="form-control" id="companyName" name='companyName' placeholder="Enter Company Name" required>

                                                                </div>

																<div class="form-group">

                                                                    <label for="certificationNumber">Certification Number</label>

                                                                    <input type="text" class="form-control" name='certificationNumber' id="certificationNumber" placeholder="Enter Certification Number" required>

                                                                </div>

                                                                <div class="form-group">

                                                                    <label>Address</label>

                                                                    <textarea class="form-control" rows="3" name='address' id='address' placeholder="Address"></textarea>

                                                                </div>

                                                                <div class="form-group">

                                                                    <label for="scheme">Scope</label>

                                                                    <input type="text" class="form-control" id="scheme" name='scheme' placeholder="scheme">

                                                                </div>

																

																

                                                                <!-- Date dd/mm/yyyy -->

                                                                <div class="form-group">

                                                                    <label>Valid upto:</label>



                                                                    <div class="input-group">

                                                                        <div class="input-group-addon">

                                                                            <i class="fa fa-calendar"></i>

                                                                        </div>

                                                                        <input type="text" name='validTill' id='validTill' class="form-control" data-inputmask="'alias': 'dd/mm/yyyy'" data-mask="">

                                                                    </div>

                                                                    <!-- /.input group -->

                                                                </div>

																

                                                                <!-- /.form group -->

                                                                <input type='hidden' name='id' id='editId' value="">



                                                            </div>

                                                            <div class="box-footer">

                                                                <button type="submit" class="btn btn-primary">Submit</button>

                                                            </div>

                                                        </form>

                                                        <!-- /.box-body -->





                                                    </div>

                                                </div>

                                                <!-- /.row -->



                                            </div>



                                        </div>



                                    </div>

                                </div>

                            </div>

                            <!-- /.box -->

                        </div>

                        <!-- /.col -->

                    </div>

                    <!-- /.row -->

                </section>

                <!-- /.content -->

            </div>

            <!-- /.content-wrapper -->

            <?php require_once './parts/footer.php'; ?>



        </div>

        <!-- ./wrapper -->

        <?php require_once './parts/footer_script.php'; ?>





        <!-- DataTables -->

        <script src="<?php echo base_url; ?>assets/admin/plugins/datatables/jquery.dataTables.min.js"></script>

        <script src="<?php echo base_url; ?>assets/admin/plugins/datatables/dataTables.bootstrap.min.js"></script>





        <!-- page script -->

        <script>

                                                            $(function () {

                                                                $("#example1").DataTable();



                                                            });

        </script>

        <!-- InputMask -->

        <script src="<?php echo base_url; ?>assets/admin/plugins/input-mask/jquery.inputmask.js"></script>

        <script src="<?php echo base_url; ?>assets/admin/plugins/input-mask/jquery.inputmask.date.extensions.js"></script>

        <script src="<?php echo base_url; ?>assets/admin/plugins/input-mask/jquery.inputmask.extensions.js"></script>

        <!-- Page script -->

        <script>

                                                            $(function () {



                                                                //Datemask dd/mm/yyyy

                                                                $("#datemask").inputmask("dd/mm/yyyy", {"placeholder": "dd/mm/yyyy"});

                                                                //Datemask2 mm/dd/yyyy

                                                                $("#datemask2").inputmask("mm/dd/yyyy", {"placeholder": "mm/dd/yyyy"});

                                                                //Money Euro

                                                                $("[data-mask]").inputmask();









                                                            });



                                                            //update certifciation

                                                            $('#editCertification').submit(function (event) {



                                                                event.preventDefault();

                                                                var data = $('#editCertification').serializeArray();

                                                                data.push({"name": "method", "value": "update"});

                                                                $.ajax({

                                                                    url: '<?php echo base_url; ?>process/certified-client-edit.php',

                                                                    type: 'POST',

                                                                    dataType: 'json',

                                                                    data: data,

                                                                    beforeSend: function () {

                                                                        $('.overlay').removeClass('hidden');

                                                                    },

                                                                    success: function (resp) {

                                                                        $('.overlay').addClass('hidden');

                                                                        if (resp.status) {

                                                                            $('.msg').html('<div class="alert alert-success"><strong>Contrats! </strong>' + resp.message + '</div>');

                                                                            

                                                                                window.location.reload();

                                                                            

                                                                        } else {

                                                                            $('.msg').html('<div class="alert alert-danger"><strong>OOPS! </strong>' + resp.message + '</div>');

                                                                        }



                                                                    }

                                                                });

                                                            });



        </script>



    </body>

</html>

