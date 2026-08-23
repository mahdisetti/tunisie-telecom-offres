<?php
function money(float|int|string $amount): string { return number_format((float)$amount, 0, ',', ' ') . ' DT'; }
function date_fr(?string $date): string { return $date ? date('d/m/Y',strtotime($date)) : '—'; }
function status_label(string $status): string { return ['pending'=>'En attente','approved'=>'Approuvée','rejected'=>'Refusée','published'=>'Publiée','closed'=>'Clôturée','open'=>'Ouvert','resolved'=>'Résolu','active'=>'Actif','suspended'=>'Suspendu'][$status]??$status; }
