<?php

include("../../db.php");

if(isset($_GET['id']))
{

    $id = $_GET['id'];
$delete = mysqli_query($conn,"
DELETE FROM price
WHERE price_id='$id'
");

    if($delete)
    {
        echo "<script>

        alert('Price Deleted Successfully');

        window.location='price_list.php';

        </script>";
    }
    else
    {
        echo "<script>

        alert('Delete Failed');

        window.location='price_list.php';

        </script>";
    }

}
else
{
    header("Location:price_list.php");
    exit();
}

?>