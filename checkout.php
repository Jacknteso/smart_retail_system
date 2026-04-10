<?php
require 'config.php';
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
if($_SERVER['REQUEST_METHOD']!=='POST'){ header('Location: products.php'); exit; }
$data = json_decode(file_get_contents('php://input'), true);
if(!$data || empty($data['items'])){ http_response_code(400); echo json_encode(['error'=>'No items']); exit;}
$db = db_connect();
$db->begin_transaction();
try{
    $user_id = $_SESSION['user']['id'];
    $stmt = $db->prepare('INSERT INTO orders (user_id,total,created_at) VALUES (?,?,NOW())');
    $stmt->bind_param('id',$user_id,$data['total']);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $it_st = $db->prepare('INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)');
    foreach($data['items'] as $it){
        $it_st->bind_param('iiid',$order_id,$it['id'],$it['qty'],$it['price']);
        $it_st->execute();
        // Reduce stock
        $db->query('UPDATE products SET stock = stock - '.intval($it['qty']).' WHERE id='.intval($it['id']));
    }
    $db->commit();
    echo json_encode(['success'=>true,'order_id'=>$order_id]);
}catch(Exception $e){
    $db->rollback();
    http_response_code(500);
    echo json_encode(['error'=>'Server error']);
}
