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
    public const STATUSES = ["pending", "accepted", "declined"];

    private PDO $db;

    public function __construct()
    {
        global $conn;
        $this->db = $conn;
    }

    public function all(string $pdlnId): array
    {
        $stmt = $this->db->prepare(
            "SELECT u.user_id, u.full_name, u.email, u.role, u.position,
                ul.paspor_num, pp.status, pp.invite_token, pp.invited_at,
                pp.responded_at
            FROM pdln_participants pp
            JOIN users u ON u.user_id = pp.user_id
            LEFT JOIN user_legal ul ON ul.user_id = u.user_id AND ul.deleted_at IS NULL
            WHERE pp.pdln_id = ? AND u.deleted_at IS NULL
            ORDER BY CASE pp.status
                WHEN 'accepted' THEN 0
                WHEN 'pending' THEN 1
                ELSE 2
            END, u.full_name",
        );
        $stmt->execute([$pdlnId]);
        return $stmt->fetchAll();
    }

    public function pendingInvitations(string $pdlnId): array
    {
        $stmt = $this->db->prepare(
            "SELECT pp.pdln_id, pp.user_id, pp.invite_token,
                u.full_name, u.email, u.role
            FROM pdln_participants pp
            JOIN users u ON u.user_id = pp.user_id
            WHERE pp.pdln_id = ?
                AND pp.status = 'pending'
                AND pp.invite_token IS NOT NULL
                AND u.deleted_at IS NULL
            ORDER BY u.full_name",
        );
        $stmt->execute([$pdlnId]);
        return $stmt->fetchAll();
    }

    public function findByToken(string $token): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT pp.pdln_id, pp.user_id, pp.status AS invite_status,
                pp.invite_token, pp.invited_at, pp.responded_at,
                u.full_name AS invitee_name, u.email AS invitee_email,
                u.role AS invitee_role,
                p.activity_name, p.activity_type, p.dest_country,
                p.dest_city, p.dest_institution, p.start_date, p.end_date,
                p.status AS pdln_status, p.created_by,
                c.full_name AS creator_name, c.email AS creator_email,
                c.role AS creator_role
            FROM pdln_participants pp
            JOIN users u ON u.user_id = pp.user_id
            JOIN pdln p ON p.pdln_id = pp.pdln_id
            JOIN users c ON c.user_id = p.created_by
            WHERE pp.invite_token = ?
                AND p.deleted_at IS NULL
                AND u.deleted_at IS NULL
            LIMIT 1",
        );
        $stmt->execute([$token]);
        return $stmt->fetch();
    }

    public function respondByToken(string $token, string $decision): int
    {
        if (!in_array($decision, ["accepted", "declined"], true)) {
            throw new InvalidArgumentException("Invalid invitation response.");
        }

        $stmt = $this->db->prepare(
            "UPDATE pdln_participants
            SET status = ?, responded_at = NOW()
            WHERE invite_token = ? AND status = 'pending'",
        );
        $stmt->execute([$decision, $token]);
        return $stmt->rowCount();
    }
}
