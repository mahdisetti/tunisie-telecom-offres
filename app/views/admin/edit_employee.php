<h1>Modifier un employé</h1>

<form
    class="form-card"
    method="post"
    action="<?= e(
        url(
            'admin/employees/'
            . $employee['id']
            . '/edit'
        )
    ) ?>"
>
    <?= csrf_field() ?>

    <label>
        Nom et prénom

        <input
            type="text"
            name="full_name"
            value="<?= e($employee['full_name']) ?>"
            required
        >
    </label>

    <label>
        E-mail professionnel

        <input
            type="email"
            name="email"
            value="<?= e($employee['email']) ?>"
            required
        >
    </label>

    <button
        type="submit"
        class="button primary"
    >
        Enregistrer les modifications
    </button>

    <a href="<?= e(url('admin/employees')) ?>">
        Annuler
    </a>
</form>