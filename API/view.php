<?php 

    include 'connect.php';

    $query="Select * from hetvi_products";
    $result=mysqli_query($con,$query);
    $response=array();

    while($row=mysqli_fetch_array($result)){
        $value["id"]=$row["id"];
        $value["p_name"]=$row["p_name"];
        $value["p_price"]=$row["p_price"];
        $value["p_des"]=$row["p_des"];
        $value["p_location"]=$row["p_location"];
        array_push($response,$value);
    }

    echo json_encode($response);
    mysqli_close($con);

?>