<?php
final class PdfService {public static function applicationHtml(array $application):string{return '<h1>Formulaire Tunisie Telecom</h1><p>Offre : '.e($application['title']).'</p><p>Référence : '.e((string)$application['id']).'</p><p>Date : '.e(date_fr($application['created_at'])).'</p>';}}
