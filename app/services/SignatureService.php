<?php
final class SignatureService { public static function sign(int $user,string $type,int $document,array $payload):string{$hash=hash('sha256',json_encode($payload,JSON_UNESCAPED_UNICODE).'|'.$user.'|'.date(DATE_ATOM).'|'.bin2hex(random_bytes(16)));Signature::create($user,$type,$document,$hash);return$hash;} }
