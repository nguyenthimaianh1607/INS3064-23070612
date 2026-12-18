<?php
/**
 * File: app/views/contacts/index.php
 * Description: Contact list view with search bar, sortable columns, and Edit/Delete actions.
 */

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

$sortLink = static function (string $column, string $label) use ($sort, $dir, $search): string {
    $nextDir = ($sort === $column && $dir === 'ASC') ? 'desc' : 'asc';
    $arrow = '';
    if ($sort === $column) {
        $arrow = ($dir === 'ASC') ? ' &#9650;' : ' &#9660;';
    }
    $params = [
        'route' => '/',
        'sort'  => $column,
        'dir'   => $nextDir,
    ];
    if ($search !== '') {
        $params['search'] = $search;
    }
    $url = 'index.php?' . http_build_query($params);
    return '<a href="' . e($url) . '" class="sort-link">' . e($label) . $arrow . '</a>';
};
?>

<section class="page-toolbar">
    <div class="toolbar-title">
        <h1>Contacts</h1>
        <span class="badge-count">Total: <?= (int)$totalContacts ?> <?= $totalContacts === 1 ? 'contact' : 'contacts' ?></span>
    </div>

    <div class="toolbar-actions">
        <form action="index.php" method="GET" class="search-form">
            <input type="hidden" name="route" value="/">
            <input
                type="text"
                name="search"
                value="<?= e($search) ?>"
                placeholder="Search by name or email..."
                aria-label="Search contacts by name or email"
                class="form-control search-input"
            >
            <button type="submit" class="btn btn-secondary">Search</button>
            <?php if ($search !== ''): ?>
                <a href="index.php?route=/" class="btn btn-outline">Clear</a>
            <?php endif; ?>
        </form>

        <a href="index.php?route=/create" class="btn btn-primary">+ Add New Contact</a>
    </div>
</section>

<?php if ($totalContacts === 0): ?>
    <div class="card empty-state">
        <?php if ($search !== ''): ?>
            <p>No contacts matched your search for <strong>"<?= e($search) ?>"</strong>.</p>
            <a href="index.php?route=/" class="btn btn-secondary">Reset Search</a>
        <?php else: ?>
            <p>No contacts found in the database yet.</p>
            <a href="index.php?route=/create" class="btn btn-primary">+ Add Your First Contact</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="table-responsive card">
        <table class="contacts-table">
            <thead>
                <tr>
                    <th><?= $sortLink('name', 'Name') ?></th>
                    <th><?= $sortLink('email', 'Email') ?></th>
                    <th><?= $sortLink('phone', 'Phone') ?></th>
                    <th><?= $sortLink('group_name', 'Group') ?></th>
                    <th><?= $sortLink('created_at', 'Created At') ?></th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td>
                            <div class="contact-name"><?= e($contact['name']) ?></div>
                            <?php if (!empty($contact['notes'])): ?>
                                <div class="contact-note"><?= e($contact['notes']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="mailto:<?= e($contact['email']) ?>" class="email-link"><?= e($contact['email']) ?></a>
                        </td>
                        <td><?= !empty($contact['phone']) ? e($contact['phone']) : '<span class="muted">&mdash;</span>' ?></td>
                        <td>
                            <span class="group-badge group-<?= strtolower(e($contact['group_name'])) ?>">
                                <?= e($contact['group_name']) ?>
                            </span>
                        </td>
                        <td class="nowrap"><?= e(date('M d, Y H:i', strtotime($contact['created_at']))) ?></td>
                        <td class="actions-cell nowrap">
                            <a href="index.php?route=/edit&amp;id=<?= (int)$contact['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
                            <a href="index.php?route=/delete&amp;id=<?= (int)$contact['id'] ?>" class="btn btn-sm btn-delete">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
