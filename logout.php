<?php
require 'config/init.php';

session_destroy();
redirect('login.php');
