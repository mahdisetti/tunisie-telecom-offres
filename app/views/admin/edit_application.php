<h1>Modifier une demande</h1>

<p>
    Ajustez les informations de la demande et son statut.
</p>

<form
    class="form-card"
    method="post"
    action="<?= e(
        url('admin/applications/' . $application['id'] . '/edit')
    ) ?>"
>
    <?= csrf_field() ?>

    <label>
        Employé

        <input
            type="text"
            value="<?= e($application['full_name']) ?>"
            readonly
        >
    </label>

    <label>
        Matricule employé

        <input
            type="text"
            value="<?= e($application['employee_number']) ?>"
            readonly
        >
    </label>

    <label>
        Offre

        <input
            type="text"
            value="<?= e($application['title']) ?>"
            readonly
        >
    </label>

    <label>
        Partenaire

        <input
            type="text"
            value="<?= e($application['company_name']) ?>"
            readonly
        >
    </label>

    <label>
        Nombre de bénéficiaires

        <input
            type="number"
            name="beneficiary_count"
            value="<?= e($application['beneficiary_count']) ?>"
            min="1"
            required
        >
    </label>

    <label>
        Date souhaitée

        <input
            type="date"
            name="preferred_date"
            value="<?= e($application['preferred_date']) ?>"
            required
        >
    </label>

    <label>
        Commentaire

        <textarea name="notes"><?= e(
            $application['notes'] ?? ''
        ) ?></textarea>
    </label>

    <label>
        Statut

        <select
            name="status"
            required
        >
            <option
                value="pending"
                <?= $application['status'] === 'pending' ? 'selected' : '' ?>
            >
                En attente
            </option>

            <option
                value="approved"
                <?= $application['status'] === 'approved' ? 'selected' : '' ?>
            >
                Approuvée
            </option>

            <option
                value="rejected"
                <?= $application['status'] === 'rejected' ? 'selected' : '' ?>
            >
                Refusée
            </option>

            <option
                value="redeemed"
                <?= $application['status'] === 'redeemed' ? 'selected' : '' ?>
            >
                Utilisée
            </option>
        </select>
    </label>

    <button
        type="submit"
        class="button primary"
    >
        Enregistrer
    </button>

    <a
        href="<?= e(url('admin/applications')) ?>"
        style="margin-left: 12px;"
    >
        Annuler
    </a>
</form>