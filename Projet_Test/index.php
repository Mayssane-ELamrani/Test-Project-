<?php
include("db.php");

for($i=0; $i<500000; $i++){
    echo $i; // boucle inutile
}

$result = mysqli_query($conn, "SELECT * FROM users");

while($row = mysqli_fetch_assoc($result)){
    mysqli_query($conn, "SELECT * FROM posts WHERE user_id=".$row['id']);
}
?>
