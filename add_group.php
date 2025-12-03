<?php
  $page_title = 'Add Group';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(1);

  if(isset($_POST['add'])){
    $req_fields = array('group-name','group-level');
    validate_fields($req_fields);

    // Check if the group name already exists
    if(find_by_groupName($_POST['group-name']) === false ){
      $session->msg('d','<b>Sorry!</b> Entered Group Name already in database!');
      redirect('add_group.php', false);
    } elseif(find_by_groupLevel($_POST['group-level']) === false) {
      $session->msg('d','<b>Sorry!</b> Entered Group Level already in database!');
      redirect('add_group.php', false);
    }

    // Group level validation: must be between 2 and 3
    $group_level = (int)$_POST['group-level'];
    if ($group_level < 2 || $group_level > 3) {
      $session->msg('d','<b>Sorry!</b> Group Level must be between 2 and 3!');
      redirect('add_group.php', false);
    }

    if(empty($errors)){
      $name = remove_junk($db->escape($_POST['group-name']));
      $level = remove_junk($db->escape($_POST['group-level']));
      
      // Insert the group data into the database
      $query  = "INSERT INTO user_groups (";
      $query .="group_name, group_level";
      $query .=") VALUES (";
      $query .=" '{$name}', '{$level}'";
      $query .=")";

      if($db->query($query)){
        // success
        $session->msg('s',"Group has been created!");
        redirect('add_group.php', false);
      } else {
        // failed
        $session->msg('d','Sorry, failed to create group!');
        redirect('add_group.php', false);
      }
    } else {
      $session->msg("d", $errors);
      redirect('add_group.php', false);
    }
  }
?>
<?php include_once('layouts/header.php'); ?>
<div class="login-page">
    <div class="text-center">
       <h3>Add new user Group</h3>
     </div>
     <?php echo display_msg($msg); ?>
      <form method="post" action="add_group.php" class="clearfix">
        <div class="form-group">
              <label for="name" class="control-label">Group Name</label>
              <input type="name" class="form-control" name="group-name">
        </div>
        <div class="form-group">
              <label for="level" class="control-label">Group Level</label>
              <input type="number" class="form-control" name="group-level" min="2" max="3">
        </div>
        <div class="form-group clearfix">
                <button type="submit" name="add" class="btn btn-info">Add Group</button>
        </div>
    </form>
</div>

<?php include_once('layouts/footer.php'); ?>
