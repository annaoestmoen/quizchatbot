<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

set_error_handler(function($errno, $errstr, $errfile, $errline){
    echo "PHP Error [$errno]: $errstr in $errfile på linje $errline";
});
