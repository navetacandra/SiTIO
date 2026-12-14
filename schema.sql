-- SiTIO database schema
-- Extracted from models/*.php

-- Clear any aborted transaction left by a previous failed run.
ROLLBACK;

BEGIN;
DROP PROCEDURE IF EXISTS sp_submit_pdln_report(UUID, TEXT, TEXT, NUMERIC, TEXT);
DROP PROCEDURE IF EXISTS sp_update_paspor_dinas_status(UUID, VARCHAR);
DROP PROCEDURE IF EXISTS sp_update_pdln_status(UUID, VARCHAR, TEXT);
DROP PROCEDURE IF EXISTS sp_soft_delete_ticket(UUID);
DROP PROCEDURE IF EXISTS sp_soft_delete_user(UUID);
DROP PROCEDURE IF EXISTS sp_soft_delete_department(UUID);
DROP FUNCTION IF EXISTS fn_trg_document_types_generate_code() CASCADE;
DROP FUNCTION IF EXISTS fn_trg_pdln_participant_responded_at() CASCADE;
DROP FUNCTION IF EXISTS fn_trg_reports_mark_pdln_done() CASCADE;
DROP FUNCTION IF EXISTS fn_trg_validate_program_dates() CASCADE;
DROP FUNCTION IF EXISTS fn_trg_validate_pdln_dates() CASCADE;
DROP FUNCTION IF EXISTS fn_trg_set_updated_at() CASCADE;
DROP FUNCTION IF EXISTS fn_trg_users_init_legal() CASCADE;
DROP FUNCTION IF EXISTS fn_reports_mark_pdln_done() CASCADE;
DROP FUNCTION IF EXISTS fn_users_create_legal() CASCADE;
DROP FUNCTION IF EXISTS fn_set_updated_at() CASCADE;
DROP FUNCTION IF EXISTS fn_eligible_pdln_for_paspor(UUID);
DROP FUNCTION IF EXISTS fn_dashboard_status_summary(VARCHAR);
DROP FUNCTION IF EXISTS fn_pdln_has_access(UUID, UUID);
DROP FUNCTION IF EXISTS fn_user_has_pdln_access(UUID, UUID);
DROP FUNCTION IF EXISTS fn_user_legal_progress(UUID);
DROP FUNCTION IF EXISTS fn_is_user_legal_complete(UUID);
DROP TABLE IF EXISTS paspor_dinas;
DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS pdln_documents;
DROP TABLE IF EXISTS pdln_participants;
DROP TABLE IF EXISTS pdln;
DROP TABLE IF EXISTS inbound_requests;
DROP TABLE IF EXISTS outbound_requests;
DROP TABLE IF EXISTS user_legal;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS ticket_media;
DROP TABLE IF EXISTS tickets;
DROP TABLE IF EXISTS faqs;
DROP TABLE IF EXISTS document_types;
DROP TABLE IF EXISTS programs;
DROP TABLE IF EXISTS study_programs;
DROP TABLE IF EXISTS departments;
COMMIT;

BEGIN;
CREATE TABLE IF NOT EXISTS departments (
    department_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    department_name VARCHAR(128),
    deleted_at TIMESTAMPTZ
);

ALTER TABLE departments
    DROP CONSTRAINT IF EXISTS departments_department_name_key;

CREATE UNIQUE INDEX IF NOT EXISTS departments_name_unique
    ON departments (department_name)
    WHERE deleted_at IS NULL;

CREATE TABLE IF NOT EXISTS study_programs (
    study_program_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    department_id UUID
        REFERENCES departments(department_id) ON DELETE CASCADE,
    study_program_name VARCHAR(128),
    deleted_at TIMESTAMPTZ
);

ALTER TABLE study_programs
    DROP CONSTRAINT IF EXISTS study_programs_study_program_name_key;

ALTER TABLE study_programs
    DROP CONSTRAINT IF EXISTS study_programs_department_id_fkey;

ALTER TABLE study_programs
    ADD CONSTRAINT study_programs_department_id_fkey
    FOREIGN KEY (department_id) REFERENCES departments(department_id)
    ON DELETE CASCADE;

CREATE UNIQUE INDEX IF NOT EXISTS study_programs_name_department_unique
    ON study_programs (study_program_name, department_id)
    WHERE deleted_at IS NULL;

CREATE TABLE IF NOT EXISTS programs (
    program_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    program_type VARCHAR(16) NOT NULL
        CHECK (program_type IN ('inbound', 'outbound')),
    program_name VARCHAR(255) NOT NULL,
    study_program_id UUID
        REFERENCES study_programs(study_program_id) ON DELETE SET NULL,
    dest_country VARCHAR(128),
    dest_institution VARCHAR(255),
    start_at TIMESTAMPTZ NOT NULL,
    end_at TIMESTAMPTZ NOT NULL,
    deleted_at TIMESTAMPTZ,
    CONSTRAINT programs_outbound_dest_check CHECK (
        program_type <> 'outbound'
        OR (dest_country IS NOT NULL AND dest_institution IS NOT NULL)
    )
);

CREATE TABLE IF NOT EXISTS document_types (
    document_type_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    document_type_name VARCHAR(128) NOT NULL,
    document_type_code VARCHAR(128) NOT NULL,
    is_required BOOLEAN NOT NULL DEFAULT FALSE,
    deleted_at TIMESTAMPTZ
);

CREATE UNIQUE INDEX IF NOT EXISTS document_types_code_unique
    ON document_types (document_type_code)
    WHERE deleted_at IS NULL;

CREATE TABLE IF NOT EXISTS faqs (
    faq_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    question VARCHAR(255),
    answer TEXT
);

CREATE TABLE IF NOT EXISTS tickets (
    ticket_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    mail VARCHAR(255) NOT NULL,
    question TEXT NOT NULL,
    answer TEXT,
    deleted_at TIMESTAMPTZ
);

CREATE TABLE IF NOT EXISTS ticket_media (
    ticket_id UUID NOT NULL
        REFERENCES tickets(ticket_id) ON DELETE CASCADE,
    type VARCHAR(16) NOT NULL
        CHECK (type IN ('image', 'pdf')),
    path TEXT NOT NULL,
    deleted_at TIMESTAMPTZ,
    PRIMARY KEY (ticket_id, path)
);

CREATE TABLE IF NOT EXISTS users (
    user_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(32) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(16) NOT NULL
        CHECK (role IN ('admin', 'struktural', 'dosen', 'mahasiswa')),
    address TEXT NOT NULL,
    birth_date DATE NOT NULL,
    birth_location VARCHAR(128) NOT NULL,
    position VARCHAR(128),
    department_id UUID
        REFERENCES departments(department_id) ON DELETE CASCADE,
    study_program_id UUID
        REFERENCES study_programs(study_program_id) ON DELETE CASCADE,
    admission_date DATE,
    is_active BOOLEAN NOT NULL DEFAULT FALSE,
    deleted_at TIMESTAMPTZ,
    CONSTRAINT users_role_fields_check CHECK (
        (role = 'admin'
            AND position IS NULL
            AND department_id IS NULL
            AND study_program_id IS NULL
            AND admission_date IS NULL)
        OR (role = 'struktural'
            AND position IS NOT NULL
            AND department_id IS NULL
            AND study_program_id IS NULL
            AND admission_date IS NULL)
        OR (role = 'dosen'
            AND position IS NULL
            AND department_id IS NOT NULL
            AND study_program_id IS NULL
            AND admission_date IS NULL)
        OR (role = 'mahasiswa'
            AND position IS NULL
            AND department_id IS NOT NULL
            AND study_program_id IS NOT NULL
            AND admission_date IS NOT NULL)
    )
);

CREATE UNIQUE INDEX IF NOT EXISTS users_email_unique
    ON users (email)
    WHERE deleted_at IS NULL;

CREATE UNIQUE INDEX IF NOT EXISTS users_phone_unique
    ON users (phone)
    WHERE deleted_at IS NULL;

CREATE TABLE IF NOT EXISTS user_legal (
    user_id UUID PRIMARY KEY
        REFERENCES users(user_id) ON DELETE CASCADE,
    nik VARCHAR(16),
    nim VARCHAR(32),
    nip VARCHAR(32),
    paspor_num VARCHAR(32),
    ktp TEXT,
    paspor TEXT,
    deleted_at TIMESTAMPTZ
);

CREATE TABLE IF NOT EXISTS pdln (
    pdln_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    activity_type VARCHAR(128) NOT NULL,
    activity_name VARCHAR(255) NOT NULL,
    dest_country VARCHAR(128) NOT NULL,
    dest_city VARCHAR(128) NOT NULL,
    dest_institution VARCHAR(255) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    follow_up_plan TEXT NOT NULL,
    status VARCHAR(16) NOT NULL DEFAULT 'pending'
        CHECK (status IN (
            'pending', 'verification', 'approved', 'rejected', 'done'
        )),
    sp_setneg TEXT,
    created_by UUID NOT NULL
        REFERENCES users(user_id) ON DELETE CASCADE,
    need_paspor_dinas BOOLEAN NOT NULL DEFAULT TRUE,
    deleted_at TIMESTAMPTZ
);

CREATE TABLE IF NOT EXISTS pdln_participants (
    pdln_id UUID NOT NULL
        REFERENCES pdln(pdln_id) ON DELETE CASCADE,
    user_id UUID NOT NULL
        REFERENCES users(user_id) ON DELETE CASCADE,
    status VARCHAR(16) NOT NULL DEFAULT 'accepted'
        CHECK (status IN ('pending', 'accepted', 'declined')),
    invite_token VARCHAR(64),
    invited_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    responded_at TIMESTAMPTZ,
    PRIMARY KEY (pdln_id, user_id)
);

CREATE UNIQUE INDEX IF NOT EXISTS pdln_participants_invite_token_unique
    ON pdln_participants (invite_token)
    WHERE invite_token IS NOT NULL;

CREATE TABLE IF NOT EXISTS pdln_documents (
    pdln_document_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    document_type_id UUID NOT NULL
        REFERENCES document_types(document_type_id) ON DELETE CASCADE,
    pdln_id UUID NOT NULL
        REFERENCES pdln(pdln_id) ON DELETE CASCADE,
    file_path TEXT NOT NULL,
    deleted_at TIMESTAMPTZ
);

CREATE TABLE IF NOT EXISTS reports (
    report_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    follow_up TEXT NOT NULL,
    recommendation TEXT NOT NULL,
    cost_usage NUMERIC(15, 2) NOT NULL,
    file_path TEXT NOT NULL,
    pdln_id UUID NOT NULL UNIQUE
        REFERENCES pdln(pdln_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS inbound_requests (
    inbound_request_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    email VARCHAR(255) NOT NULL,
    name VARCHAR(255) NOT NULL,
    birth_date DATE NOT NULL,
    birth_location VARCHAR(128) NOT NULL,
    gender VARCHAR(32),
    nationality VARCHAR(128),
    residential_address TEXT NOT NULL,
    dest_address TEXT NOT NULL,
    paspor_num VARCHAR(32) NOT NULL,
    paspor_exp DATE NOT NULL,
    letter_type VARCHAR(16) NOT NULL
        CHECK (letter_type IN ('warranty', 'exchange')),
    program_id UUID NOT NULL
        REFERENCES programs(program_id) ON DELETE CASCADE,
    status VARCHAR(16) NOT NULL DEFAULT 'pending'
        CHECK (status IN ('pending', 'verification', 'approved', 'rejected')),
    loa_file TEXT NOT NULL,
    paspor_file TEXT NOT NULL,
    final_letter TEXT,
    deleted_at TIMESTAMPTZ
);

CREATE TABLE IF NOT EXISTS outbound_requests (
    outbound_request_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    user_id UUID NOT NULL
        REFERENCES users(user_id) ON DELETE CASCADE,
    academic_year VARCHAR(16) NOT NULL,
    semester VARCHAR(16) NOT NULL,
    go_as VARCHAR(128) NOT NULL,
    program_id UUID NOT NULL
        REFERENCES programs(program_id) ON DELETE CASCADE,
    status VARCHAR(16) NOT NULL DEFAULT 'pending'
        CHECK (status IN ('pending', 'verification', 'approved', 'rejected')),
    letter_type VARCHAR(32) NOT NULL
        CHECK (letter_type IN (
            'enrollment',
            'visa_recommendation',
            'passport_recommendation',
            'director_recommendation'
        )),
    loa_file TEXT NOT NULL,
    final_letter TEXT,
    deleted_at TIMESTAMPTZ
);

CREATE TABLE IF NOT EXISTS paspor_dinas (
    paspor_dinas_id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    pdln_id UUID NOT NULL
        REFERENCES pdln(pdln_id) ON DELETE CASCADE,
    user_id UUID NOT NULL
        REFERENCES users(user_id) ON DELETE CASCADE,
    type VARCHAR(16) NOT NULL DEFAULT 'create',
    family_card TEXT,
    birth_certificate TEXT,
    latest_school_certificate TEXT,
    formal_photo TEXT,
    sk_pns TEXT,
    status VARCHAR(32) NOT NULL DEFAULT 'waiting_submission',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    UNIQUE (pdln_id, user_id)
);

ALTER TABLE paspor_dinas
    ADD COLUMN IF NOT EXISTS type VARCHAR(16) NOT NULL DEFAULT 'create';

ALTER TABLE paspor_dinas
    DROP CONSTRAINT IF EXISTS paspor_dinas_type_check;

ALTER TABLE paspor_dinas
    ADD CONSTRAINT paspor_dinas_type_check
    CHECK (type IN ('create', 'exit_permit'));

ALTER TABLE paspor_dinas
    DROP CONSTRAINT IF EXISTS paspor_dinas_status_check;

UPDATE paspor_dinas
SET status = CASE status
    WHEN 'pending' THEN 'waiting_submission'
    WHEN 'verification' THEN 'on_progress'
    WHEN 'approved' THEN 'waiting_pickup'
    WHEN 'rejected' THEN 'cancelled'
    ELSE status
END
WHERE status IN ('pending', 'verification', 'approved', 'rejected');

ALTER TABLE paspor_dinas
    ALTER COLUMN status SET DEFAULT 'waiting_submission';

ALTER TABLE paspor_dinas
    ALTER COLUMN status TYPE VARCHAR(32);

ALTER TABLE paspor_dinas
    ADD CONSTRAINT paspor_dinas_status_check
    CHECK (status IN (
        'waiting_submission', 'on_progress', 'waiting_pickup', 'done',
        'cancelled'
    ));

ALTER TABLE paspor_dinas
    ALTER COLUMN family_card DROP NOT NULL,
    ALTER COLUMN birth_certificate DROP NOT NULL,
    ALTER COLUMN latest_school_certificate DROP NOT NULL,
    ALTER COLUMN formal_photo DROP NOT NULL,
    ALTER COLUMN sk_pns DROP NOT NULL;
COMMIT;

-- Indexes for common lookups and filters.
BEGIN;
CREATE INDEX IF NOT EXISTS users_email_lower_idx ON users (LOWER(email));
CREATE INDEX IF NOT EXISTS pdln_created_by_idx ON pdln (created_by);
CREATE INDEX IF NOT EXISTS pdln_status_idx ON pdln (status);
CREATE INDEX IF NOT EXISTS pdln_participants_user_idx
    ON pdln_participants (user_id);
CREATE INDEX IF NOT EXISTS paspor_dinas_user_idx ON paspor_dinas (user_id);
CREATE INDEX IF NOT EXISTS paspor_dinas_pdln_idx ON paspor_dinas (pdln_id);
CREATE INDEX IF NOT EXISTS inbound_requests_program_idx
    ON inbound_requests (program_id);
CREATE INDEX IF NOT EXISTS outbound_requests_user_idx
    ON outbound_requests (user_id);
CREATE INDEX IF NOT EXISTS outbound_requests_program_idx
    ON outbound_requests (program_id);
CREATE INDEX IF NOT EXISTS tickets_mail_lower_idx ON tickets (LOWER(mail));
COMMIT;

-- ============================================================================
-- FUNCTIONS (PL/pgSQL & SQL)
-- ============================================================================
BEGIN;

-- 1. Cek apakah 6 field data legal pengguna sudah lengkap semua.
CREATE OR REPLACE FUNCTION fn_is_user_legal_complete(p_user_id UUID)
RETURNS BOOLEAN
LANGUAGE sql
STABLE
AS $$
    SELECT EXISTS (
        SELECT 1
        FROM users u
        JOIN user_legal ul ON ul.user_id = u.user_id
        WHERE u.user_id = p_user_id
            AND u.deleted_at IS NULL
            AND ul.deleted_at IS NULL
            AND ul.nik IS NOT NULL AND ul.nik <> ''
            AND ul.nim IS NOT NULL AND ul.nim <> ''
            AND ul.nip IS NOT NULL AND ul.nip <> ''
            AND ul.paspor_num IS NOT NULL AND ul.paspor_num <> ''
            AND ul.ktp IS NOT NULL AND ul.ktp <> ''
            AND ul.paspor IS NOT NULL AND ul.paspor <> ''
    );
$$;

-- 2. Hitung persentase kelengkapan 6 field data legal pengguna (0 - 100).
CREATE OR REPLACE FUNCTION fn_user_legal_progress(p_user_id UUID)
RETURNS INTEGER
LANGUAGE plpgsql
STABLE
AS $$
DECLARE
    v_rec user_legal%ROWTYPE;
    v_filled INTEGER := 0;
BEGIN
    SELECT * INTO v_rec
    FROM user_legal
    WHERE user_id = p_user_id AND deleted_at IS NULL;

    IF NOT FOUND THEN
        RETURN 0;
    END IF;

    IF COALESCE(BTRIM(v_rec.nik), '') <> '' THEN v_filled := v_filled + 1; END IF;
    IF COALESCE(BTRIM(v_rec.nim), '') <> '' THEN v_filled := v_filled + 1; END IF;
    IF COALESCE(BTRIM(v_rec.nip), '') <> '' THEN v_filled := v_filled + 1; END IF;
    IF COALESCE(BTRIM(v_rec.paspor_num), '') <> '' THEN v_filled := v_filled + 1; END IF;
    IF COALESCE(BTRIM(v_rec.ktp), '') <> '' THEN v_filled := v_filled + 1; END IF;
    IF COALESCE(BTRIM(v_rec.paspor), '') <> '' THEN v_filled := v_filled + 1; END IF;

    RETURN ROUND((v_filled::NUMERIC / 6.0) * 100)::INTEGER;
END;
$$;

-- 2. Cek apakah user berhak mengakses PDLN (creator atau participant accepted).
CREATE OR REPLACE FUNCTION fn_pdln_has_access(p_pdln_id UUID, p_user_id UUID)
RETURNS BOOLEAN
LANGUAGE sql
STABLE
AS $$
    SELECT EXISTS (
        SELECT 1
        FROM pdln p
        LEFT JOIN pdln_participants pp
            ON pp.pdln_id = p.pdln_id AND pp.status = 'accepted'
        WHERE p.pdln_id = p_pdln_id
            AND p.deleted_at IS NULL
            AND (p.created_by = p_user_id OR pp.user_id = p_user_id)
    );
$$;

-- 3. Ringkasan jumlah pengajuan per kelompok status ('approved', 'pending', 'rejected')
--    untuk modul 'pdln', 'inbound', atau 'outbound'.
CREATE OR REPLACE FUNCTION fn_dashboard_status_summary(p_module VARCHAR)
RETURNS TABLE (status_group VARCHAR, total BIGINT)
LANGUAGE plpgsql
STABLE
AS $$
BEGIN
    IF p_module = 'pdln' THEN
        RETURN QUERY
        SELECT
            CASE
                WHEN p.status IN ('approved', 'done') THEN 'approved'::VARCHAR
                WHEN p.status IN ('pending', 'verification') THEN 'pending'::VARCHAR
                ELSE 'rejected'::VARCHAR
            END AS status_group,
            COUNT(*)::BIGINT AS total
        FROM pdln p
        WHERE p.deleted_at IS NULL
        GROUP BY 1;
    ELSIF p_module = 'inbound' THEN
        RETURN QUERY
        SELECT
            CASE
                WHEN i.status = 'approved' THEN 'approved'::VARCHAR
                WHEN i.status IN ('pending', 'verification') THEN 'pending'::VARCHAR
                ELSE 'rejected'::VARCHAR
            END AS status_group,
            COUNT(*)::BIGINT AS total
        FROM inbound_requests i
        WHERE i.deleted_at IS NULL
        GROUP BY 1;
    ELSIF p_module = 'outbound' THEN
        RETURN QUERY
        SELECT
            CASE
                WHEN o.status = 'approved' THEN 'approved'::VARCHAR
                WHEN o.status IN ('pending', 'verification') THEN 'pending'::VARCHAR
                ELSE 'rejected'::VARCHAR
            END AS status_group,
            COUNT(*)::BIGINT AS total
        FROM outbound_requests o
        WHERE o.deleted_at IS NULL
        GROUP BY 1;
    ELSE
        RAISE EXCEPTION 'Invalid module "%". Expected pdln, inbound, or outbound.', p_module;
    END IF;
END;
$$;

-- 4. Daftar PDLN aktif yang eligible untuk pengajuan Paspor Dinas milik user.
CREATE OR REPLACE FUNCTION fn_eligible_pdln_for_paspor(p_user_id UUID)
RETURNS TABLE (
    pdln_id UUID,
    activity_name VARCHAR(255),
    activity_type VARCHAR(128),
    dest_country VARCHAR(128),
    start_date DATE,
    end_date DATE
)
LANGUAGE sql
STABLE
AS $$
    SELECT
        p.pdln_id,
        p.activity_name,
        p.activity_type,
        p.dest_country,
        p.start_date,
        p.end_date
    FROM pdln p
    JOIN pdln_participants pp
        ON pp.pdln_id = p.pdln_id
    WHERE pp.user_id = p_user_id
        AND pp.status = 'accepted'
        AND p.deleted_at IS NULL
        AND NOT EXISTS (
            SELECT 1
            FROM paspor_dinas pd
            WHERE pd.pdln_id = p.pdln_id
                AND pd.user_id = p_user_id
        )
    ORDER BY p.start_date DESC;
$$;

COMMIT;

-- ============================================================================
-- STORED PROCEDURES (PL/pgSQL)
-- ============================================================================
BEGIN;

-- 1. Cascading soft-delete jurusan beserta seluruh program studinya.
DROP PROCEDURE IF EXISTS sp_soft_delete_department(UUID);
CREATE OR REPLACE PROCEDURE sp_soft_delete_department(
    p_department_id UUID,
    OUT p_affected INT
)
LANGUAGE plpgsql
AS $$
BEGIN
    UPDATE study_programs
    SET deleted_at = NOW()
    WHERE department_id = p_department_id
        AND deleted_at IS NULL;

    UPDATE departments
    SET deleted_at = NOW()
    WHERE department_id = p_department_id
        AND deleted_at IS NULL;

    GET DIAGNOSTICS p_affected = ROW_COUNT;
END;
$$;

-- 2. Cascading soft-delete pengguna beserta data legalnya.
DROP PROCEDURE IF EXISTS sp_soft_delete_user(UUID);
CREATE OR REPLACE PROCEDURE sp_soft_delete_user(
    p_user_id UUID,
    OUT p_affected INT
)
LANGUAGE plpgsql
AS $$
BEGIN
    UPDATE user_legal
    SET deleted_at = NOW()
    WHERE user_id = p_user_id
        AND deleted_at IS NULL;

    UPDATE users
    SET deleted_at = NOW()
    WHERE user_id = p_user_id
        AND deleted_at IS NULL;

    GET DIAGNOSTICS p_affected = ROW_COUNT;
END;
$$;

-- 3. Cascading soft-delete tiket beserta seluruh lampiran medianya.
CREATE OR REPLACE PROCEDURE sp_soft_delete_ticket(p_ticket_id UUID)
LANGUAGE plpgsql
AS $$
BEGIN
    UPDATE ticket_media
    SET deleted_at = NOW()
    WHERE ticket_id = p_ticket_id
        AND deleted_at IS NULL;

    UPDATE tickets
    SET deleted_at = NOW()
    WHERE ticket_id = p_ticket_id
        AND deleted_at IS NULL;
END;
$$;

-- 4. Update status PDLN dengan validasi state machine & kewajiban SP Setneg.
CREATE OR REPLACE PROCEDURE sp_update_pdln_status(
    p_pdln_id UUID,
    p_new_status VARCHAR,
    p_sp_setneg TEXT DEFAULT NULL
)
LANGUAGE plpgsql
AS $$
DECLARE
    v_current VARCHAR(16);
    v_sp TEXT := NULLIF(BTRIM(COALESCE(p_sp_setneg, '')), '');
BEGIN
    IF p_new_status NOT IN ('pending', 'verification', 'approved', 'rejected') THEN
        RAISE EXCEPTION 'Status PDLN "%" tidak valid untuk diubah manual.', p_new_status;
    END IF;

    IF p_new_status = 'approved' AND v_sp IS NULL THEN
        RAISE EXCEPTION 'SP Setneg is required when approving.';
    END IF;

    SELECT status INTO v_current
    FROM pdln
    WHERE pdln_id = p_pdln_id AND deleted_at IS NULL
    FOR UPDATE;

    IF NOT FOUND THEN
        RAISE EXCEPTION 'PDLN not found.';
    END IF;

    IF NOT (
        (v_current = 'pending' AND p_new_status IN ('verification', 'approved', 'rejected'))
        OR (v_current = 'verification' AND p_new_status IN ('approved', 'rejected'))
        OR (v_current = 'rejected' AND p_new_status = 'pending')
    ) THEN
        RAISE EXCEPTION 'Status cannot change from % to %.', v_current, p_new_status;
    END IF;

    UPDATE pdln
    SET status = p_new_status,
        sp_setneg = COALESCE(v_sp, sp_setneg)
    WHERE pdln_id = p_pdln_id
        AND status = v_current
        AND deleted_at IS NULL;
END;
$$;

-- 5. Update status Paspor Dinas sesuai state machine resmi.
DROP PROCEDURE IF EXISTS sp_update_paspor_dinas_status(UUID, VARCHAR);
CREATE OR REPLACE PROCEDURE sp_update_paspor_dinas_status(
    p_paspor_dinas_id UUID,
    p_new_status VARCHAR,
    OUT p_affected INT
)
LANGUAGE plpgsql
AS $$
DECLARE
    v_current VARCHAR(32);
BEGIN
    IF p_new_status NOT IN ('waiting_submission', 'on_progress', 'waiting_pickup', 'done', 'cancelled') THEN
        RAISE EXCEPTION 'Status Paspor Dinas "%" tidak valid.', p_new_status;
    END IF;

    SELECT status INTO v_current
    FROM paspor_dinas
    WHERE paspor_dinas_id = p_paspor_dinas_id
    FOR UPDATE;

    IF NOT FOUND THEN
        RAISE EXCEPTION 'Paspor Dinas not found.';
    END IF;

    IF NOT (
        (v_current = 'waiting_submission' AND p_new_status IN ('on_progress', 'cancelled'))
        OR (v_current = 'on_progress' AND p_new_status IN ('waiting_pickup', 'cancelled'))
        OR (v_current = 'waiting_pickup' AND p_new_status IN ('done', 'cancelled'))
    ) THEN
        RAISE EXCEPTION 'Status cannot change from % to %.', v_current, p_new_status;
    END IF;

    UPDATE paspor_dinas
    SET status = p_new_status
    WHERE paspor_dinas_id = p_paspor_dinas_id
        AND status = v_current;

    GET DIAGNOSTICS p_affected = ROW_COUNT;
END;
$$;

-- 6. Submit laporan akhir PDLN (trigger trg_reports_mark_pdln_done otomatis
--    memvalidasi status 'approved' dan mengubah status PDLN menjadi 'done').
CREATE OR REPLACE PROCEDURE sp_submit_pdln_report(
    p_pdln_id UUID,
    p_follow_up TEXT,
    p_recommendation TEXT,
    p_cost_usage NUMERIC(15, 2),
    p_file_path TEXT
)
LANGUAGE plpgsql
AS $$
BEGIN
    IF p_cost_usage < 0 THEN
        RAISE EXCEPTION 'Cost usage must be a non-negative number.';
    END IF;

    IF EXISTS (SELECT 1 FROM reports WHERE pdln_id = p_pdln_id) THEN
        RAISE EXCEPTION 'This PDLN already has a report.';
    END IF;

    INSERT INTO reports (follow_up, recommendation, cost_usage, file_path, pdln_id)
    VALUES (p_follow_up, p_recommendation, p_cost_usage, p_file_path, p_pdln_id);
END;
$$;

COMMIT;

-- ============================================================================
-- TRIGGERS & TRIGGER FUNCTIONS (PL/pgSQL)
-- ============================================================================
BEGIN;

-- 1. Otomatis inisialisasi baris user_legal saat user baru dibuat.
CREATE OR REPLACE FUNCTION fn_trg_users_init_legal()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
BEGIN
    INSERT INTO user_legal (user_id)
    VALUES (NEW.user_id)
    ON CONFLICT (user_id) DO NOTHING;

    RETURN NEW;
END;
$$;

DROP TRIGGER IF EXISTS trg_users_init_legal ON users;
CREATE TRIGGER trg_users_init_legal
    AFTER INSERT ON users
    FOR EACH ROW
    EXECUTE FUNCTION fn_trg_users_init_legal();

-- 2. Otomatis perbarui paspor_dinas.updated_at pada setiap UPDATE.
CREATE OR REPLACE FUNCTION fn_trg_set_updated_at()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
BEGIN
    NEW.updated_at := NOW();
    RETURN NEW;
END;
$$;

DROP TRIGGER IF EXISTS trg_paspor_dinas_updated_at ON paspor_dinas;
CREATE TRIGGER trg_paspor_dinas_updated_at
    BEFORE UPDATE ON paspor_dinas
    FOR EACH ROW
    EXECUTE FUNCTION fn_trg_set_updated_at();

-- 3. Validasi integritas rentang tanggal kegiatan PDLN (end_date >= start_date).
CREATE OR REPLACE FUNCTION fn_trg_validate_pdln_dates()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
BEGIN
    IF NEW.end_date < NEW.start_date THEN
        RAISE EXCEPTION 'End date (%) cannot be before start date (%).',
            NEW.end_date, NEW.start_date;
    END IF;
    RETURN NEW;
END;
$$;

DROP TRIGGER IF EXISTS trg_validate_pdln_dates ON pdln;
CREATE TRIGGER trg_validate_pdln_dates
    BEFORE INSERT OR UPDATE OF start_date, end_date ON pdln
    FOR EACH ROW
    EXECUTE FUNCTION fn_trg_validate_pdln_dates();

-- 4. Validasi integritas rentang waktu program (end_at >= start_at).
CREATE OR REPLACE FUNCTION fn_trg_validate_program_dates()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
BEGIN
    IF NEW.end_at < NEW.start_at THEN
        RAISE EXCEPTION 'Program end_at (%) cannot be before start_at (%).',
            NEW.end_at, NEW.start_at;
    END IF;
    RETURN NEW;
END;
$$;

DROP TRIGGER IF EXISTS trg_validate_program_dates ON programs;
CREATE TRIGGER trg_validate_program_dates
    BEFORE INSERT OR UPDATE OF start_at, end_at ON programs
    FOR EACH ROW
    EXECUTE FUNCTION fn_trg_validate_program_dates();

-- 5. Otomatis tandai PDLN selesai ('done') saat laporan ditambahkan;
--    menolak insert jika PDLN tidak aktif atau bukan berstatus 'approved'.
CREATE OR REPLACE FUNCTION fn_trg_reports_mark_pdln_done()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
BEGIN
    UPDATE pdln
    SET status = 'done'
    WHERE pdln_id = NEW.pdln_id
        AND status = 'approved'
        AND deleted_at IS NULL;

    IF NOT FOUND THEN
        RAISE EXCEPTION 'Report can only be added to an approved PDLN.';
    END IF;

    RETURN NEW;
END;
$$;

DROP TRIGGER IF EXISTS trg_reports_mark_pdln_done ON reports;
CREATE TRIGGER trg_reports_mark_pdln_done
    AFTER INSERT ON reports
    FOR EACH ROW
    EXECUTE FUNCTION fn_trg_reports_mark_pdln_done();

-- 6. Otomatis isi responded_at saat status undangan peserta PDLN berpindah
--    dari 'pending' ke 'accepted' atau 'declined'.
CREATE OR REPLACE FUNCTION fn_trg_pdln_participant_responded_at()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
BEGIN
    IF OLD.status = 'pending' AND NEW.status IN ('accepted', 'declined') THEN
        NEW.responded_at := COALESCE(NEW.responded_at, NOW());
    END IF;
    RETURN NEW;
END;
$$;

DROP TRIGGER IF EXISTS trg_pdln_participant_responded_at ON pdln_participants;
CREATE TRIGGER trg_pdln_participant_responded_at
    BEFORE UPDATE OF status ON pdln_participants
    FOR EACH ROW
    EXECUTE FUNCTION fn_trg_pdln_participant_responded_at();

-- 7. Otomatis generate document_type_code (snake_case) bila kosong/NULL.
CREATE OR REPLACE FUNCTION fn_trg_document_types_generate_code()
RETURNS TRIGGER
LANGUAGE plpgsql
AS $$
BEGIN
    IF COALESCE(BTRIM(NEW.document_type_code), '') = '' THEN
        NEW.document_type_code := TRIM(
            BOTH '_' FROM REGEXP_REPLACE(
                LOWER(BTRIM(NEW.document_type_name)),
                '[^a-z0-9]+',
                '_',
                'g'
            )
        );
    END IF;
    RETURN NEW;
END;
$$;

DROP TRIGGER IF EXISTS trg_document_types_generate_code ON document_types;
CREATE TRIGGER trg_document_types_generate_code
    BEFORE INSERT OR UPDATE OF document_type_name, document_type_code ON document_types
    FOR EACH ROW
    EXECUTE FUNCTION fn_trg_document_types_generate_code();

COMMIT;
