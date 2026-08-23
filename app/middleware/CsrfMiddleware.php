<?php
final class CsrfMiddleware { public static function handle(): void { if($_SERVER['REQUEST_METHOD']==='POST') verify_csrf(); } }
