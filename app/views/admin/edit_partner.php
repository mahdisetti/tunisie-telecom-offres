<h1>Modifier un partenaire</h1>

<p>
    Mettez à jour les informations de l’entreprise partenaire.
</p>

<form
    class="form-card"
    method="post"
    action="<?= e(
        url('admin/partners/' . $partner['id'] . '/edit')
    ) ?>"
>
    <?= csrf_field() ?>

    <label>
        Nom de l’entreprise

        <input
            type="text"
            name="company_name"
            value="<?= e($partner['company_name']) ?>"
            required
        >
    </label>

    <label>
        Type d’activité

        <select name="company_type" required>
            <?php
            $companyTypes = [
                'Hôtel',
                'Agence de voyages',
                'Restaurant',
                'Bien-être',
                'Autre'
            ];

            $currentType = $partner['company_type'] ?? '';

            if (
                $currentType !== ''
                && !in_array($currentType, $companyTypes, true)
            ) {
                $companyTypes[] = $currentType;
            }
            ?>

            <?php foreach ($companyTypes as $type): ?>
                <option
                    value="<?= e($type) ?>"
                    <?= $currentType === $type ? 'selected' : '' ?>
                >
                    <?= e($type) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Matricule fiscal

        <input
            type="text"
            name="registration_number"
            value="<?= e($partner['registration_number']) ?>"
            required
        >
    </label>

    <label>
        Ville

        <input
            type="text"
            name="city"
            value="<?= e($partner['city'] ?? '') ?>"
        >
    </label>

    <label>
        Téléphone

        <input
            type="tel"
            name="phone"
            value="<?= e($partner['phone'] ?? '') ?>"
        >
    </label>

    <button
        type="submit"
        class="button primary"
    >
        Enregistrer
    </button>

    <a
        href="<?= e(url('admin/partners')) ?>"
        style="margin-left: 12px;"
    >
        Annuler
    </a>
</form>