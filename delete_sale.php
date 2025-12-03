<?php
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(3);
?>
<?php
  $d_sale = find_by_id('sales', (int)$_GET['id']);
  if(!$d_sale){
    $session->msg("d", "Missing sale id.");
    redirect('sales.php');
  }

  // Find the product related to the sale
  $product_id = (int)$d_sale['product_id'];
  $sale_qty = (int)$d_sale['qty'];

  // Update the product's stock (restore the quantity)
  $product = find_by_id('products', $product_id);
  if($product) {
      $new_quantity = (int)$product['quantity'] + $sale_qty;
      $update_query = "UPDATE products SET quantity = '{$new_quantity}' WHERE id = '{$product_id}'";
      if($db->query($update_query)) {
          $session->msg("s", "Product stock updated successfully.");
      } else {
          $session->msg("d", "Failed to update product stock.");
          redirect('sales.php');
      }
  } else {
      $session->msg("d", "Product not found.");
      redirect('sales.php');
  }

  // Now delete the sale
  $delete_id = delete_by_id('sales', (int)$d_sale['id']);
  if($delete_id){
      $session->msg("s", "Sale deleted.");
      redirect('sales.php');
  } else {
      $session->msg("d", "Sale deletion failed.");
      redirect('sales.php');
  }
?>
