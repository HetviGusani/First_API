<?php 

    include('connect.php');

    $pname=$_POST['p_name'];
    $price=$_POST['p_price'];
    $des=$_POST['p_des'];
    $location=$_POST['p_location'];

    if($pname==""&&$price==""&&$des==""&&$location==""){
        echo '0';
    }else{
        $query="insert into hetvi_products(p_name,p_price,p_des,p_location) values('$pname','$price','$des','$location')";
        mysqli_query($con,$query);    
    }

?>