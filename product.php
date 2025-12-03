<?php
  $page_title = 'All Product';
  require_once('includes/load.php');
  page_require_level(2);

  // Fetch all products
  $products = join_product_table();

  // Static values
  $lead_time = 5;
  $default_safety_stock = 10;

  // Function to calculate reorder level
  function calculate_reorder_level($average_daily_usage, $lead_time, $safety_stock) {
      return ($average_daily_usage * $lead_time) + $safety_stock;
  }
?>
<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
  <div class="col-md-12">
    <div class="panel panel-default">
      <div class="panel-heading clearfix">
        <div class="pull-right">
          <a href="add_product.php" class="btn btn-primary">Add New</a>
        </div>
      </div>
      <div class="panel-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th class="text-center" style="width: 50px;">#</th>
              <th>Photo</th>
              <th>Product Title</th>
              <th class="text-center" style="width: 10%;">Categories</th>
              <th class="text-center" style="width: 10%;">In-Stock</th>
              <th class="text-center" style="width: 10%;">Reorder Level</th>
              <th class="text-center" style="width: 10%;">Stock Status</th>
              <th class="text-center" style="width: 10%;">Buying Price</th>
              <th class="text-center" style="width: 10%;">Selling Price</th>
              <th class="text-center" style="width: 10%;">Product Added</th>
              <th class="text-center" style="width: 100px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($products as $product): ?>
            <?php
              // AUTOMATIC AVERAGE DAILY USAGE CALCULATION
              $product_id = (int)$product['id'];

              // Fetch total quantity sold in last 30 days
              $sql = "SELECT SUM(qty) AS total_sold 
                      FROM sales 
                      WHERE product_id = '{$product_id}'
                      AND date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
              
              $result = $db->query($sql);
              $data = $db->fetch_assoc($result);
              
              $total_sold = isset($data['total_sold']) ? (int)$data['total_sold'] : 0;

              // Calculate ADU
              $average_daily_usage = $total_sold / 30;

              if ($average_daily_usage < 0) {
                $average_daily_usage = 0;
              }

              // Convert ADU to whole number (no decimals)
              $average_daily_usage = round($average_daily_usage);

              // Safety stock (fixed)
              $safety_stock = isset($product['safety_stock']) ? $product['safety_stock'] : $default_safety_stock;

              // Calculate reorder level (whole number)
              $reorder_level = round(calculate_reorder_level($average_daily_usage, $lead_time, $safety_stock));
            ?>
            <tr>
              <td class="text-center"><?php echo count_id(); ?></td>
              <td>
                <?php if ($product['media_id'] === '0'): ?>
                  <img class="img-avatar img-circle" src="uploads/products/no_image.png" alt="No Image">
                <?php else: ?>
                  <img class="img-avatar img-circle" src="uploads/products/<?php echo $product['image']; ?>" alt="Product Image">
                <?php endif; ?>
              </td>
              <td><?php echo remove_junk($product['name']); ?></td>
              <td class="text-center"><?php echo remove_junk($product['categorie']); ?></td>
              <td class="text-center"><?php echo remove_junk($product['quantity']); ?></td>

              <!-- REORDER LEVEL (No decimals) -->
              <td class="text-center"><?php echo $reorder_level; ?></td>

              <!-- Stock Status Logic -->
              <td class="text-center">
                <?php if ($product['quantity'] < $reorder_level): ?>
                  <span class="badge" style="background-color: red; color: white;">Reorder Needed</span>
                <?php elseif ($product['quantity'] < ($reorder_level + 15)): ?>
                  <span class="badge" style="background-color: yellow; color: black;">Stock Running Low</span>
                <?php else: ?>
                  <span class="badge" style="background-color: green; color: white;">Stock OK</span>
                <?php endif; ?>
              </td>

              <td class="text-center"><?php echo remove_junk($product['buy_price']); ?></td>
              <td class="text-center"><?php echo remove_junk($product['sale_price']); ?></td>
              <td class="text-center"><?php echo read_date($product['date']); ?></td>
              <td class="text-center">
                <div class="btn-group">
                  <a href="edit_product.php?id=<?php echo (int)$product['id']; ?>" class="btn btn-info btn-xs" title="Edit" data-toggle="tooltip">
                    <span class="glyphicon glyphicon-edit"></span>
                  </a>
                  <a href="delete_product.php?id=<?php echo (int)$product['id']; ?>" class="btn btn-danger btn-xs" title="Delete" data-toggle="tooltip">
                    <span class="glyphicon glyphicon-trash"></span>
                  </a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include_once('layouts/footer.php'); ?>
