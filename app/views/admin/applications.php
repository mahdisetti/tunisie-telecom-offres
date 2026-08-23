<h1>Toutes les demandes</h1>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Employé</th>
                <th>Offre</th>
                <th>Partenaire</th>
                <th>Bénéficiaires</th>
                <th>Date souhaitée</th>
                <th>Date de demande</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($applications as $application): ?>
                <tr>
                    <td><?= e($application['full_name']) ?></td>

                    <td><?= e($application['title']) ?></td>

                    <td><?= e($application['company_name']) ?></td>

                    <td><?= e($application['beneficiary_count']) ?></td>

                    <td>
                        <?= e(date_fr($application['preferred_date'])) ?>
                    </td>

                    <td>
                        <?= e(date_fr($application['created_at'])) ?>
                    </td>

                    <td>
                        <span
                            class="badge <?= e($application['status']) ?>"
                        >
                            <?= e(
                                status_label($application['status'])
                            ) ?>
                        </span>
                    </td>

                    <td>
                        <?php if ($application['status'] === 'pending'): ?>
                            <form
                                method="post"
                                action="<?= e(
                                    url(
                                        'admin/applications/'
                                        . $application['id']
                                        . '/status'
                                    )
                                ) ?>"
                                class="inline"
                            >
                                <?= csrf_field() ?>

                                <input
                                    type="hidden"
                                    name="status"
                                    value="approved"
                                >

                                <button
                                    type="submit"
                                    class="link"
                                    style="color: #198754;"
                                >
                                    Approuver
                                </button>
                            </form>

                            <form
                                method="post"
                                action="<?= e(
                                    url(
                                        'admin/applications/'
                                        . $application['id']
                                        . '/status'
                                    )
                                ) ?>"
                                class="inline"
                            >
                                <?= csrf_field() ?>

                                <input
                                    type="hidden"
                                    name="status"
                                    value="rejected"
                                >

                                <button
                                    type="submit"
                                    class="link"
                                    style="
                                        color: #fd7e14;
                                        margin-left: 12px;
                                    "
                                >
                                    Refuser
                                </button>
                            </form>
                        <?php endif; ?>

                        <a
                            href="<?= e(
                                url(
                                    'admin/applications/'
                                    . $application['id']
                                    . '/edit'
                                )
                            ) ?>"
                            class="link"
                            style="margin-left: 12px;"
                        >
                            Modifier
                        </a>

                        <form
                            method="post"
                            action="<?= e(
                                url(
                                    'admin/applications/'
                                    . $application['id']
                                    . '/delete'
                                )
                            ) ?>"
                            class="inline"
                            onsubmit="return confirm(
                                'Voulez-vous vraiment supprimer cette demande ?'
                            );"
                        >
                            <?= csrf_field() ?>

                            <button
                                type="submit"
                                class="link"
                                style="
                                    color: #dc3545;
                                    margin-left: 12px;
                                "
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