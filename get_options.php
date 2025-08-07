<?php
require_once "database.php";

if(isset($_POST['name'])){
    $name = $_POST['name'];

    $classes = $conn->query("SELECT DISTINCT class FROM uniform WHERE name='$name' AND quantity>0 ORDER BY class ASC");
    $sections = $conn->query("SELECT DISTINCT section FROM uniform WHERE name='$name' AND quantity>0 ORDER BY section ASC");
    $types = $conn->query("SELECT DISTINCT type FROM uniform WHERE name='$name' AND quantity>0 ORDER BY type ASC");
    $sizes = $conn->query("SELECT DISTINCT size FROM uniform WHERE name='$name' AND quantity>0 ORDER BY size ASC");

    $res = [
        'class' => '<option value="">Select Class</option>',
        'section' => '<option value="">Select Section</option>',
        'type' => '<option value="">Select Type</option>',
        'size' => '<option value="">Select Size</option>'
    ];

    while($r = $classes->fetch_assoc()) $res['class'] .= "<option>{$r['class']}</option>";
    while($r = $sections->fetch_assoc()) $res['section'] .= "<option>{$r['section']}</option>";
    while($r = $types->fetch_assoc()) $res['type'] .= "<option>{$r['type']}</option>";
    while($r = $sizes->fetch_assoc()) $res['size'] .= "<option>{$r['size']}</option>";

    echo json_encode($res);
}
