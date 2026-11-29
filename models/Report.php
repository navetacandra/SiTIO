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
     * Simpan report lalu tandai PDLN selesai (done). Satu transaksi.
     */
    public function create(
        string $pdlnId,
        string $followUp,
        string $recommendation,
        string $costUsage,
        string $filePath,
    ): string {
        $this->db->beginTransaction();

        try {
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
            $reportId = (string) $stmt->fetchColumn();

            $update = $this->db->prepare(
                "UPDATE pdln SET status = 'done'
                WHERE pdln_id = ? AND status = 'approved'
                    AND deleted_at IS NULL",
            );
            $update->execute([$pdlnId]);

            if ($update->rowCount() !== 1) {
                throw new RuntimeException(
                    "Report can only be added to an approved PDLN.",
                );
            }

            $this->db->commit();
            return $reportId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
