<?php declare(strict_types=1);

/**
 * -- Schema
 * CREATE TABLE IF NOT EXISTS paspor_dinas (
 *     paspor_dinas_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
 *     pdln_id UUID NOT NULL REFERENCES pdln(pdln_id) ON DELETE CASCADE,
 *     user_id UUID NOT NULL REFERENCES users(user_id) ON DELETE CASCADE,
 *     type VARCHAR(16) NOT NULL DEFAULT 'create'
 *         CHECK (type IN ('create', 'exit_permit')),
 *     family_card TEXT,
 *     birth_certificate TEXT,
 *     latest_school_certificate TEXT,
 *     formal_photo TEXT,
 *     sk_pns TEXT,
 *     status VARCHAR(32) NOT NULL DEFAULT 'waiting_submission'
 *         CHECK (status IN (
 *             'waiting_submission', 'on_progress', 'waiting_pickup', 'done',
 *             'cancelled'
 *         )),
 *     created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
 *     updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
 *     UNIQUE (pdln_id, user_id)
 * )
 */
final class PasporDinas
{
    public const TYPES = ["create", "exit_permit"];
    public const STATUSES = [
        "waiting_submission",
        "on_progress",
        "waiting_pickup",
        "done",
        "cancelled",
    ];

    private PDO $db;

    public function __construct()
    {
        global $conn;
        $this->db = $conn;
    }

    public function all(): array
    {
        return $this->db
            ->query(
                "SELECT pd.*, u.full_name, p.activity_name
                FROM paspor_dinas pd
                JOIN users u ON u.user_id = pd.user_id
                JOIN pdln p ON p.pdln_id = pd.pdln_id
                WHERE p.deleted_at IS NULL
                ORDER BY pd.created_at DESC",
            )
            ->fetchAll();
    }

    public function find(string $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT pd.*, u.full_name, p.activity_name
            FROM paspor_dinas pd
            JOIN users u ON u.user_id = pd.user_id
            JOIN pdln p ON p.pdln_id = pd.pdln_id
            WHERE pd.paspor_dinas_id = ? AND p.deleted_at IS NULL",
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function findByPdln(string $pdlnId): array
    {
        $stmt = $this->db->prepare(
            "SELECT pd.*, u.full_name
            FROM paspor_dinas pd
            JOIN users u ON u.user_id = pd.user_id
            WHERE pd.pdln_id = ?
            ORDER BY u.full_name",
        );
        $stmt->execute([$pdlnId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): string
    {
        $type = (string) ($data["type"] ?? "create");

        if (!in_array($type, self::TYPES, true)) {
            throw new InvalidArgumentException("Type is invalid.");
        }

        $files = [
            "family_card",
            "birth_certificate",
            "latest_school_certificate",
            "formal_photo",
            "sk_pns",
        ];

        // exit_permit has no file requirements.
        foreach ($files as $file) {
            $data[$file] =
                $type === "exit_permit" ? null : (string) ($data[$file] ?? "");

            if ($type === "create" && $data[$file] === "") {
                throw new InvalidArgumentException("$file is required.");
            }
        }

        $stmt = $this->db->prepare(
            "INSERT INTO paspor_dinas
                (pdln_id, user_id, type, family_card, birth_certificate,
                    latest_school_certificate, formal_photo, sk_pns)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            RETURNING paspor_dinas_id",
        );
        $stmt->execute([
            $data["pdln_id"],
            $data["user_id"],
            $type,
            $data["family_card"],
            $data["birth_certificate"],
            $data["latest_school_certificate"],
            $data["formal_photo"],
            $data["sk_pns"],
        ]);
        return (string) $stmt->fetchColumn();
    }

    public function setStatus(string $id, string $status): int
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException("Status is invalid.");
        }

        $stmt = $this->db->prepare(
            "UPDATE paspor_dinas
            SET status = ?, updated_at = NOW()
            WHERE paspor_dinas_id = ?",
        );
        $stmt->execute([$status, $id]);
        return $stmt->rowCount();
    }
}
