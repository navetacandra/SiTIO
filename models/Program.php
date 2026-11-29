<?php declare(strict_types=1);

/**
 * -- Schema
 * CREATE TABLE IF NOT EXISTS programs (
 *     program_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
 *     program_type VARCHAR(16) NOT NULL
 *         CHECK (program_type IN ('inbound', 'outbound')),
 *     program_name VARCHAR(255) NOT NULL,
 *     study_program_id UUID
 *         REFERENCES study_programs(study_program_id) ON DELETE SET NULL,
 *     dest_country VARCHAR(128),
 *     dest_institution VARCHAR(255),
 *     start_at TIMESTAMPTZ NOT NULL,
 *     end_at TIMESTAMPTZ NOT NULL,
 *     deleted_at TIMESTAMPTZ,
 *     CONSTRAINT programs_outbound_dest_check CHECK (
 *         program_type <> 'outbound'
 *         OR (dest_country IS NOT NULL AND dest_institution IS NOT NULL)
 *     )
 * )
 */
final class Program
{
    private PDO $db;

    public function __construct()
    {
        global $conn;
        $this->db = $conn;
    }

    public function all(?string $type = null): array
    {
        $sql = "SELECT p.program_id, p.program_type, p.program_name,
                p.study_program_id, p.dest_country, p.dest_institution,
                p.start_at, p.end_at, sp.study_program_name
            FROM programs p
            LEFT JOIN study_programs sp
                ON sp.study_program_id = p.study_program_id
            WHERE p.deleted_at IS NULL";

        $params = [];
        if ($type !== null) {
            $sql .= " AND p.program_type = ?";
            $params[] = $type;
        }

        $sql .= " ORDER BY p.start_at";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find(string $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT p.program_id, p.program_type, p.program_name,
                p.study_program_id, p.dest_country, p.dest_institution,
                p.start_at, p.end_at, sp.study_program_name
            FROM programs p
            LEFT JOIN study_programs sp
                ON sp.study_program_id = p.study_program_id
            WHERE p.program_id = ? AND p.deleted_at IS NULL",
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create(
        string $type,
        string $name,
        string $startAt,
        string $endAt,
        ?string $studyProgramId = null,
        ?string $destCountry = null,
        ?string $destInstitution = null,
    ): int {
        $stmt = $this->db->prepare(
            "INSERT INTO programs
                (program_type, program_name, study_program_id, dest_country,
                    dest_institution, start_at, end_at)
            VALUES (?, ?, ?, ?, ?, ?, ?)",
        );
        $stmt->execute([
            $type,
            $name,
            $studyProgramId,
            $destCountry,
            $destInstitution,
            $startAt,
            $endAt,
        ]);
        return $stmt->rowCount();
    }

    public function update(
        string $id,
        string $type,
        string $name,
        string $startAt,
        string $endAt,
        ?string $studyProgramId = null,
        ?string $destCountry = null,
        ?string $destInstitution = null,
    ): int {
        $stmt = $this->db->prepare(
            "UPDATE programs
            SET program_type = ?, program_name = ?, study_program_id = ?,
                dest_country = ?, dest_institution = ?, start_at = ?,
                end_at = ?
            WHERE program_id = ? AND deleted_at IS NULL",
        );
        $stmt->execute([
            $type,
            $name,
            $studyProgramId,
            $destCountry,
            $destInstitution,
            $startAt,
            $endAt,
            $id,
        ]);
        return $stmt->rowCount();
    }

    public function delete(string $id): int
    {
        $stmt = $this->db->prepare(
            "UPDATE programs SET deleted_at = NOW()
            WHERE program_id = ? AND deleted_at IS NULL",
        );
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }
}
