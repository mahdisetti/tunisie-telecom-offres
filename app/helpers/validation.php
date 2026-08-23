<?php
function required_fields(array $data, array $fields): array { $errors=[]; foreach($fields as $field) if(trim((string)($data[$field]??''))==='') $errors[$field]='Ce champ est obligatoire.'; return $errors; }
function valid_email(string $email): bool { return filter_var($email,FILTER_VALIDATE_EMAIL)!==false; }
function valid_employee_email(string $email): bool { return valid_email($email) && str_ends_with(strtolower($email),'@tunisietelecom.tn'); }
