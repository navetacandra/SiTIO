<?php declare(strict_types=1);

/**
 * -- Schema
 * CREATE TABLE IF NOT EXISTS reports (
 *     report_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
 *     follow_up TEXT NOT NULL,
 *     recommendation TEXT NOT NULL,
 *     cost_usage NUMERIC(15, 2) NOT NULL,
 *     file_path TEXT NOT NULL,
 *     pdln_id UUID NOT NULL UNIQUE
 *         REFERENCES pdln(pdln_id) ON DELETE CASCADE
 * )
 */
final class Report
{
    private PDO $db;

    public function __construct()
    {
        global $conn;
        $this->db = $conn;
    }

    public function findByPdln(string $pdlnId): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT report_id, follow_up, recommendation, cost_usage,
                file_path, pdln_id
            FROM reports
            WHERE pdln_id = ?",
        );
        $stmt->execute([$pdlnId]);
        return $stmt->fetch();
    }

    /**
     * Simpan report; trigger trg_reports_mark_pdln_done otomatis memvalidasi
     * dan mengubah status PDLN dari 'approved' menjadi 'done'.
     */
    public function create(
        string $pdlnId,
        string $followUp,
        string $recommendation,
        string $costUsage,
        string $filePath,
    ): string {
        $stmt = $this->db->prepare(
            "INSERT INTO reports
                (follow_up, recommendation, cost_usage, file_path, pdln_id)
            VALUES (?, ?, ?, ?, ?)
            RETURNING report_id",
        );
        $stmt->execute([
            $followUp,
            $recommendation,
            $costUsage,
            $filePath,
            $pdlnId,
        ]);
        return (string) $stmt->fetchColumn();
    }
}
