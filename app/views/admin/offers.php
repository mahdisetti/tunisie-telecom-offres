<h1>Validation des offres</h1>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Offre</th>
                <th>Partenaire</th>
                <th>Prix</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($offers as $offer): ?>
                <tr>
                    <td><?= e($offer['title']) ?></td>

                    <td><?= e($offer['company_name']) ?></td>

                    <td><?= e(money($offer['discounted_price'])) ?></td>

                    <td>
                        <span class="badge <?= e($offer['status']) ?>">
                            <?= e(status_label($offer['status'])) ?>
                        </span>
                    </td>

                    <td>
                        <?php if ($offer['status'] === 'pending'): ?>
                            <form
                                method="post"
                                action="<?= e(
                                    url('admin/offers/' . $offer['id'] . '/approve')
                                ) ?>"
                                class="inline"
                            >
                                <?= csrf_field() ?>

                                <button
                                    type="submit"
                                    class="link"
                                    style="color: #198754;"
                                >
                                    Publier
                                </button>
                            </form>

                            <form
                                method="post"
                                action="<?= e(
                                    url('admin/offers/' . $offer['id'] . '/reject')
                                ) ?>"
                                class="inline"
                            >
                                <?= csrf_field() ?>

                                <button
                                    type="submit"
                                    class="link"
                                    style="color: #fd7e14; margin-left: 12px;"
                                >
                                    Refuser
                                </button>
                            </form>
                        <?php endif; ?>

                        <a
                            class="link"
                            href="<?= e(
                                url('admin/offers/' . $offer['id'] . '/edit')
                            ) ?>"
                            style="margin-left: 12px;"
                        >
                            Modifier
                        </a>

                        <form
                            method="post"
                            action="<?= e(
                                url('admin/offers/' . $offer['id'] . '/delete')
                            ) ?>"
                            class="inline"
                            onsubmit="return confirm(
                                'Voulez-vous vraiment supprimer cette offre ?'
                            );"
                        >
                            <?= csrf_field() ?>

                            <button
                                type="submit"
                                class="link"
                                style="color: #dc3545; margin-left: 12px;"
                            >
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>