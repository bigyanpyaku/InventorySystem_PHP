<?php
  $page_title = 'Monthly Sales';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(3);
?>

<?php
  $year = date('Y'); // Current year, you can also allow user input to change this
  $sales = monthlySales($year); // Fetch monthly sales data for the year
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
          <span>Monthly Sales for <?php echo $year; ?></span> <!-- Display the year dynamically -->
        </strong>
      </div>
      <div class="panel-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th class="text-center" style="width: 50px;">#</th>
              <th class="text-center">Month</th> <!-- Shows the month instead of product name -->
              <th class="text-center" style="width: 15%;">Total Quantity Sold</th>
              <th class="text-center" style="width: 15%;">Total Sales</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($sales as $i => $sale): ?> <!-- Iterates over each month -->
            <tr>
              <td class="text-center"><?php echo $i + 1; ?></td> <!-- Displays row number -->
              <td class="text-center"><?php echo $sale['month']; ?></td> <!-- Displays month -->
              <td class="text-center"><?php echo (int)$sale['total_qty']; ?></td> <!-- Total quantity sold -->
              <td class="text-center"><?php echo number_format($sale['total_saleing_price'], 2); ?></td> <!-- Total sales in currency format -->
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
