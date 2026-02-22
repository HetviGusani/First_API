<?php 

    include 'connect.php';

    $id=$_POST["id"];
    $pname=$_POST['p_name'];
    $price=$_POST['p_price'];
    $des=$_POST['p_des'];
    $location=$_POST['p_location'];

    $sql="update hetvi_products set p_name='$pname',p_price='$price',p_des='$des',p_location='$location' where id='$id'";

     if(mysqli_query($con,$sql)){
        echo "Updated Successfully.";
    }else{
        echo "Error : ".mysqli_error($con);
    }

?>