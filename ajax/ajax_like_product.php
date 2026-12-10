<?php

include_once($_SERVER["DOCUMENT_ROOT"]."/php/account-manager.php");
include_once($_SERVER["DOCUMENT_ROOT"]."/php/connection.php");


if($data) {
    if(isset($_GET["p_id"])){
        $product_id = htmlentities($_GET["p_id"]);
    
        $like_stmt = $pdo->prepare("SELECT * FROM wishlist WHERE customer_id = ? AND product_id = ? ORDER BY wishlist_id DESC LIMIT ?, ?");
        $like_stmt->execute([$data->customer_id,$product_id, 0, 1]);
        $like_data = $like_stmt->fetchAll(PDO::FETCH_OBJ);
        
        if(count($like_data)>0){
            foreach($like_data as $ld){
                $delete_like_stmt = $pdo->prepare("DELETE FROM wishlist WHERE wishlist_id = ?");
                $delete_like_stmt->execute([$ld->wishlist_id]);
            }

            $customer_like_stmt = $pdo->prepare("SELECT * FROM wishlist WHERE customer_id = ? ORDER BY wishlist_id DESC LIMIT ?, ?");
            $customer_like_stmt->execute([$data->customer_id, 0, 300]);
            $customer_like_data = $customer_like_stmt->fetchAll(PDO::FETCH_OBJ);

            echo count($customer_like_data);
        } else {
            $insert_like_stmt = $pdo->prepare("INSERT INTO wishlist(customer_id, product_id) VALUES(?,?)");
            $insert_like_stmt->execute([$data->customer_id, $product_id]);
            
            $customer_like_stmt = $pdo->prepare("SELECT * FROM wishlist WHERE customer_id = ? ORDER BY wishlist_id DESC LIMIT ?, ?");
            $customer_like_stmt->execute([$data->customer_id, 0, 300]);
            $customer_like_data = $customer_like_stmt->fetchAll(PDO::FETCH_OBJ);
            
            echo count($customer_like_data);
        }
    }
} else {
    include_once($_SERVER["DOCUMENT_ROOT"]."/ajax/ajax_signin_popup.php");
}
?>