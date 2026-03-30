<!DOCTYPE html>
<html>
<head>
    <title>User Form</title>
</head>
<body>

<h2>Add User</h2>

<?php $CI =& get_instance(); ?>

<?php if($CI->session->flashdata('success')) { ?>
    <p style="color:green;">
        <?php echo $CI->session->flashdata('success'); ?>
    </p>
<?php } ?>

<?php if($CI->session->flashdata('error')) { ?>
    <p style="color:red;">
        <?php echo $CI->session->flashdata('error'); ?>
    </p>
<?php } ?>

<form method="post" action="<?php echo base_url('index.php/users/insert'); ?>">

    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Phone:</label><br>
    <input type="text" name="phone" required><br><br>

    <label>Status:</label><br>
    <select name="status" required>
        <option value="">Select Status</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select><br><br>

    <button type="submit">Submit</button>

</form>

</body>
</html>