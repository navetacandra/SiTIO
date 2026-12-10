<?php declare(strict_types=1);

/**
 * -- Schema
 * CREATE TABLE IF NOT EXISTS user_legal (
 *     user_id UUID PRIMARY KEY
 *         REFERENCES users(user_id) ON DELETE CASCADE,
 *     nik VARCHAR(16),
 *     nim VARCHAR(32),
 *     nip VARCHAR(32),
 *     paspor_num VARCHAR(32),
 *     ktp TEXT,
 *     paspor TEXT,
 *     deleted_at TIMESTAMPTZ
 * )
 */
final class UserLegal
{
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
                "SELECT ul.user_id, ul.nik, ul.nim, ul.nip, ul.paspor_num,
                    ul.ktp, ul.paspor, u.full_name, u.email
                FROM user_legal ul
                LEFT JOIN users u ON u.user_id = ul.user_id
                WHERE ul.deleted_at IS NULL
                ORDER BY COALESCE(u.full_name, ul.user_id::text)",
            )
            ->fetchAll();
    }

    public function find(string $userId): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT ul.user_id, ul.nik, ul.nim, ul.nip, ul.paspor_num,
                ul.ktp, ul.paspor, u.full_name, u.email
            FROM user_legal ul
            LEFT JOIN users u ON u.user_id = ul.user_id
            WHERE ul.user_id = ? AND ul.deleted_at IS NULL",
        );
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function update(
        string $userId,
        ?string $nik = null,
        ?string $nim = null,
        ?string $nip = null,
        ?string $pasporNum = null,
        ?string $ktp = null,
        ?string $paspor = null,
    ): int {
        $stmt = $this->db->prepare(
            "INSERT INTO user_legal
                (user_id, nik, nim, nip, paspor_num, ktp, paspor)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            ON CONFLICT (user_id) DO UPDATE SET
                nik = EXCLUDED.nik,
                nim = EXCLUDED.nim,
                nip = EXCLUDED.nip,
                paspor_num = EXCLUDED.paspor_num,
                ktp = EXCLUDED.ktp,
                paspor = EXCLUDED.paspor,
                deleted_at = NULL",
        );

        $stmt->execute([$userId, $nik, $nim, $nip, $pasporNum, $ktp, $paspor]);
        return $stmt->rowCount();
    }
}
