<?php
/**
 * functions.php
 * Shared helper functions: HTML escaping, flash messages, CSRF protection, and form input validation.
 */

// Allowed contact groups (used for the dropdown and server-side validation)
const CONTACT_GROUPS = ['Family', 'Friends', 'Work', 'Other', 'General'];

/** Escape output before rendering in HTML to prevent XSS. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Store a one-time flash message in the session. */
function set_flash(string $message, string $type = 'success'): void
{
    $_SESSION['message']      = $message;
    $_SESSION['message_type'] = $type; // success | error | warning
}

/** Render the flash message (if present) and remove it from the session. */
function show_flash(): void
{
    if (empty($_SESSION['message'])) {
        return;
    }
    $type = in_array($_SESSION['message_type'] ?? '', ['success', 'error', 'warning'], true)
        ? $_SESSION['message_type']
        : 'success';

    echo '<div class="flash flash-' . $type . '" role="alert">'
        . e($_SESSION['message'])
        . '</div>';

    unset($_SESSION['message'], $_SESSION['message_type']);
}

/** Redirect to a URL and terminate script execution. */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Generate or retrieve the session CSRF token. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Render a hidden input containing the CSRF token for POST forms. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Verify that the submitted CSRF token matches the session token. */
function csrf_valid(): bool
{
    $sent = filter_input(INPUT_POST, 'csrf_token', FILTER_UNSAFE_RAW) ?? '';
    return hash_equals($_SESSION['csrf_token'] ?? '', $sent);
}

/**
 * Read form inputs from $_POST using filter_input() and trim whitespace.
 * Returns an array with all expected keys to support sticky forms.
 */
function read_contact_input(): array
{
    $field = static function (string $key): string {
        $value = filter_input(INPUT_POST, $key, FILTER_UNSAFE_RAW);
        return trim((string) $value);
    };

    return [
        'name'       => $field('name'),
        'email'      => $field('email'),
        'phone'      => $field('phone'),
        'group_name' => $field('group_name'),
        'notes'      => $field('notes'),
    ];
}

/**
 * Validate contact form data on the server.
 * @param int|null $ignoreId  id of the contact being edited (excluded from duplicate email checks)
 * @return array<string,string> map of field names to error messages (empty if valid)
 */
function validate_contact(PDO $pdo, array $data, ?int $ignoreId = null): array
{
    $errors = [];

    // Name: required, maximum 100 characters
    if ($data['name'] === '') {
        $errors['name'] = 'Name is required.';
    } elseif (mb_strlen($data['name']) > 100) {
        $errors['name'] = 'Name must be at most 100 characters.';
    }

    // Email: required, valid format, must be unique
    if ($data['email'] === '') {
        $errors['email'] = 'Email is required.';
    } elseif (mb_strlen($data['email']) > 150) {
        $errors['email'] = 'Email must be at most 150 characters.';
    } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address.';
    } else {
        $sql    = 'SELECT COUNT(*) FROM contacts WHERE email = :email AND id <> :id';
        $stmt   = $pdo->prepare($sql);
        $stmt->execute(['email' => $data['email'], 'id' => $ignoreId ?? 0]);
        if ((int) $stmt->fetchColumn() > 0) {
            $errors['email'] = 'This email is already used by another contact.';
        }
    }

    // Phone: optional, digits/spaces/+ - ( ) . only, maximum 20 characters
    if ($data['phone'] !== '') {
        if (mb_strlen($data['phone']) > 20) {
            $errors['phone'] = 'Phone must be at most 20 characters.';
        } elseif (!preg_match('/^[0-9+\-\s().]+$/', $data['phone'])) {
            $errors['phone'] = 'Phone may only contain digits, spaces and + - ( ) .';
        }
    }

    // Group: must be one of the allowed group values
    if (!in_array($data['group_name'], CONTACT_GROUPS, true)) {
        $errors['group_name'] = 'Please choose a valid group.';
    }

    return $errors;
}

/** Fetch a single contact by id (returns null if not found). */
function find_contact(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM contacts WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

/** Parse a positive integer id from the query string, or return null. */
function get_id_from_query(): ?int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false || $id === null ? null : $id;
}
