<?php declare(strict_types=1);

/**
 * -- Schema
 * CREATE TABLE IF NOT EXISTS outbound_requests (
 *     outbound_request_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
 *     user_id UUID NOT NULL REFERENCES users(user_id) ON DELETE CASCADE,
 *     academic_year VARCHAR(16) NOT NULL,
 *     semester VARCHAR(16) NOT NULL,
 *     go_as VARCHAR(128) NOT NULL,
 *     program_id UUID NOT NULL
 *         REFERENCES programs(program_id) ON DELETE CASCADE,
 *     status VARCHAR(16) NOT NULL DEFAULT 'pending'
 *         CHECK (status IN ('pending', 'verification', 'approved', 'rejected')),
 *     letter_type VARCHAR(32) NOT NULL
 *         CHECK (letter_type IN ('enrollment', 'visa_recommendation')),
 *     loa_file TEXT NOT NULL,
 *     final_letter TEXT,
 *     deleted_at TIMESTAMPTZ
 * )
 */
final class OutboundRequest
{
    public const STATUSES = ["pending", "verification", "approved", "rejected"];
    public const LETTER_TYPES = [
        "enrollment",
        "visa_recommendation",
        "passport_recommendation",
        "director_recommendation",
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
                "SELECT o.outbound_request_id, o.user_id, o.academic_year,
                    o.semester, o.go_as, o.program_id, o.status, o.letter_type,
                    o.loa_file, o.final_letter, u.full_name, p.program_name
                FROM outbound_requests o
                JOIN users u ON u.user_id = o.user_id
                JOIN programs p ON p.program_id = o.program_id
                WHERE o.deleted_at IS NULL
                ORDER BY u.full_name",
            )
            ->fetchAll();
    }

    public function allByUser(string $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT o.outbound_request_id, o.user_id, o.academic_year,
                o.semester, o.go_as, o.program_id, o.status, o.letter_type,
                o.loa_file, o.final_letter, u.full_name, p.program_name
            FROM outbound_requests o
            JOIN users u ON u.user_id = o.user_id
            JOIN programs p ON p.program_id = o.program_id
            WHERE o.deleted_at IS NULL AND o.user_id = ?
            ORDER BY p.start_at DESC",
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function find(string $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT o.outbound_request_id, o.user_id, o.academic_year,
                o.semester, o.go_as, o.program_id, o.status, o.letter_type,
                o.loa_file, o.final_letter, u.full_name, u.role AS user_role,
                p.program_name, p.start_at, p.end_at, p.dest_country,
                p.dest_institution
            FROM outbound_requests o
            JOIN users u ON u.user_id = o.user_id
            JOIN programs p ON p.program_id = o.program_id
            WHERE o.outbound_request_id = ? AND o.deleted_at IS NULL",
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Outbound request milik user (untuk tampilan non-admin).
     */
    public function allForUser(string $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT o.outbound_request_id, o.user_id, o.academic_year,
                o.semester, o.go_as, o.program_id, o.status, o.letter_type,
                o.loa_file, o.final_letter, u.full_name, p.program_name
            FROM outbound_requests o
            JOIN users u ON u.user_id = o.user_id
            JOIN programs p ON p.program_id = o.program_id
            WHERE o.deleted_at IS NULL AND o.user_id = ?
            ORDER BY u.full_name",
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): string
    {
        $stmt = $this->db->prepare(
            "INSERT INTO outbound_requests
                (user_id, academic_year, semester, go_as, program_id,
                    letter_type, loa_file)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            RETURNING outbound_request_id",
        );
        $stmt->execute([
            $data["user_id"],
            $data["academic_year"],
            $data["semester"],
            $data["go_as"],
            $data["program_id"],
            $data["letter_type"],
            $data["loa_file"],
        ]);
        return (string) $stmt->fetchColumn();
    }

    public function setStatus(
        string $id,
        string $status,
        ?string $finalLetter,
    ): int {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException("Status is invalid.");
        }

        $stmt = $this->db->prepare(
            "UPDATE outbound_requests
            SET status = ?, final_letter = COALESCE(?, final_letter)
            WHERE outbound_request_id = ? AND deleted_at IS NULL",
        );
        $stmt->execute([$status, $finalLetter, $id]);
        return $stmt->rowCount();
    }
}
