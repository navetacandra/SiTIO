-- SiTIO database schema
-- Extracted from models/*.php

-- Clear any aborted transaction left by a previous failed run.
ROLLBACK;

BEGIN;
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
