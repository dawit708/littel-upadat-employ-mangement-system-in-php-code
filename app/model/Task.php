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
function get_all_tasker_due_today($conn) {
    $sql = "SELECT * FROM tasker 
            WHERE DATE(due_date) = CURDATE()
            ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]);
    return $stmt->fetchAll();
}
function count_tasks_due_today($conn) {
    $sql = "SELECT id FROM tasker WHERE DATE(due_date) = CURDATE()";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]);
    return $stmt->rowCount();
}
function count_pending_tasks($conn) {
    $sql = "SELECT id FROM tasker WHERE status = 'pending'";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]);
    return $stmt->rowCount();
}
function count_in_progress_tasks($conn) {
    $sql = "SELECT id FROM tasker WHERE status = 'in_progress'";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]);
    return $stmt->rowCount();
}
function count_completed_tasks($conn) {
    $sql = "SELECT id FROM tasker WHERE status = 'completed'";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]);
    return $stmt->rowCount();
}
function get_all_tasker_overdue($conn) {
    $sql = "SELECT * FROM tasker 
            WHERE DATE(due_date) < CURDATE() AND status != 'completed' 
            ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]);
    return $stmt->fetchAll();
}
function count_tasks_overdue($conn) {
    $sql = "SELECT id FROM tasker WHERE DATE(due_date) < CURDATE() AND status != 'completed'";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]);
    return $stmt->rowCount();
}
function get_all_tasker_NoDeadline($conn) {
    $sql = "SELECT * FROM tasker 
            WHERE due_date IS NULL 
               OR due_date = '' 
               OR due_date = '0000-00-00'
            ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]);
    return $stmt->fetchAll();
}

function count_tasks_NoDeadline($conn) {
    $sql = "SELECT id FROM tasker 
            WHERE due_date IS NULL 
               OR due_date = '' 
               OR due_date = '0000-00-00'";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]);
    return $stmt->rowCount();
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
function count_tasks($conn) {
    $sql = "SELECT id FROM tasker";
    $stmt = $conn->prepare($sql);
    $stmt->execute([]); 
    return $stmt->rowCount();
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
function count_my_tasks($conn,$id) {
    $sql = "SELECT id FROM tasker WHERE  assigned_to =?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]); 
    return $stmt->rowCount();
}
function count_my_tasks_overdue($conn,$id) {
    $sql = "SELECT id FROM tasker WHERE DATE(due_date) < CURDATE() AND status != 'completed' AND assigned_to =?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->rowCount();
}
function count_my_tasks_NoDeadline($conn, $id) {

    $sql = "SELECT * FROM tasker
            WHERE assigned_to = ?
            AND (due_date IS NULL 
                 OR due_date = '0000-00-00'
                 OR due_date = '')
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetchAll();
}

function count_my_pending_tasks($conn,$id) {
    $sql = "SELECT id FROM tasker WHERE status = 'pending' AND assigned_to = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->rowCount();
}
function count_my_in_progress_tasks($conn,$id) {
    $sql = "SELECT id FROM tasker WHERE status = 'in_progress' AND assigned_to = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->rowCount();
}
function count_my_completed_tasks($conn,$id) {
    $sql = "SELECT id FROM tasker WHERE status = 'completed' AND assigned_to = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->rowCount();
}
?>



