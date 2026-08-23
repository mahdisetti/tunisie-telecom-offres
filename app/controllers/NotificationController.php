<?php
final class NotificationController {public function index():void{AuthMiddleware::handle();header('Content-Type: application/json');echo json_encode(Notification::byUser((int)auth_user()['id']),JSON_UNESCAPED_UNICODE);}}
