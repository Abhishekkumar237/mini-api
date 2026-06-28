<?php

header("Content-Type: application/json");

$tips = [
    "Study every day",
    "Take short breaks",
    "Practice coding",
    "Revise your notes",
    "Sleep well before exams"
];

echo json_encode($tips);

?>