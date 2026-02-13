<?php
?>
<link rel="shortcut icon" href="favicon_varkley.ico" type="image/x-icon">
<link media="all" type="text/css" rel="stylesheet" href="css/bootstrap/css/bootstrap.min.css">
<script src="js/moment.min.js"></script>
<script src="css/bootstrap/js/jquery.min.js"></script>
<script src="css/bootstrap/js/bootstrap.min.js"></script>
<script src="css/bootstrap/js/jquery-ui.js"></script>

<?php $jqueryUiCssV = @filemtime(__DIR__ . '/css/jquery-ui.css') ?: time(); ?>
<?php $appCssV = @filemtime(__DIR__ . '/css/app.css') ?: time(); ?>
<?php $basicCssV = @filemtime(__DIR__ . '/css/basic.css') ?: time(); ?>
<?php $floatLabelCssV = @filemtime(__DIR__ . '/css/float-label.css') ?: time(); ?>
<?php $editableTableCssV = @filemtime(__DIR__ . '/css/editable-table.css') ?: time(); ?>
<?php $spinnerCssV = @filemtime(__DIR__ . '/css/spinner.css') ?: time(); ?>
<?php $flexDatalistCssV = @filemtime(__DIR__ . '/css/jquery.flexdatalist.css') ?: time(); ?>

<link href="css/jquery-ui.css?v=<?php echo $jqueryUiCssV; ?>" rel="stylesheet">
<link media="all" type="text/css" rel="stylesheet" href="css/font-awesome/css/font-awesome.min.css">
<!-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css" /> -->
<link rel="stylesheet" type="text/css" href="css/dataTables.bootstrap.min.css" />
<link rel="stylesheet" href="css/app.css?v=<?php echo $appCssV; ?>">
<link rel="stylesheet" href="css/basic.css?v=<?php echo $basicCssV; ?>">
<link rel="stylesheet" href="css/bootstrap-select/bootstrap-select.min.css">
<link rel="stylesheet" href="css/float-label.css?v=<?php echo $floatLabelCssV; ?>">
<link rel="stylesheet" href="css/editable-table.css?v=<?php echo $editableTableCssV; ?>">
<link rel="stylesheet" href="css/spinner.css?v=<?php echo $spinnerCssV; ?>">
<link href="css/jquery.flexdatalist.css?v=<?php echo $flexDatalistCssV; ?>" rel="stylesheet" type="text/css">
<!-- <script type="text/javascript" src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script> -->
<script type="text/javascript" src="js/jquery.dataTables.min.js"></script>
<?php if (file_exists(__DIR__ . '/js/dataTables.bootstrap.min.js')) { ?>
<script type="text/javascript" src="js/dataTables.bootstrap.min.js"></script>
<?php } ?>
<script src="js/form-fancy-control.js"></script>
<script src="js/jquery.flexdatalist.js"></script>
<script src="js/app.js"></script>
<script type="text/javascript" src="./tinymce/tinymce.min.js"></script>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
