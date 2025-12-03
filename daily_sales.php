<?php
  $page_title = 'Daily Sales';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(3);
?>

<?php
  $year  = date('Y');
  $month = date('m');
  $sales = dailySales($year, $month);
?>

<?php include_once('layouts/header.php'); ?>

<div class="row">
  <div class="col-md-6">
    <?php echo display_msg($msg); ?>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <strong>
          <span class="glyphicon glyphicon-th"></span>
          <span>Daily Sales</span>
        </strong>
      </div>
      <div class="panel-body">
  <table class="table table-bordered table-striped table-hover">
    <thead>
      <tr>
        <th class="text-center" style="width: 50px;">#</th>
        <th class="text-center"> Total Sales </th>
        <th class="text-center"> Date </th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($sales as $i => $sale): ?>
      <tr>
        <td class="text-center"><?php echo $i+1; ?></td>
        <td class="text-center"><?php echo number_format($sale['total_saleing_price'], 2); ?></td>
        <td class="text-center"><?php echo $sale['date']; ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>


<?php include_once('layouts/footer.php'); ?>
