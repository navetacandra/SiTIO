<?php declare(strict_types=1);

/**
 * -- Schema
 * CREATE TABLE IF NOT EXISTS inbound_requests (
 *     inbound_request_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
 *     email VARCHAR(255) NOT NULL,
 *     name VARCHAR(255) NOT NULL,
 *     birth_date DATE NOT NULL,
 *     birth_location VARCHAR(128) NOT NULL,
 *     gender VARCHAR(32),
 *     nationality VARCHAR(128),
 *     residential_address TEXT NOT NULL,
 *     dest_address TEXT NOT NULL,
 *     paspor_num VARCHAR(32) NOT NULL,
 *     paspor_exp DATE NOT NULL,
 *     letter_type VARCHAR(16) NOT NULL
 *         CHECK (letter_type IN ('warranty', 'exchange')),
 *     program_id UUID NOT NULL
 *         REFERENCES programs(program_id) ON DELETE CASCADE,
 *     status VARCHAR(16) NOT NULL DEFAULT 'pending'
 *         CHECK (status IN ('pending', 'verification', 'approved', 'rejected')),
 *     loa_file TEXT NOT NULL,
 *     paspor_file TEXT NOT NULL,
 *     final_letter TEXT,
 *     deleted_at TIMESTAMPTZ
 * )
 */
final class InboundRequest
{
    public const STATUSES = ["pending", "verification", "approved", "rejected"];
    public const LETTER_TYPES = ["warranty", "exchange"];
    public const GENDERS = ["Laki - laki", "Perempuan"];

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
                "SELECT i.inbound_request_id, i.email, i.name, i.birth_date,
                    i.birth_location, i.gender, i.nationality,
                    i.residential_address, i.dest_address,
                    i.paspor_num, i.paspor_exp, i.letter_type, i.program_id,
                    i.status, i.loa_file, i.paspor_file, i.final_letter,
                    p.program_name
                FROM inbound_requests i
                JOIN programs p ON p.program_id = i.program_id
                WHERE i.deleted_at IS NULL
                ORDER BY i.name",
            )
            ->fetchAll();
    }

    public function allByEmail(string $email): array
    {
        $stmt = $this->db->prepare(
            "SELECT i.inbound_request_id, i.email, i.name, i.birth_date,
                i.birth_location, i.gender, i.nationality,
                i.residential_address, i.dest_address,
                i.paspor_num, i.paspor_exp, i.letter_type, i.program_id,
                i.status, i.loa_file, i.paspor_file, i.final_letter,
                p.program_name
            FROM inbound_requests i
            JOIN programs p ON p.program_id = i.program_id
            WHERE i.deleted_at IS NULL AND LOWER(i.email) = LOWER(?)
            ORDER BY i.name",
        );
        $stmt->execute([$email]);
        return $stmt->fetchAll();
    }

    public function find(string $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT i.inbound_request_id, i.email, i.name, i.birth_date,
                i.birth_location, i.gender, i.nationality,
                i.residential_address, i.dest_address,
                i.paspor_num, i.paspor_exp, i.letter_type, i.program_id,
                i.status, i.loa_file, i.paspor_file, i.final_letter,
                p.program_name
            FROM inbound_requests i
            JOIN programs p ON p.program_id = i.program_id
            WHERE i.inbound_request_id = ? AND i.deleted_at IS NULL",
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(array $data): string
    {
        $stmt = $this->db->prepare(
            "INSERT INTO inbound_requests
                (email, name, birth_date, birth_location, gender, nationality,
                    residential_address, dest_address, paspor_num, paspor_exp,
                    letter_type, program_id, loa_file, paspor_file)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            RETURNING inbound_request_id",
        );
        $stmt->execute([
            $data["email"],
            $data["name"],
            $data["birth_date"],
            $data["birth_location"],
            $data["gender"] ?? null,
            $data["nationality"] ?? null,
            $data["residential_address"],
            $data["dest_address"],
            $data["paspor_num"],
            $data["paspor_exp"],
            $data["letter_type"],
            $data["program_id"],
            $data["loa_file"],
            $data["paspor_file"],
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
            "UPDATE inbound_requests
            SET status = ?, final_letter = COALESCE(?, final_letter)
            WHERE inbound_request_id = ? AND deleted_at IS NULL",
        );
        $stmt->execute([$status, $finalLetter, $id]);
        return $stmt->rowCount();
    }
}
