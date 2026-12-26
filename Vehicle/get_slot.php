<?php

include("../db.php");

$floor_id=$_POST['floor_id'];

$query=mysqli_query($conn,"
SELECT *
FROM slot
WHERE floor_id='$floor_id'
AND status='Available'
");

echo "<option value=''>Select Slot</option>";

while($row=mysqli_fetch_assoc($query))
{
?>

<option value="<?php echo $row['slot_id']; ?>">

<?php echo $row['slot_name']; ?>

</option>

<?php
}
?>