<?php

function insert_tasker(PDO $conn, array $data): bool
{
    try {
        $sql = "INSERT INTO tasker (title, description, assigned_to, due_date) VALUES (?, ?, ?,?)";
        $stmt = $conn->prepare($sql);
        return $stmt->execute($data);
    } catch (PDOException $e) {
        error_log("Task Insert Error: " . $e->getMessage());
        return false;
    }
}
function get_all_tasker($conn) {
    $sql = "SELECT * FROM tasker ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]);
    
    if ($stmt->rowCount() > 0) {
        $tasker = $stmt->fetchAll();
    } else {
        $tasker = 0;
    }
    return $tasker;
}
function delete_task($conn, $data) {
    $sql = "DELETE FROM tasker WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute($data);
}


function get_task_by_id($conn, $id) {
    $sql = "SELECT * FROM tasker WHERE id = ? ";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]); 
    
    if ($stmt->rowCount() > 0) {
        $task = $stmt->fetch();
    } else {
        $task = 0;
    }
    return $task;
}

function Update_task($conn, $data) {
    $sql = "UPDATE tasker SET title=?, description=?, assigned_to=?,due_date=?WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute($data);
}
function Update_task_status($conn, $data){
    $sql = "UPDATE tasker SET status=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute($data);
}
function get_all_tasker_by_id($conn,$id) {
    $sql = "SELECT * FROM tasker WHERE assigned_to=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    
    if ($stmt->rowCount() > 0) {
        $tasker = $stmt->fetchAll();
    } else {
        $tasker = 0;
    }
    return $tasker;
}
?>



