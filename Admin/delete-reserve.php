<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>


<?php
// Include constant.php file here
include('../config/constant.php');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Get the ID of the user to be deleted
$id = $_GET['id'];

// Output the UserID for debugging
echo "id: $id";

// Create a prepared statement to delete the user
$sql = "DELETE FROM tbl_reserv WHERE id= ?";
$stmt = mysqli_prepare($conn, $sql);

// Bind the parameter
mysqli_stmt_bind_param($stmt, "i", $id);

// Execute the statement
$res = mysqli_stmt_execute($stmt);

// Check for errors
if ($res) {
    // Query executed successfully, and user deleted
    $_SESSION['delete'] = "<div class='success'>Reservation Deleted Successfully</div>";
    // Redirect to manage Admin Page
    header('location:' . SITEURL . 'Admin/manage-reservation.php');
} else {
    // Failed to delete user
    $_SESSION['delete'] = "<div class='error'>Failed to delete Reservation . Error: " . mysqli_error($conn) . "</div>";
    header('location:' . SITEURL . 'Admin/manage-reservation.php');
}

// Close the statement
mysqli_stmt_close($stmt);
?>
<?php include("partials/footer.php"); ?>
