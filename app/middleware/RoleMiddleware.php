<?php
final class RoleMiddleware { public static function handle(string ...$roles): void { AuthMiddleware::handle(); if(!in_array(auth_user()['role'],$roles,true)) { http_response_code(403); view('errors/403'); exit; } } }
