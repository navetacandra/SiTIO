-- SiTIO seed data
-- Run after schema.sql.
-- Admin login: admin@io.pnj.ac.id / abcd1234

BEGIN;

INSERT INTO users
    (full_name, email, phone, password, role, address, birth_date,
        birth_location, is_active)
SELECT
    'Administrator SiTIO',
    'admin@io.pnj.ac.id',
    '0800000000',
    '$2y$12$InIy7vx8YblDp61gpGXH..XL2dZ4Lbl0nlpUHj9f6qEsgYKls1Cc2',
    'admin',
    'Politeknik Negeri Jakarta',
    '1980-01-01',
    'Jakarta',
    TRUE
WHERE NOT EXISTS (
    SELECT 1 FROM users
    WHERE email = 'admin@io.pnj.ac.id' AND deleted_at IS NULL
);

-- Admin legal data (needed so the submitting user can be a PDLN participant).
INSERT INTO user_legal
    (user_id, nik, nim, nip, paspor_num, ktp, paspor)
SELECT
    user_id, '0000000000000000', '00000000', '00000000', 'ADMIN000',
    'ktp-admin.pdf', 'paspor-admin.pdf'
FROM users
WHERE email = 'admin@io.pnj.ac.id'
ON CONFLICT (user_id) DO NOTHING;

INSERT INTO departments (department_name)
SELECT 'TIK'
WHERE NOT EXISTS (
    SELECT 1 FROM departments
    WHERE department_name = 'TIK' AND deleted_at IS NULL
);

INSERT INTO study_programs (department_id, study_program_name)
SELECT d.department_id, v.study_program_name
FROM departments d
CROSS JOIN (VALUES ('TI'), ('TMD'), ('TMJ')) AS v(study_program_name)
WHERE d.department_name = 'TIK' AND d.deleted_at IS NULL
    AND NOT EXISTS (
        SELECT 1 FROM study_programs sp
        WHERE sp.department_id = d.department_id
            AND sp.study_program_name = v.study_program_name
            AND sp.deleted_at IS NULL
    );

COMMIT;
