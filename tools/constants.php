<?php
$Days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
$Month = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
$one_hour = 60 * 60;
$one_day = $one_hour * 24;
$one_week = $one_day * 7;
$one_month = $one_day * 31;
$one_trimester = $one_month * 3;
$one_year = $one_day * 365;
$five_minute = 60 * 5;

function load_constants()
{
    global $Configuration;

    $prop = [];
    $Configuration->Properties = db_select_all("* FROM configuration", "codename");
    foreach ($Configuration->Properties as $i => $v)
	$prop[$v["codename"]] = $v["value"];
    $Configuration->Properties = $prop;
}

