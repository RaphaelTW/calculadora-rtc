<?php
// Router only for the isolated PHP built-in test server. Apache uses .htaccess.
if(PHP_SAPI!=='cli-server')exit(1);
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if($path==='/api/index.php')return false;
if($path==='/'||$path==='/index.php')return false;
if(str_starts_with($path,'/assets/'))return false;
http_response_code(403);echo 'Forbidden';return true;
