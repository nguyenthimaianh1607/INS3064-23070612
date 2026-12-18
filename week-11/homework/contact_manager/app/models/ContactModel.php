<?php
/**
 * File: app/models/ContactModel.php
 * Description: Model encapsulating all CRUD and search queries for the contacts table
 *              using PDO prepared statements.
 */

namespace App\Models;

class ContactModel extends Model
{
    private const ALLOWED_SORT_COLUMNS = [
        'name',
        'email',
        'phone',
        'group_name',
        'created_at',
    ];

    /**
     * Fetches all contacts with optional search (name/email) and column sorting.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(string $search = '', string $sort = 'created_at', string $dir = 'DESC'): array
    {
        $sortColumn = in_array($sort, self::ALLOWED_SORT_COLUMNS, true) ? $sort : 'created_at';
        $sortDir    = strtoupper($dir) === 'ASC' ? 'ASC' : 'DESC';

        if ($search !== '') {
            $sql = "SELECT id, name, email, phone, group_name, notes, created_at, updated_at
                    FROM contacts
                    WHERE name LIKE :search_name OR email LIKE :search_email
                    ORDER BY {$sortColumn} {$sortDir}";
            $stmt = $this->db->prepare($sql);
            $likeTerm = '%' . $search . '%';
            $stmt->execute([
                ':search_name'  => $likeTerm,
                ':search_email' => $likeTerm,
            ]);
        } else {
            $sql = "SELECT id, name, email, phone, group_name, notes, created_at, updated_at
                    FROM contacts
                    ORDER BY {$sortColumn} {$sortDir}";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        }

        return $stmt->fetchAll();
    }

    /**
     * Finds a single contact by its primary key ID.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, phone, group_name, notes, created_at, updated_at
             FROM contacts
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();

        return $result !== false ? $result : null;
    }

    /**
     * Checks whether an email address already exists (optionally excluding a contact ID).
     */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare(
                'SELECT id FROM contacts WHERE email = :email AND id != :id LIMIT 1'
            );
            $stmt->execute([
                ':email' => $email,
                ':id'    => $excludeId,
            ]);
        } else {
            $stmt = $this->db->prepare(
                'SELECT id FROM contacts WHERE email = :email LIMIT 1'
            );
            $stmt->execute([':email' => $email]);
        }

        return (bool)$stmt->fetch();
    }

    /**
     * Inserts a new contact record.
     *
     * @param array<string, string|null> $data
     */
    public function create(array $data): bool
    {
        $sql = 'INSERT INTO contacts (name, email, phone, group_name, notes)
                VALUES (:name, :email, :phone, :group_name, :notes)';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name'       => $data['name'],
            ':email'      => $data['email'],
            ':phone'      => ($data['phone'] ?? '') !== '' ? $data['phone'] : null,
            ':group_name' => $data['group_name'],
            ':notes'      => ($data['notes'] ?? '') !== '' ? $data['notes'] : null,
        ]);
    }

    /**
     * Updates an existing contact record by ID.
     *
     * @param array<string, string|null> $data
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE contacts
                SET name = :name,
                    email = :email,
                    phone = :phone,
                    group_name = :group_name,
                    notes = :notes
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name'       => $data['name'],
            ':email'      => $data['email'],
            ':phone'      => ($data['phone'] ?? '') !== '' ? $data['phone'] : null,
            ':group_name' => $data['group_name'],
            ':notes'      => ($data['notes'] ?? '') !== '' ? $data['notes'] : null,
            ':id'         => $id,
        ]);
    }

    /**
     * Deletes a contact record by ID.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
