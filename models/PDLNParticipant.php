<?php declare(strict_types=1);

/**
 * -- Schema
 * CREATE TABLE IF NOT EXISTS pdln_participants (
 *     pdln_id UUID NOT NULL
 *         REFERENCES pdln(pdln_id) ON DELETE CASCADE,
 *     user_id UUID NOT NULL
 *         REFERENCES users(user_id) ON DELETE CASCADE,
 *     PRIMARY KEY (pdln_id, user_id)
 * )
 */
final class PDLNParticipant
{
    private PDO $db;

    public function __construct()
    {
        global $conn;
        $this->db = $conn;
    }

    public function all(string $pdlnId): array
    {
        $stmt = $this->db->prepare(
            "SELECT u.user_id, u.full_name, u.role, u.position
            FROM pdln_participants pp
            JOIN users u ON u.user_id = pp.user_id
            WHERE pp.pdln_id = ? AND u.deleted_at IS NULL
            ORDER BY u.full_name",
        );
        $stmt->execute([$pdlnId]);
        return $stmt->fetchAll();
    }
}
