<?php

final class AdminController
{
    /*
    |--------------------------------------------------------------------------
    | Tableau de bord
    |--------------------------------------------------------------------------
    */

    public function dashboard(): void
    {
        RoleMiddleware::handle('admin');

        $partners = Partner::all();
        $offers = Offer::all();
        $applications = Application::all();

        view(
            'admin/dashboard',
            compact('partners', 'offers', 'applications')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Gestion des employés
    |--------------------------------------------------------------------------
    */

    public function employees(): void
    {
        RoleMiddleware::handle('admin');

        $employees = User::byRole('employee');

        view('admin/employees', compact('employees'));
    }

    public function editEmployee(int $id): void
    {
        RoleMiddleware::handle('admin');

        $employee = User::find($id);

        if (!$employee || $employee['role'] !== 'employee') {
            http_response_code(404);
            view('errors/404');
            return;
        }

        view('admin/edit_employee', compact('employee'));
    }

    public function updateEmployee(int $id): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $employee = User::find($id);

        if (!$employee || $employee['role'] !== 'employee') {
            http_response_code(404);
            view('errors/404');
            return;
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $status = $_POST['status'] ?? 'active';

        if (
            $fullName === ''
            || !valid_employee_email($email)
            || !in_array($status, ['active', 'suspended'], true)
        ) {
            flash(
                'error',
                'Veuillez vérifier les informations de l’employé.'
            );

            redirect('admin/employees/' . $id . '/edit');
        }

        User::update($id, [
            'full_name' => $fullName,
            'email' => $email,
            'status' => $status
        ]);

        flash('success', 'Employé modifié avec succès.');
        redirect('admin/employees');
    }

    public function deleteEmployee(int $id): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $employee = User::find($id);

        if (!$employee || $employee['role'] !== 'employee') {
            http_response_code(404);
            view('errors/404');
            return;
        }

        try {
            User::delete($id);

            flash('success', 'Employé supprimé avec succès.');
        } catch (PDOException $exception) {
            flash(
                'error',
                'Impossible de supprimer cet employé, car des demandes lui sont associées. Vous pouvez suspendre son compte.'
            );
        }

        redirect('admin/employees');
    }

    /*
    |--------------------------------------------------------------------------
    | Gestion des partenaires
    |--------------------------------------------------------------------------
    */

    public function partners(): void
    {
        RoleMiddleware::handle('admin');

        $partners = Partner::all();

        view('admin/partners', compact('partners'));
    }

    public function approvePartner(int $userId): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $user = User::find($userId);

        if (!$user || $user['role'] !== 'partner') {
            http_response_code(404);
            view('errors/404');
            return;
        }

        User::updateStatus($userId, 'active');

        flash('success', 'Partenaire approuvé avec succès.');
        redirect('admin/partners');
    }

    public function suspendPartner(int $userId): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $user = User::find($userId);

        if (!$user || $user['role'] !== 'partner') {
            http_response_code(404);
            view('errors/404');
            return;
        }

        User::updateStatus($userId, 'suspended');

        flash('success', 'Partenaire suspendu avec succès.');
        redirect('admin/partners');
    }

    public function editPartner(int $id): void
    {
        RoleMiddleware::handle('admin');

        $partner = Partner::find($id);

        if (!$partner) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        view('admin/edit_partner', compact('partner'));
    }

    public function updatePartner(int $id): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $partner = Partner::find($id);

        if (!$partner) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        $data = [
            'company_name' => trim($_POST['company_name'] ?? ''),
            'company_type' => trim($_POST['company_type'] ?? ''),
            'registration_number' =>
                trim($_POST['registration_number'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
            'phone' => trim($_POST['phone'] ?? '')
        ];

        if (
            $data['company_name'] === ''
            || $data['company_type'] === ''
            || $data['registration_number'] === ''
        ) {
            flash(
                'error',
                'Le nom, le type et le matricule fiscal sont obligatoires.'
            );

            redirect('admin/partners/' . $id . '/edit');
        }

        Partner::update($id, $data);

        flash('success', 'Partenaire modifié avec succès.');
        redirect('admin/partners');
    }

    public function deletePartner(int $id): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $partner = Partner::find($id);

        if (!$partner) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        try {
            Partner::delete($id);

            flash('success', 'Partenaire supprimé avec succès.');
        } catch (PDOException $exception) {
            flash(
                'error',
                'Impossible de supprimer ce partenaire, car des offres lui sont associées. Vous pouvez suspendre son compte.'
            );
        }

        redirect('admin/partners');
    }

    /*
    |--------------------------------------------------------------------------
    | Gestion des offres
    |--------------------------------------------------------------------------
    */

    public function offers(): void
    {
        RoleMiddleware::handle('admin');

        $offers = Offer::all();

        view('admin/offers', compact('offers'));
    }

    public function approveOffer(int $id): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $offer = Offer::find($id);

        if (!$offer) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        Offer::updateStatus($id, 'published');

        flash('success', 'Offre publiée avec succès.');
        redirect('admin/offers');
    }

    public function rejectOffer(int $id): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $offer = Offer::find($id);

        if (!$offer) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        Offer::updateStatus($id, 'rejected');

        flash('success', 'Offre refusée.');
        redirect('admin/offers');
    }

    public function editOffer(int $id): void
    {
        RoleMiddleware::handle('admin');

        $offer = Offer::find($id);

        if (!$offer) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        $categories = Category::all();

        view(
            'admin/edit_offer',
            compact('offer', 'categories')
        );
    }

    public function updateOffer(int $id): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $offer = Offer::find($id);

        if (!$offer) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        $data = [
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'city' => trim($_POST['city'] ?? ''),
            'original_price' =>
                (float) ($_POST['original_price'] ?? 0),
            'discounted_price' =>
                (float) ($_POST['discounted_price'] ?? 0),
            'available_places' =>
                (int) ($_POST['available_places'] ?? 0),
            'start_date' => $_POST['start_date'] ?? '',
            'end_date' => $_POST['end_date'] ?? '',
            'status' => $_POST['status'] ?? 'pending'
        ];

        if (
            $data['category_id'] <= 0
            || $data['title'] === ''
            || $data['description'] === ''
            || $data['city'] === ''
            || $data['original_price'] <= 0
            || $data['discounted_price'] <= 0
            || $data['discounted_price'] >= $data['original_price']
            || $data['available_places'] < 0
            || $data['start_date'] === ''
            || $data['end_date'] === ''
            || $data['end_date'] < $data['start_date']
            || !in_array(
                $data['status'],
                ['pending', 'published', 'rejected', 'closed'],
                true
            )
        ) {
            flash(
                'error',
                'Veuillez vérifier les informations de l’offre.'
            );

            redirect('admin/offers/' . $id . '/edit');
        }

        Offer::update($id, $data);

        flash('success', 'Offre modifiée avec succès.');
        redirect('admin/offers');
    }

    public function deleteOffer(int $id): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $offer = Offer::find($id);

        if (!$offer) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        try {
            Offer::delete($id);

            flash('success', 'Offre supprimée avec succès.');
        } catch (PDOException $exception) {
            flash(
                'error',
                'Impossible de supprimer cette offre, car des demandes lui sont associées. Vous pouvez fermer l’offre.'
            );
        }

        redirect('admin/offers');
    }

    /*
    |--------------------------------------------------------------------------
    | Gestion des demandes
    |--------------------------------------------------------------------------
    */

    public function applications(): void
    {
        RoleMiddleware::handle('admin');

        $applications = Application::all();

        view('admin/applications', compact('applications'));
    }

    public function editApplication(int $id): void
    {
        RoleMiddleware::handle('admin');

        $application = Application::find($id);

        if (!$application) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        view(
            'admin/edit_application',
            compact('application')
        );
    }

    public function updateApplication(int $id): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $application = Application::find($id);

        if (!$application) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        $data = [
            'beneficiary_count' =>
                (int) ($_POST['beneficiary_count'] ?? 1),
            'preferred_date' => $_POST['preferred_date'] ?? '',
            'notes' => trim($_POST['notes'] ?? ''),
            'status' => $_POST['status'] ?? 'pending'
        ];

        if (
            $data['beneficiary_count'] < 1
            || $data['preferred_date'] === ''
            || !in_array(
                $data['status'],
                ['pending', 'approved', 'rejected', 'redeemed'],
                true
            )
        ) {
            flash(
                'error',
                'Veuillez vérifier les informations de la demande.'
            );

            redirect('admin/applications/' . $id . '/edit');
        }

        Application::update($id, $data);

        flash('success', 'Demande modifiée avec succès.');
        redirect('admin/applications');
    }

    public function deleteApplication(int $id): void
    {
        RoleMiddleware::handle('admin');
        verify_csrf();

        $application = Application::find($id);

        if (!$application) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        try {
            Application::delete($id);

            flash('success', 'Demande supprimée avec succès.');
        } catch (PDOException $exception) {
            flash(
                'error',
                'Impossible de supprimer cette demande.'
            );
        }

        redirect('admin/applications');
    }

    /*
    |--------------------------------------------------------------------------
    | Gestion des catégories
    |--------------------------------------------------------------------------
    */

    public function categories(): void
    {
        RoleMiddleware::handle('admin');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $name = trim($_POST['name'] ?? '');

            if ($name === '') {
                flash(
                    'error',
                    'Le nom de la catégorie est obligatoire.'
                );

                redirect('admin/categories');
            }

            try {
                Category::create($name);

                flash(
                    'success',
                    'Catégorie ajoutée avec succès.'
                );
            } catch (PDOException $exception) {
                flash(
                    'error',
                    'Cette catégorie existe déjà.'
                );
            }

            redirect('admin/categories');
        }

        $categories = Category::all();

        view('admin/categories', compact('categories'));
    }
}