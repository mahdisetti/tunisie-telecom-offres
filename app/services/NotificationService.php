<?php
final class NotificationService { public static function send(int $user,string $title,string $message,string $link=''):void{Notification::create($user,$title,$message,$link);} }
