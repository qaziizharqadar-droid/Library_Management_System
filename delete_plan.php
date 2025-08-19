<?php
session_start();




include('database.php');

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']); // Safely convert to integer

    $query = "DELETE FROM subscription_plans WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo " Record deleted successfully";
    } else {
        echo " Deletion failed: " . mysqli_error($conn);
    }

    header("Location: add_plan.php");
    exit;
} else {
    echo " ID not set or not valid.";
}
?>
