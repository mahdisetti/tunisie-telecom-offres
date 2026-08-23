<?php
class Signature { public static function create(int $user,string $type,int $document,string $hash):void{$s=Database::connect()->prepare('INSERT INTO signatures(user_id,document_type,document_id,signature_hash,ip_address,user_agent) VALUES(?,?,?,?,?,?)');$s->execute([$user,$type,$document,$hash,$_SERVER['REMOTE_ADDR']??'',substr($_SERVER['HTTP_USER_AGENT']??'',0,255)]);} }
