<?php declare(strict_types=1);

/**
 * -- Schema
 * CREATE TABLE IF NOT EXISTS pdln (
 *     pdln_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
 *     activity_type VARCHAR(128) NOT NULL,
 *     activity_name VARCHAR(255) NOT NULL,
 *     dest_country VARCHAR(128) NOT NULL,
 *     dest_city VARCHAR(128) NOT NULL,
 *     dest_institution VARCHAR(255) NOT NULL,
 *     start_date DATE NOT NULL,
 *     end_date DATE NOT NULL,
 *     follow_up_plan TEXT NOT NULL,
 *     status VARCHAR(16) NOT NULL DEFAULT 'pending'
 *         CHECK (status IN (
 *             'pending', 'verification', 'approved', 'rejected', 'done'
 *         )),
 *     sp_setneg TEXT,
 *     created_by UUID NOT NULL REFERENCES users(user_id) ON DELETE CASCADE,
 *     need_paspor_dinas BOOLEAN NOT NULL DEFAULT TRUE,
 *     deleted_at TIMESTAMPTZ
 * )
 */
final class PDLN
{
    public const STATUSES = [
        "pending",
        "verification",
        "approved",
        "rejected",
        "done",
    ];
    public const EDITABLE_STATUSES = [
        "pending",
        "verification",
        "approved",
        "rejected",
    ];
    public const TRANSITIONS = [
        "pending" => ["verification", "approved", "rejected"],
        "verification" => ["approved", "rejected"],
        "approved" => [],
        "rejected" => ["pending"],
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
                "SELECT p.pdln_id, p.activity_type, p.activity_name,
                    p.dest_country, p.dest_city, p.dest_institution,
                    p.start_date, p.end_date, p.follow_up_plan, p.status,
                    p.sp_setneg, p.created_by, p.need_paspor_dinas,
                    u.full_name AS creator_name, u.role AS creator_role
                FROM pdln p
                JOIN users u ON u.user_id = p.created_by
                WHERE p.deleted_at IS NULL
                ORDER BY p.start_date DESC",
            )
            ->fetchAll();
    }

    public function allByUser(string $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT DISTINCT p.pdln_id, p.activity_type, p.activity_name,
                p.dest_country, p.dest_city, p.dest_institution,
                p.start_date, p.end_date, p.follow_up_plan, p.status,
                p.sp_setneg, p.created_by, p.need_paspor_dinas,
                u.full_name AS creator_name, u.role AS creator_role
            FROM pdln p
            JOIN users u ON u.user_id = p.created_by
            LEFT JOIN pdln_participants pp
                ON pp.pdln_id = p.pdln_id AND pp.status = 'accepted'
            WHERE p.deleted_at IS NULL AND (p.created_by = ? OR pp.user_id = ?)
            ORDER BY p.start_date DESC",
        );
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll();
    }

    public function hasAccess(string $pdlnId, string $userId): bool
    {
        $stmt = $this->db->prepare(
            "SELECT 1
            FROM pdln p
            LEFT JOIN pdln_participants pp
                ON pp.pdln_id = p.pdln_id AND pp.status = 'accepted'
            WHERE p.pdln_id = ?
                AND p.deleted_at IS NULL
                AND (p.created_by = ? OR pp.user_id = ?)
            LIMIT 1",
        );
        $stmt->execute([$pdlnId, $userId, $userId]);
        return $stmt->fetchColumn() !== false;
    }

    public function find(string $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT p.pdln_id, p.activity_type, p.activity_name,
                p.dest_country, p.dest_city, p.dest_institution,
                p.start_date, p.end_date, p.follow_up_plan, p.status,
                p.sp_setneg, p.created_by, p.need_paspor_dinas,
                u.full_name AS creator_name, u.role AS creator_role
            FROM pdln p
            JOIN users u ON u.user_id = p.created_by
            WHERE p.pdln_id = ? AND p.deleted_at IS NULL",
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * PDLN yang dibuat atau diikuti user (untuk tampilan non-admin).
     */
    public function allForUser(string $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.pdln_id, p.activity_type, p.activity_name,
                p.dest_country, p.dest_city, p.dest_institution,
                p.start_date, p.end_date, p.follow_up_plan, p.status,
                p.sp_setneg, p.created_by, p.need_paspor_dinas,
                u.full_name AS creator_name, u.role AS creator_role
            FROM pdln p
            JOIN users u ON u.user_id = p.created_by
            WHERE p.deleted_at IS NULL
                AND (
                    p.created_by = ?
                    OR EXISTS (
                        SELECT 1 FROM pdln_participants pp
                        WHERE pp.pdln_id = p.pdln_id AND pp.user_id = ?
                    )
                )
            ORDER BY p.start_date DESC",
        );
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll();
    }

    /**
     * True bila user membuat atau menjadi participant PDLN ini.
     */
    public function isInvolved(string $id, string $userId): bool
    {
        $stmt = $this->db->prepare(
            "SELECT 1 FROM pdln p
            WHERE p.pdln_id = ? AND p.deleted_at IS NULL
                AND (
                    p.created_by = ?
                    OR EXISTS (
                        SELECT 1 FROM pdln_participants pp
                        WHERE pp.pdln_id = p.pdln_id AND pp.user_id = ?
                    )
                )",
        );
        $stmt->execute([$id, $userId, $userId]);
        return $stmt->fetchColumn() !== false;
    }

    public function create(
        array $data,
        array $participantIds,
        array $documents,
    ): string {
        $creatorId = (string) $data["created_by"];
        $participantIds = $this->validateParticipants(
            $participantIds,
            $creatorId,
        );

        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO pdln
                    (activity_type, activity_name, dest_country, dest_city,
                        dest_institution, start_date, end_date,
                        follow_up_plan, created_by, need_paspor_dinas)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                RETURNING pdln_id",
            );
            $stmt->execute([
                $data["activity_type"],
                $data["activity_name"],
                $data["dest_country"],
                $data["dest_city"],
                $data["dest_institution"],
                $data["start_date"],
                $data["end_date"],
                $data["follow_up_plan"],
                $data["created_by"],
                $data["need_paspor_dinas"] ? "true" : "false",
            ]);
            $id = (string) $stmt->fetchColumn();

            $participantStmt = $this->db->prepare(
                "INSERT INTO pdln_participants
                    (pdln_id, user_id, status, invite_token, responded_at)
                VALUES (?, ?, ?, ?, ?)",
            );
            $creatorId = (string) $data["created_by"];
            foreach ($participantIds as $userId) {
                $isCreator = $userId === $creatorId;
                $participantStmt->execute([
                    $id,
                    $userId,
                    $isCreator ? "accepted" : "pending",
                    $isCreator ? null : bin2hex(random_bytes(32)),
                    $isCreator ? date("c") : null,
                ]);
            }

            $documentStmt = $this->db->prepare(
                "INSERT INTO pdln_documents
                    (document_type_id, pdln_id, file_path)
                VALUES (?, ?, ?)",
            );
            foreach ($documents as $document) {
                $documentStmt->execute([
                    $document["document_type_id"],
                    $id,
                    $document["file_path"],
                ]);
            }

            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function update(string $id, array $data): int
    {
        $stmt = $this->db->prepare(
            "UPDATE pdln
            SET activity_type = ?, activity_name = ?, dest_country = ?,
                dest_city = ?, dest_institution = ?, start_date = ?,
                end_date = ?, follow_up_plan = ?, need_paspor_dinas = ?
            WHERE pdln_id = ? AND deleted_at IS NULL",
        );
        $stmt->execute([
            $data["activity_type"],
            $data["activity_name"],
            $data["dest_country"],
            $data["dest_city"],
            $data["dest_institution"],
            $data["start_date"],
            $data["end_date"],
            $data["follow_up_plan"],
            $data["need_paspor_dinas"] ? "true" : "false",
            $id,
        ]);
        return $stmt->rowCount();
    }

    public function setStatus(
        string $id,
        string $status,
        ?string $spSetneg,
    ): int {
        if (!in_array($status, self::EDITABLE_STATUSES, true)) {
            throw new InvalidArgumentException("Status is invalid.");
        }

        $spSetneg = $spSetneg === null ? null : trim($spSetneg);
        if (
            $status === "approved" &&
            ($spSetneg === null || $spSetneg === "")
        ) {
            throw new InvalidArgumentException(
                "SP Setneg is required when approving.",
            );
        }

        $currentStmt = $this->db->prepare(
            "SELECT status FROM pdln
            WHERE pdln_id = ? AND deleted_at IS NULL",
        );
        $currentStmt->execute([$id]);
        $current = $currentStmt->fetchColumn();

        if ($current === false) {
            throw new InvalidArgumentException("PDLN not found.");
        }

        if (
            !in_array($status, self::TRANSITIONS[(string) $current] ?? [], true)
        ) {
            throw new InvalidArgumentException(
                "Status cannot change from {$current} to {$status}.",
            );
        }

        $stmt = $this->db->prepare(
            "UPDATE pdln
            SET status = ?, sp_setneg = ?
            WHERE pdln_id = ? AND status = ? AND deleted_at IS NULL",
        );
        $stmt->execute([$status, $spSetneg, $id, $current]);
        return $stmt->rowCount();
    }

    public function delete(string $id): int
    {
        $stmt = $this->db->prepare(
            "UPDATE pdln SET deleted_at = NOW()
            WHERE pdln_id = ? AND deleted_at IS NULL",
        );
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }

    /**
     * Pastikan semua participant adalah akun SiTIO aktif dan bukan admin
     * (creator tetap diperbolehkan bila admin membuat PDLN sendiri).
     */
    private function validateParticipants(
        array $participantIds,
        string $creatorId = "",
    ): array {
        $participantIds = array_values(
            array_unique(array_filter(array_map("strval", $participantIds))),
        );

        if ($participantIds === []) {
            throw new InvalidArgumentException(
                "At least one participant is required.",
            );
        }

        $stmt = $this->db->prepare(
            "SELECT u.user_id, u.role
            FROM users u
            WHERE u.user_id = ? AND u.deleted_at IS NULL AND u.is_active = TRUE",
        );

        foreach ($participantIds as $userId) {
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            if ($user === false) {
                throw new InvalidArgumentException(
                    "Participant {$userId} is not an active SiTIO account.",
                );
            }
            if ($user["role"] === "admin" && $userId !== $creatorId) {
                throw new InvalidArgumentException(
                    "Admin accounts cannot be invited as PDLN participants.",
                );
            }
        }

        return $participantIds;
    }
}
