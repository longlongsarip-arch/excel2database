<?php
require 'SimpleXLSX.php';

if (class_exists('SimpleXLSX')) {
    echo "SimpleXLSX is loaded!";
} else {
    echo "SimpleXLSX not found!";
} 