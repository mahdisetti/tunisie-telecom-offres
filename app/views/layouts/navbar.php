<header class="topbar">
    <span>
        Tunisie Telecom /
        <?= e(ucfirst(auth_user()['role'])) ?>
    </span>

    <div>
        <?= e(auth_user()['full_name']) ?>

        <form
            method="post"
            action="<?= e(url('logout')) ?>"
            class="inline"
        >
            <?= csrf_field() ?>

            <button
                type="submit"
                class="logout-button"
            >
                Déconnexion
            </button>
        </form>
    </div>
</header>