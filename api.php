<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/session.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?: [];

if ($action === 'logout' && $method === 'POST') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time()-42000, $p['path'], $p['domain'] ?? '', $p['secure'], $p['httponly']);
    }
    session_destroy();
    jsonResponse(['success'=>true,'message'=>'Logged out.']);
}

requireLogin();

if ($action === 'profile' && $method === 'GET') {
    $s = $conn->prepare('SELECT full_name,email,phone,dob,gender,address FROM users WHERE id=?');
    $s->execute([$_SESSION['user_id']]);
    jsonResponse(['success'=>true,'profile'=>$s->fetch()]);
}

if ($action === 'appointments' && $method === 'GET') {
    $role = $_SESSION['role'] ?? 'patient';
    if (in_array($role, ['admin','doctor','receptionist'], true)) {
        $s = $conn->query("SELECT a.id,u.full_name AS patient_name,a.department,a.doctor,a.appointment_date AS date,a.appointment_time AS time,a.reason,a.status FROM appointments a JOIN users u ON u.id=a.user_id ORDER BY a.appointment_date DESC,a.id DESC");
    } else {
        $s = $conn->prepare('SELECT id,department,doctor,appointment_date AS date,appointment_time AS time,reason,status FROM appointments WHERE user_id=? ORDER BY appointment_date DESC,id DESC');
        $s->execute([$_SESSION['user_id']]);
    }
    jsonResponse(['success'=>true,'appointments'=>$s->fetchAll()]);
}

if ($action === 'book' && $method === 'POST') {
    $department=trim($input['department'] ?? '');
    $doctor=trim($input['doctor'] ?? '');
    $date=trim($input['date'] ?? '');
    $time=trim($input['time'] ?? '');
    $reason=trim($input['reason'] ?? '');
    $validDate=DateTime::createFromFormat('Y-m-d',$date);
    $allowedTimes=['09:00 AM','10:00 AM','11:00 AM','12:00 PM','02:00 PM','03:00 PM','04:00 PM'];
    $allowedDepartments=['Cardiology','Neurology','Medicine','General Medicine','Orthopedics','Dermatology','Pediatrics'];
    $allowedDoctors=['Dr. Rahman','Dr. Ahmed','Dr. Khan','Dr. Sultana'];
    if (!in_array($department,$allowedDepartments,true) || !in_array($doctor,$allowedDoctors,true) ||
        !$validDate || $validDate->format('Y-m-d')!==$date || $date<date('Y-m-d') ||
        !in_array($time,$allowedTimes,true) || $reason==='' || mb_strlen($reason)>1000) {
        jsonResponse(['success'=>false,'message'=>'Please enter valid appointment details.'],422);
    }
    $s=$conn->prepare('INSERT INTO appointments (user_id,department,doctor,appointment_date,appointment_time,reason) VALUES (?,?,?,?,?,?)');
    $s->execute([$_SESSION['user_id'],$department,$doctor,$date,$time,$reason]);
    jsonResponse(['success'=>true,'message'=>'Appointment booked successfully.']);
}

if ($action === 'update-status' && $method === 'POST') {
    requireRole(['admin','doctor','receptionist']);
    $id=(int)($input['id'] ?? 0);
    $status=$input['status'] ?? '';
    if ($id<1 || !in_array($status,['Pending','Approved','Completed','Cancelled'],true)) jsonResponse(['success'=>false,'message'=>'Invalid appointment update.'],422);
    $s=$conn->prepare('UPDATE appointments SET status=? WHERE id=?');
    $s->execute([$status,$id]);
    jsonResponse(['success'=>true,'message'=>'Appointment status updated.']);
}

if ($action === 'departments' && $method === 'GET') {
    $s=$conn->query('SELECT name FROM departments ORDER BY name');
    jsonResponse(['success'=>true,'departments'=>array_column($s->fetchAll(),'name')]);
}
if ($action === 'departments' && $method === 'POST') {
    requireRole(['admin']);
    $name=trim($input['name'] ?? '');
    if ($name==='' || mb_strlen($name)>100) jsonResponse(['success'=>false,'message'=>'Enter a valid department name.'],422);
    try {
        $s=$conn->prepare('INSERT INTO departments(name) VALUES(?)');
        $s->execute([$name]);
    } catch(PDOException $e) {
        if($e->getCode()==='23000') jsonResponse(['success'=>false,'message'=>'Department already exists.'],409);
        throw $e;
    }
    jsonResponse(['success'=>true,'message'=>'Department added successfully.']);
}
jsonResponse(['success'=>false,'message'=>'Unknown action.'],404);
