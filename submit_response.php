<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user'])) { header('Location: login.php'); exit; }

if($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$survey_id = intval($_POST['survey_id']);
$user_id = intval($_SESSION['user']['id']);

$conn->query("INSERT INTO responses (survey_id, user_id) VALUES ($survey_id, $user_id)");
$response_id = $conn->insert_id;

// Loop through posted fields to capture answers. Fields named q_questionid
foreach($_POST as $k => $v){
    if(strpos($k,'q_') === 0){
        $qid = intval(substr($k,2));
        if(is_array($v)){
            // checkbox array
            $answer_text = implode('||', array_map(function($a) use($conn){ return $conn->real_escape_string($a); }, $v));
        } else {
            $answer_text = $conn->real_escape_string($v);
        }
        $conn->query("INSERT INTO answers (response_id, question_id, answer_text) VALUES ($response_id, $qid, '".$answer_text."')");
    }
}

header('Location: index.php?submitted=1');
exit;
