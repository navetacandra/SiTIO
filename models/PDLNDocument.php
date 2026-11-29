<?php declare(strict_types=1);

/**
 * -- Schema
 * CREATE TABLE IF NOT EXISTS pdln_documents (
 *     pdln_document_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
 *     document_type_id UUID NOT NULL
 *         REFERENCES document_types(document_type_id) ON DELETE CASCADE,
 *     pdln_id UUID NOT NULL
 *         REFERENCES pdln(pdln_id) ON DELETE CASCADE,
 *     file_path TEXT NOT NULL,
 *     deleted_at TIMESTAMPTZ
 * )
 */
final class PDLNDocument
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
            "SELECT d.pdln_document_id, d.document_type_id, d.pdln_id,
                d.file_path, t.document_type_name
            FROM pdln_documents d
            JOIN document_types t
                ON t.document_type_id = d.document_type_id
            WHERE d.pdln_id = ? AND d.deleted_at IS NULL
                AND t.deleted_at IS NULL
            ORDER BY t.document_type_name",
        );
        $stmt->execute([$pdlnId]);
        return $stmt->fetchAll();
    }
}
