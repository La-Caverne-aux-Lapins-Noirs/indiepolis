<?php

// @codeCoverageIgnoreStart
@define("UNIT_TEST", 0);
$LocalTest = false;
$BaseDir = substr($_SERVER["PHP_SELF"], 0, 5);
$BaseDir = ($BaseDir == "/api/" || $BaseDir == "/dres") ? "../" : "";

if ($BaseDir == "")
{
    function debug_response() {}
}

require_once (__DIR__."/response.php");
require_once (__DIR__."/database.php");
require_once (__DIR__."/db_connect.php");
foreach (glob(__DIR__."/*.php") as $file)
{
    require_once ($file);
}

