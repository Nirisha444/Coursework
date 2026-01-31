<?php
function e($data){
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function redirect($page){
    header("Location: $page");
    exit;
}
?>
