<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/config/app.php';
$routes=[];
function route(string $method,string $pattern,callable $handler):void{global$routes;$routes[]=[$method,$pattern,$handler];}
foreach(['web','auth','employee','partner','admin'] as$file)require BASE_PATH.'/routes/'.$file.'.php';
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);$base=parse_url(url(),PHP_URL_PATH);if($base&&str_starts_with($path,$base))$path=substr($path,strlen($base));$path='/'.trim($path,'/');$method=$_SERVER['REQUEST_METHOD'];
foreach($routes as[$verb,$pattern,$handler]){$regex='#^'.preg_replace('#\{[^/]+\}#','([0-9]+)',rtrim($pattern,'/')?:'/').'$#';if($verb===$method&&preg_match($regex,$path,$matches)){array_shift($matches);try{$handler(...array_map('intval',$matches));}catch(Throwable$e){error_log((string)$e);http_response_code(500);view('errors/500',['error'=>env('APP_DEBUG','false')==='true'?$e->getMessage():'']);}exit;}}
http_response_code(404);view('errors/404');
