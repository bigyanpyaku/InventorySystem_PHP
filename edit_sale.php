<?php
$page_title = 'Edit Sale';
require_once('includes/load.php');
// Check user permissions
page_require_level(3);

// Fetch the sale record based on the ID passed via GET
$sale = find_by_id('sales', (int)$_GET['id']);
if (!$sale) {
    $session->msg("d", "Missing sale id.");
    redirect('sales.php');
}
$product = find_by_id('products', $sale['product_id']); // Get product related to this sale

if (isset($_POST['update_sale'])) {
    // Validate required fields
    $req_fields = array('title', 'quantity', 'price', 'total', 'date');
    validate_fields($req_fields);

    // Old sale quantity and current stock quantity
    $old_sale_qty = (int)$sale['qty'];
    $current_qty_in_stock = (int)$product['quantity'];

    // New quantity and total
    $new_sale_qty = (int)$_POST['quantity'];
    $s_total = $db->escape($_POST['total']);
    $s_date = date("Y-m-d", strtotime($_POST['date']));

    // Validation to prevent negative or zero quantity
    if ($new_sale_qty <= 0) {
        $session->msg('d', 'Quantity must be greater than 0.');
        redirect('edit_sale.php?id=' . $sale['id'], false);
    }

    if ($s_total <= 0) {
        $session->msg('d', 'Total price must be greater than 0.');
        redirect('edit_sale.php?id=' . $sale['id'], false);
    }

    // Calculate the difference in quantity
    $qty_diff = $new_sale_qty - $old_sale_qty;

    // Adjust stock based on quantity change
    if ($qty_diff > 0) {
        // Selling more items, decrease stock
        if ($current_qty_in_stock >= $qty_diff) {
            update_product_qty($qty_diff, $product['id']); // Decrease stock
        } else {
            $session->msg('d', 'Not enough stock to complete the update.');
            redirect('edit_sale.php?id=' . $sale['id'], false);
        }
    } elseif ($qty_diff < 0) {
        // Selling fewer items, increase stock
        update_product_qty(abs($qty_diff), $product['id'], true); // Increase stock
    }

    // Proceed to update the sale record
    if (empty($errors)) {
        $p_id = $db->escape((int)$product['id']);
        $sql  = "UPDATE sales SET";
        $sql .= " product_id= '{$p_id}', qty={$new_sale_qty}, price='{$s_total}', date='{$s_date}'";
        $sql .= " WHERE id ='{$sale['id']}'";
        $result = $db->query($sql);

        if ($result && $db->affected_rows() === 1) {
            $session->msg('s', "Sale updated.");
            redirect('edit_sale.php?id=' . $sale['id'], false);
        } else {
            $session->msg('d', 'Sorry, failed to update the sale!');
            redirect('sales.php', false);
        }
    } else {
        $session->msg("d", $errors);
        redirect('edit_sale.php?id=' . (int)$sale['id'], false);
    }
}

include_once('layouts/header.php');
?>

<div class="row">
    <div class="col-md-6">
        <?php echo display_msg($msg); ?>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="panel">
            <div class="panel-heading clearfix">
                <strong>
                    <span class="glyphicon glyphicon-th"></span>
                    <span>All Sales</span>
                </strong>
                <div class="pull-right">
                    <a href="sales.php" class="btn btn-primary">Show all sales</a>
                </div>
            </div>
            <div class="panel-body">
                <table class="table table-bordered">
                    <thead>
                        <th> Product Title </th>
                        <th> Qty </th>
                        <th> Price </th>
                        <th> Total </th>
                        <th> Date </th>
                        <th> Action </th>
                    </thead>
                    <tbody id="product_info">
                        <tr>
                            <form method="post" action="edit_sale.php?id=<?php echo (int)$sale['id']; ?>">
                                <td id="s_name">
                                    <input type="text" class="form-control" name="title" value="<?php echo remove_junk($product['name']); ?>" readonly>
                                </td>
                                <td id="s_qty">
                                    <input type="number" class="form-control" name="quantity" value="<?php echo (int)$sale['qty']; ?>" min="1">
                                </td>
                                <td id="s_price">
                                    <input type="text" class="form-control" name="price" value="<?php echo remove_junk($product['sale_price']); ?>" readonly>
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="total" value="<?php echo remove_junk($sale['price']); ?>">
                                </td>
                                <td id="s_date">
                                    <input type="date" class="form-control datepicker" name="date" value="<?php echo remove_junk($sale['date']); ?>">
                                </td>
                                <td>
                                    <button type="submit" name="update_sale" class="btn btn-primary">Update Sale</button>
                                </td>
                            </form>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>
