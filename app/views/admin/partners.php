<h1>Gestion des partenaires</h1>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Entreprise</th>
                <th>Type</th>
                <th>Ville</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($partners as $partner): ?>
                <tr>
                    <td><?= e($partner['company_name']) ?></td>

                    <td><?= e($partner['company_type']) ?></td>

                    <td><?= e($partner['city']) ?></td>

                    <td>
                        <span class="badge <?= e($partner['status']) ?>">
                            <?= e(status_label($partner['status'])) ?>
                        </span>
                    </td>

                    <td>
                        <?php if ($partner['status'] === 'pending'): ?>
                            <form
                                method="post"
                                action="<?= e(
                                    url(
                                        'admin/partners/'
                                        . $partner['user_id']
                                        . '/approve'
                                    )
                                ) ?>"
                                class="inline"
                            >
                                <?= csrf_field() ?>

                                <button
                                    type="submit"
                                    class="link"
                                    style="color: #198754;"
                                >
                                    Approuver
                                </button>
                            </form>
                        <?php endif; ?>

                        <a
                            href="<?= e(
                                url(
                                    'admin/partners/'
                                    . $partner['id']
                                    . '/edit'
                                )
                            ) ?>"
                            class="link"
                            style="margin-left: 12px;"
                        >
                            Modifier
                        </a>

                        <?php if ($partner['status'] === 'active'): ?>
                            <form
                                method="post"
                                action="<?= e(
                                    url(
                                        'admin/partners/'
                                        . $partner['user_id']
                                        . '/suspend'
                                    )
                                ) ?>"
                                class="inline"
                                onsubmit="return confirm(
                                    'Voulez-vous suspendre ce partenaire ?'
                                );"
                            >
                                <?= csrf_field() ?>

                                <button
                                    type="submit"
                                    class="link"
                                    style="color: #fd7e14; margin-left: 12px;"
                                >
                                    Suspendre
                                </button>
                            </form>
                        <?php endif; ?>

                        <?php if ($partner['status'] === 'suspended'): ?>
                            <form
                                method="post"
                                action="<?= e(
                                    url(
                                        'admin/partners/'
                                        . $partner['user_id']
                                        . '/approve'
                                    )
                                ) ?>"
                                class="inline"
                            >
                                <?= csrf_field() ?>

                                <button
                                    type="submit"
                                    class="link"
                                    style="color: #198754; margin-left: 12px;"
                                >
                                    Réactiver
                                </button>
                            </form>
                        <?php endif; ?>

                        <form
                            method="post"
                            action="<?= e(
                                url(
                                    'admin/partners/'
                                    . $partner['id']
                                    . '/delete'
                                )
                            ) ?>"
                            class="inline"
                            onsubmit="return confirm(
                                'Voulez-vous vraiment supprimer ce partenaire ?'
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