<?php

//URL Base e dinamica

$BASE_URL = "http://" . $_SERVER['SERVER_NAME'].dirname($_SERVER['REQUEST_URI'].'?').'/';