<h1>Modifier une offre</h1>

<p>
    Modifiez les informations, les tarifs et la disponibilité de l’offre.
</p>

<form
    class="form-card two-columns"
    method="post"
    action="<?= e(
        url('admin/offers/' . $offer['id'] . '/edit')
    ) ?>"
>
    <?= csrf_field() ?>

    <label>
        Titre de l’offre

        <input
            type="text"
            name="title"
            value="<?= e($offer['title']) ?>"
            required
        >
    </label>

    <label>
        Catégorie

        <select
            name="category_id"
            required
        >
            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= e($category['id']) ?>"
                    <?= (int) $offer['category_id'] === (int) $category['id']
                        ? 'selected'
                        : '' ?>
                >
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Ville

        <input
            type="text"
            name="city"
            value="<?= e($offer['city']) ?>"
            required
        >
    </label>

    <label>
        Places disponibles

        <input
            type="number"
            name="available_places"
            value="<?= e($offer['available_places']) ?>"
            min="0"
            required
        >
    </label>

    <label>
        Prix initial en DT

        <input
            type="number"
            name="original_price"
            value="<?= e($offer['original_price']) ?>"
            min="0.01"
            step="0.01"
            required
        >
    </label>

    <label>
        Prix réduit en DT

        <input
            type="number"
            name="discounted_price"
            value="<?= e($offer['discounted_price']) ?>"
            min="0.01"
            step="0.01"
            required
        >
    </label>

    <label>
        Date de début

        <input
            type="date"
            name="start_date"
            value="<?= e($offer['start_date']) ?>"
            required
        >
    </label>

    <label>
        Date de fin

        <input
            type="date"
            name="end_date"
            value="<?= e($offer['end_date']) ?>"
            required
        >
    </label>

    <label class="wide">
        Description

        <textarea
            name="description"
            required
        ><?= e($offer['description']) ?></textarea>
    </label>

    <label class="wide">
        Statut

        <select
            name="status"
            required
        >
            <option
                value="pending"
                <?= $offer['status'] === 'pending' ? 'selected' : '' ?>
            >
                En attente
            </option>

            <option
                value="published"
                <?= $offer['status'] === 'published' ? 'selected' : '' ?>
            >
                Publiée
            </option>

            <option
                value="rejected"
                <?= $offer['status'] === 'rejected' ? 'selected' : '' ?>
            >
                Refusée
            </option>

            <option
                value="closed"
                <?= $offer['status'] === 'closed' ? 'selected' : '' ?>
            >
                Clôturée
            </option>
        </select>
    </label>

    <div class="wide">
        <button
            type="submit"
            class="button primary"
        >
            Enregistrer
        </button>

        <a
            href="<?= e(url('admin/offers')) ?>"
            style="margin-left: 12px;"
        >
            Annuler
        </a>
    </div>
</form>