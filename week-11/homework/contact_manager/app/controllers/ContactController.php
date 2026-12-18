<?php
/**
 * File: app/controllers/ContactController.php
 * Description: Controller coordinating HTTP requests, server-side validation,
 *              flash messages, ContactModel operations, and View rendering.
 */

namespace App\Controllers;

use App\Models\ContactModel;

class ContactController
{
    private ContactModel $contactModel;

    /** @var array<int, string> */
    private array $allowedGroups = ['Family', 'Friends', 'Work', 'Other', 'General'];

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    /**
     * GET / — List all contacts with search and sorting.
     */
    public function index(): void
    {
        $search = trim((string)(filter_input(INPUT_GET, 'search', FILTER_UNSAFE_RAW) ?? ''));
        $sort   = (string)(filter_input(INPUT_GET, 'sort', FILTER_UNSAFE_RAW) ?? 'created_at');
        $dir    = strtolower((string)(filter_input(INPUT_GET, 'dir', FILTER_UNSAFE_RAW) ?? 'desc'));
        $dir    = ($dir === 'asc') ? 'ASC' : 'DESC';

        $allowedSortColumns = ['name', 'email', 'phone', 'group_name', 'created_at'];
        if (!in_array($sort, $allowedSortColumns, true)) {
            $sort = 'created_at';
        }

        $contacts = $this->contactModel->getAll($search, $sort, $dir);

        $this->render('contacts/index', [
            'contacts'      => $contacts,
            'totalContacts' => count($contacts),
            'search'        => $search,
            'sort'          => $sort,
            'dir'           => $dir,
        ], 'All Contacts');
    }

    /**
     * GET /create — Display the Add New Contact form.
     */
    public function create(): void
    {
        $formData = [
            'name'       => '',
            'email'      => '',
            'phone'      => '',
            'group_name' => 'General',
            'notes'      => '',
        ];

        $this->render('contacts/create', [
            'formData'      => $formData,
            'errors'        => [],
            'allowedGroups' => $this->allowedGroups,
        ], 'Add New Contact');
    }

    /**
     * POST /store — Validate and persist a new contact.
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/create');
        }

        $formData = $this->extractFormInput();
        $errors   = $this->validateContact($formData);

        if (!empty($errors)) {
            $this->render('contacts/create', [
                'formData'      => $formData,
                'errors'        => $errors,
                'allowedGroups' => $this->allowedGroups,
            ], 'Add New Contact');
            return;
        }

        $this->contactModel->create($formData);
        $this->setFlash('Contact "' . $formData['name'] . '" added successfully!', 'success');
        $this->redirect('/');
    }

    /**
     * GET /edit?id=X — Display the Edit Contact form pre-filled with existing data.
     */
    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $contact = ($id && $id > 0) ? $this->contactModel->findById($id) : null;

        if (!$contact) {
            $this->render('contacts/not_found', [], 'Contact Not Found');
            return;
        }

        $formData = [
            'name'       => $contact['name'],
            'email'      => $contact['email'],
            'phone'      => (string)($contact['phone'] ?? ''),
            'group_name' => $contact['group_name'],
            'notes'      => (string)($contact['notes'] ?? ''),
        ];

        $this->render('contacts/edit', [
            'id'            => $id,
            'formData'      => $formData,
            'errors'        => [],
            'allowedGroups' => $this->allowedGroups,
        ], 'Edit Contact');
    }

    /**
     * POST /update — Validate and update an existing contact.
     */
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        }

        $contact = ($id && $id > 0) ? $this->contactModel->findById($id) : null;
        if (!$contact) {
            $this->render('contacts/not_found', [], 'Contact Not Found');
            return;
        }

        $formData = $this->extractFormInput();
        $errors   = $this->validateContact($formData, $id);

        if (!empty($errors)) {
            $this->render('contacts/edit', [
                'id'            => $id,
                'formData'      => $formData,
                'errors'        => $errors,
                'allowedGroups' => $this->allowedGroups,
            ], 'Edit Contact');
            return;
        }

        $this->contactModel->update($id, $formData);
        $this->setFlash('Contact "' . $formData['name'] . '" updated successfully!', 'success');
        $this->redirect('/');
    }

    /**
     * GET /delete?id=X (confirmation) & POST /delete (perform deletion).
     */
    public function delete(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        }

        $contact = ($id && $id > 0) ? $this->contactModel->findById($id) : null;
        if (!$contact) {
            $this->setFlash('Contact not found or has already been deleted.', 'error');
            $this->redirect('/');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->contactModel->delete($id);
            $this->setFlash('Contact "' . $contact['name'] . '" deleted successfully!', 'success');
            $this->redirect('/');
        }

        $this->render('contacts/delete', [
            'contact' => $contact,
        ], 'Delete Contact');
    }

    /**
     * Extracts and trims submitted contact form fields.
     *
     * @return array<string, string>
     */
    private function extractFormInput(): array
    {
        $group = trim((string)(filter_input(INPUT_POST, 'group_name', FILTER_UNSAFE_RAW) ?? 'General'));
        if (!in_array($group, $this->allowedGroups, true)) {
            $group = 'General';
        }

        return [
            'name'       => trim((string)(filter_input(INPUT_POST, 'name', FILTER_UNSAFE_RAW) ?? '')),
            'email'      => trim((string)(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '')),
            'phone'      => trim((string)(filter_input(INPUT_POST, 'phone', FILTER_UNSAFE_RAW) ?? '')),
            'group_name' => $group,
            'notes'      => trim((string)(filter_input(INPUT_POST, 'notes', FILTER_UNSAFE_RAW) ?? '')),
        ];
    }

    /**
     * Validates contact input and returns an associative array of field errors.
     *
     * @param array<string, string> $data
     * @return array<string, string>
     */
    private function validateContact(array $data, ?int $excludeId = null): array
    {
        $errors = [];

        if ($data['name'] === '') {
            $errors['name'] = 'Name is required.';
        } elseif (mb_strlen($data['name']) > 100) {
            $errors['name'] = 'Name must not exceed 100 characters.';
        }

        if ($data['email'] === '') {
            $errors['email'] = 'Email address is required.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif (mb_strlen($data['email']) > 150) {
            $errors['email'] = 'Email must not exceed 150 characters.';
        } elseif ($this->contactModel->emailExists($data['email'], $excludeId)) {
            $errors['email'] = ($excludeId !== null)
                ? 'Another contact is already using this email address.'
                : 'This email address already exists in your contacts.';
        }

        if (mb_strlen($data['phone']) > 20) {
            $errors['phone'] = 'Phone number must not exceed 20 characters.';
        }

        return $errors;
    }

    /**
     * Renders a view template inside the shared layout.php wrapper.
     *
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = [], string $pageTitle = 'Contact Manager'): void
    {
        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(500);
            die('View not found: ' . htmlspecialchars($view, ENT_QUOTES, 'UTF-8'));
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require dirname(__DIR__) . '/views/layout.php';
    }

    /**
     * Sets a one-time session flash message.
     */
    protected function setFlash(string $message, string $type = 'success'): void
    {
        $_SESSION['message']      = $message;
        $_SESSION['message_type'] = $type;
    }

    /**
     * Redirects to an application route and terminates execution.
     */
    protected function redirect(string $route): void
    {
        header('Location: index.php?route=' . urlencode($route));
        exit;
    }
}
