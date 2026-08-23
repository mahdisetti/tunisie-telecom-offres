<?php
final class AuthController {
 public function login():void{if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$user=User::findByEmail(trim($_POST['email']??''));if(!$user||!password_verify($_POST['password']??'',$user['password_hash'])){flash('error','Identifiants incorrects.');redirect('login');}if($user['status']!=='active'){flash('error','Votre compte doit être validé par un administrateur.');redirect('login');}session_regenerate_id(true);unset($user['password_hash']);$_SESSION['user']=$user;redirect($user['role'].'/dashboard');}view('auth/login');}
 public function registerEmployee():void{if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();if(!valid_employee_email($_POST['email']??'')){flash('error','Utilisez votre adresse @tunisietelecom.tn.');redirect('register/employee');}$data=$_POST;$data['role']='employee';$data['status']='active';$id=User::create($data);Employee::create($id,$data);flash('success','Votre compte employé est créé. Connectez-vous.');redirect('login');}view('auth/register_employee');}
 public function registerPartner():void{if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$data=$_POST;$data['role']='partner';$id=User::create($data);Partner::create($id,$data);flash('success','Votre demande partenaire est en attente de validation.');redirect('login');}view('auth/register_partner');}
 public function logout():void{verify_csrf();$_SESSION=[];session_destroy();redirect('login');}
 public function forgotPassword():void{view('auth/forgot_password');}
}
