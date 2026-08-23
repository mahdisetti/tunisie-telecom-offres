<div class="error-page"><h1>500</h1><p>Une erreur est survenue</p><?php if(!empty($error)):?><pre><?=e($error)?></pre><?php endif;?><a href="<?=e(url())?>">Retour à l’accueil</a></div>
