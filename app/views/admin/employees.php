<h1>Gestion des employés</h1>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>E-mail</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($employees as $employee): ?>
                <tr>
                    <td><?= e($employee['full_name']) ?></td>

                    <td><?= e($employee['email']) ?></td>

                    <td>
                        <span class="badge <?= e($employee['status']) ?>">
                            <?= e(status_label($employee['status'])) ?>
                        </span>
                    </td>

                    <td>
                        <a
                            class="link"
                            href="<?= e(
                                url('admin/employees/' . $employee['id'] . '/edit')
                            ) ?>"
                        >
                            Modifier
                        </a>

                        <form
                            method="post"
                            action="<?= e(
                                url('admin/employees/' . $employee['id'] . '/delete')
                            ) ?>"
                            class="inline"
                            onsubmit="return confirm(
                                'Voulez-vous vraiment supprimer cet employé ?'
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