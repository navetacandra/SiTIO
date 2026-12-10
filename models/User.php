<?php declare(strict_types=1);

/**
 * -- Schema
 * CREATE TABLE IF NOT EXISTS users (
 *     user_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
 *     full_name VARCHAR(255) NOT NULL,
 *     email VARCHAR(255) NOT NULL,
 *     phone VARCHAR(32) NOT NULL,
 *     password VARCHAR(255) NOT NULL,
 *     role VARCHAR(16) NOT NULL
 *         CHECK (role IN ('admin', 'struktural', 'dosen', 'mahasiswa')),
 *     address TEXT NOT NULL,
 *     birth_date DATE NOT NULL,
 *     birth_location VARCHAR(128) NOT NULL,
 *     position VARCHAR(128),
 *     department_id UUID
 *         REFERENCES departments(department_id) ON DELETE CASCADE,
 *     study_program_id UUID
 *         REFERENCES study_programs(study_program_id) ON DELETE CASCADE,
 *     admission_date DATE,
 *     is_active BOOLEAN NOT NULL DEFAULT FALSE,
 *     deleted_at TIMESTAMPTZ,
 *     CONSTRAINT users_role_fields_check CHECK (
 *         (role = 'admin'
 *             AND position IS NULL
 *             AND department_id IS NULL
 *             AND study_program_id IS NULL
 *             AND admission_date IS NULL)
 *         OR (role = 'struktural'
 *             AND position IS NOT NULL
 *             AND department_id IS NULL
 *             AND study_program_id IS NULL
 *             AND admission_date IS NULL)
 *         OR (role = 'dosen'
 *             AND position IS NULL
 *             AND department_id IS NOT NULL
 *             AND study_program_id IS NULL
 *             AND admission_date IS NULL)
 *         OR (role = 'mahasiswa'
 *             AND position IS NULL
 *             AND department_id IS NOT NULL
 *             AND study_program_id IS NOT NULL
 *             AND admission_date IS NOT NULL)
 *     )
 * );
 *
 * CREATE UNIQUE INDEX IF NOT EXISTS users_email_unique
 *     ON users (email)
 *     WHERE deleted_at IS NULL;
 *
 * CREATE UNIQUE INDEX IF NOT EXISTS users_phone_unique
 *     ON users (phone)
 *     WHERE deleted_at IS NULL
 */
final class User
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
                "SELECT user_id, full_name, email, phone, role, address,
                    birth_date, birth_location, position, department_id,
                    study_program_id, admission_date, is_active
                FROM users
                WHERE deleted_at IS NULL
                ORDER BY full_name",
            )
            ->fetchAll();
    }

    public function find(string $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT user_id, full_name, email, phone, role, address,
                birth_date, birth_location, position, department_id,
                study_program_id, admission_date, is_active
            FROM users
            WHERE user_id = ? AND deleted_at IS NULL",
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update(
        string $id,
        string $fullName,
        string $email,
        string $phone,
        string $address,
        string $birthDate,
        string $birthLocation,
        ?string $position,
        ?string $departmentId,
        ?string $studyProgramId,
        ?string $admissionDate,
        bool $isActive,
        ?string $password = null,
    ): int {
        $fullName = trim($fullName);
        $email = $this->normalizeEmail($email);
        $phone = $this->normalizePhone($phone);
        $address = trim($address);
        $birthDate = trim($birthDate);
        $birthLocation = trim($birthLocation);

        if (
            $fullName === "" ||
            $address === "" ||
            $birthDate === "" ||
            $birthLocation === ""
        ) {
            throw new InvalidArgumentException(
                "Full name, address, birth date, and birth location are required.",
            );
        }

        if ($password === "") {
            $password = null;
        } elseif ($password !== null && strlen($password) < 8) {
            throw new InvalidArgumentException(
                "Password must be at least 8 characters.",
            );
        }

        $stmt = $this->db->prepare(
            "UPDATE users
            SET full_name = ?, email = ?, phone = ?, address = ?, birth_date = ?,
                birth_location = ?, position = ?, department_id = ?,
                study_program_id = ?, admission_date = ?, is_active = ?,
                password = COALESCE(?, password)
            WHERE user_id = ? AND deleted_at IS NULL",
        );

        $stmt->execute([
            $fullName,
            $email,
            $phone,
            $address,
            $birthDate,
            $birthLocation,
            $position,
            $departmentId,
            $studyProgramId,
            $admissionDate,
            $isActive ? "true" : "false",
            $password === null
                ? null
                : password_hash($password, PASSWORD_BCRYPT),
            $id,
        ]);

        return $stmt->rowCount();
    }

    public function createStruktural(
        string $fullName,
        string $email,
        string $phone,
        string $password,
        string $position,
        string $address,
        string $birthDate,
        string $birthLocation,
    ): string {
        return $this->createBase(
            "struktural",
            $fullName,
            $email,
            $phone,
            $password,
            $address,
            $birthDate,
            $birthLocation,
            $position,
            null,
            null,
            null,
        );
    }

    public function createDosen(
        string $fullName,
        string $email,
        string $phone,
        string $password,
        string $departmentId,
        string $address,
        string $birthDate,
        string $birthLocation,
    ): string {
        return $this->createBase(
            "dosen",
            $fullName,
            $email,
            $phone,
            $password,
            $address,
            $birthDate,
            $birthLocation,
            null,
            $departmentId,
            null,
            null,
        );
    }

    public function createMahasiswa(
        string $fullName,
        string $email,
        string $phone,
        string $password,
        string $departmentId,
        string $studyProgramId,
        string $admissionDate,
        string $address,
        string $birthDate,
        string $birthLocation,
    ): string {
        return $this->createBase(
            "mahasiswa",
            $fullName,
            $email,
            $phone,
            $password,
            $address,
            $birthDate,
            $birthLocation,
            null,
            $departmentId,
            $studyProgramId,
            $admissionDate,
        );
    }

    /**
     * Cari akun SiTIO aktif untuk di-invite sebagai participant PDLN.
     */
    public function search(
        string $query = "",
        int $limit = 50,
        ?string $excludeUserId = null,
    ): array {
        $query = trim($query);
        $limit = max(1, min($limit, 100));

        $where = [
            "u.deleted_at IS NULL",
            "u.is_active = TRUE",
            "u.role <> 'admin'",
        ];
        $params = [];

        if ($excludeUserId !== null && $excludeUserId !== "") {
            $where[] = "u.user_id <> ?";
            $params[] = $excludeUserId;
        }

        if ($query !== "") {
            $term = "%" . $query . "%";
            $where[] =
                "(u.full_name ILIKE ? OR u.email ILIKE ? OR u.role ILIKE ?)";
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }

        $sql =
            "SELECT u.user_id, u.full_name, u.email, u.role, u.position,
                ul.nim, ul.nip,
                d.department_name,
                sp.study_program_name
            FROM users u
            LEFT JOIN user_legal ul
                ON ul.user_id = u.user_id AND ul.deleted_at IS NULL
            LEFT JOIN departments d
                ON d.department_id = u.department_id AND d.deleted_at IS NULL
            LEFT JOIN study_programs sp
                ON sp.study_program_id = u.study_program_id AND sp.deleted_at IS NULL
            WHERE " .
            implode(" AND ", $where) .
            "
            ORDER BY u.full_name ASC
            LIMIT {$limit}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function isLegalComplete(string $userId): bool
    {
        $stmt = $this->db->prepare(
            "SELECT 1
            FROM users u
            JOIN user_legal ul ON ul.user_id = u.user_id
            WHERE u.user_id = ? AND u.deleted_at IS NULL
                AND ul.deleted_at IS NULL
                AND ul.nik IS NOT NULL AND ul.nik <> ''
                AND ul.nim IS NOT NULL AND ul.nim <> ''
                AND ul.nip IS NOT NULL AND ul.nip <> ''
                AND ul.paspor_num IS NOT NULL AND ul.paspor_num <> ''
                AND ul.ktp IS NOT NULL AND ul.ktp <> ''
                AND ul.paspor IS NOT NULL AND ul.paspor <> ''
            LIMIT 1",
        );
        $stmt->execute([$userId]);
        return $stmt->fetchColumn() !== false;
    }

    public function login(string $emailOrPhone, string $password): array|false
    {
        $identifier = trim($emailOrPhone);
        $stmt = $this->db->prepare(
            "SELECT user_id, password FROM users
            WHERE (LOWER(email) = ? OR phone = ?)
                AND deleted_at IS NULL AND is_active = TRUE
            LIMIT 1",
        );
        $stmt->execute([strtolower($identifier), $identifier]);
        $user = $stmt->fetch();

        if ($user === false || !password_verify($password, $user["password"])) {
            return false;
        }

        if (function_exists("start_session")) {
            start_session();
        } elseif (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["user_id"];

        return $this->find($user["user_id"]);
    }

    /**
     * Cocokkan password yang diketik dengan hash tersimpan.
     */
    public function passwordMatches(string $id, string $password): bool
    {
        $stmt = $this->db->prepare(
            "SELECT password FROM users
            WHERE user_id = ? AND deleted_at IS NULL",
        );
        $stmt->execute([$id]);
        $hash = $stmt->fetchColumn();

        return $hash !== false && password_verify($password, (string) $hash);
    }

    public function logout(): void
    {
        if (function_exists("start_session")) {
            start_session();
        } elseif (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset($_SESSION["user_id"]);
        session_regenerate_id(true);
    }

    public function setActive(string $id, bool $isActive): int
    {
        $stmt = $this->db->prepare(
            "UPDATE users SET is_active = ?
            WHERE user_id = ? AND deleted_at IS NULL",
        );
        $stmt->execute([$isActive ? "true" : "false", $id]);
        return $stmt->rowCount();
    }

    public function delete(string $id): int
    {
        $this->db->beginTransaction();

        try {
            $this->db
                ->prepare(
                    "UPDATE user_legal SET deleted_at = NOW()
                    WHERE user_id = ? AND deleted_at IS NULL",
                )
                ->execute([$id]);

            $stmt = $this->db->prepare(
                "UPDATE users SET deleted_at = NOW()
                WHERE user_id = ? AND deleted_at IS NULL",
            );
            $stmt->execute([$id]);
            $affected = $stmt->rowCount();

            $this->db->commit();
            return $affected;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    private function createBase(
        string $role,
        string $fullName,
        string $email,
        string $phone,
        string $password,
        string $address,
        string $birthDate,
        string $birthLocation,
        ?string $position,
        ?string $departmentId,
        ?string $studyProgramId,
        ?string $admissionDate,
    ): string {
        $fullName = trim($fullName);
        $email = $this->normalizeEmail($email);
        $phone = $this->normalizePhone($phone);
        $address = trim($address);
        $birthDate = trim($birthDate);
        $birthLocation = trim($birthLocation);

        if (
            $fullName === "" ||
            $address === "" ||
            $birthDate === "" ||
            $birthLocation === ""
        ) {
            throw new InvalidArgumentException(
                "Full name, address, birth date, and birth location are required.",
            );
        }

        if ($password === "") {
            throw new InvalidArgumentException("Password is required.");
        }

        if (strlen($password) < 8) {
            throw new InvalidArgumentException(
                "Password must be at least 8 characters.",
            );
        }

        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                "INSERT INTO users
                    (full_name, email, phone, password, role, address,
                        birth_date, birth_location, position, department_id,
                        study_program_id, admission_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                RETURNING user_id",
            );
            $stmt->execute([
                $fullName,
                $email,
                $phone,
                password_hash($password, PASSWORD_BCRYPT),
                $role,
                $address,
                $birthDate,
                $birthLocation,
                $position,
                $departmentId,
                $studyProgramId,
                $admissionDate,
            ]);

            $userId = (string) $stmt->fetchColumn();
            $this->db
                ->prepare("INSERT INTO user_legal (user_id) VALUES (?)")
                ->execute([$userId]);

            $this->db->commit();
            return $userId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    private function normalizeEmail(string $email): string
    {
        $email = strtolower(trim($email));

        if ($email === "") {
            throw new InvalidArgumentException("Email is required.");
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException("Email format is invalid.");
        }

        return $email;
    }

    private function normalizePhone(string $phone): string
    {
        $phone = trim($phone);

        if ($phone === "") {
            throw new InvalidArgumentException("Phone is required.");
        }

        return $phone;
    }
}
