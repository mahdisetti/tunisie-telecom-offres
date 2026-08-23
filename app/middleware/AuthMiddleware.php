<?php
final class AuthMiddleware { public static function handle(): void { if(!auth_user()) { flash('error','Veuillez vous connecter.'); redirect('login'); } } }
