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

INSERT INTO faqs (question, answer)
SELECT v.question, v.answer
FROM (VALUES
    (
        'Apa itu SiTIO PNJ?',
        'SiTIO (Sistem Terpusat International Office) adalah platform terpadu Politeknik Negeri Jakarta untuk mengelola pengajuan PDLN, program Inbound, Outbound, serta layanan tiket bantuan internasional secara daring.'
    ),
    (
        'Siapa saja yang dapat mendaftar di SiTIO?',
        'Seluruh civitas akademika Politeknik Negeri Jakarta yang terdiri dari Mahasiswa, Dosen, dan Pejabat Struktural dapat membuat akun sesuai perannya melalui halaman registrasi.'
    ),
    (
        'Bagaimana proses aktivasi akun setelah registrasi?',
        'Setelah mengisi formulir registrasi, akun akan berstatus tidak aktif sementara hingga diverifikasi dan diaktifkan oleh administrator International Office PNJ.'
    ),
    (
        'Apa itu pengajuan PDLN dan apa syarat utamanya?',
        'PDLN (Perjalanan Dinas Luar Negeri) adalah pengajuan resmi kegiatan internasional ke luar negeri. Pemohon mengisi detail kegiatan, mengundang peserta dari akun SiTIO aktif, serta mengunggah dokumen wajib berformat PDF.'
    ),
    (
        'Bagaimana cara mengajukan program Inbound?',
        'Pemohon atau pengelola dapat membuka menu Inbound, memilih program inbound serta jenis surat (Warranty atau Exchange), lalu melengkapi identitas paspor dan mengunggah file LOA serta paspor dalam format PDF.'
    ),
    (
        'Bagaimana cara mengajukan program Outbound?',
        'Mahasiswa atau dosen dapat mengajukan permohonan surat Enrollment atau Visa Recommendation melalui menu Outbound dengan memilih program outbound aktif dan melampirkan Letter of Acceptance (LOA) dalam format PDF.'
    ),
    (
        'Dokumen apa saja yang harus dilengkapi pada data legal pengguna?',
        'Pengguna dapat melengkapi NIK, NIM/NIP, nomor paspor, serta data KTP dan paspor pada halaman Profil untuk mempermudah kelengkapan administrasi dan pembuatan surat kegiatan internasional.'
    ),
    (
        'Kapan laporan kegiatan PDLN harus diunggah?',
        'Formulir laporan kegiatan (tindak lanjut, rekomendasi dampak, realisasi biaya, dan berkas laporan PDF maksimal 10 MB) akan terbuka dan dapat dikirimkan setelah status pengajuan PDLN disetujui (Approved).'
    ),
    (
        'Bagaimana jika mengalami kendala atau memiliki pertanyaan lain?',
        'Pengguna dapat membuat tiket pertanyaan melalui menu Tickets dengan melampirkan bukti pendukung (PDF/JPG/PNG) atau menghubungi International Office PNJ melalui email akademik@pnj.ac.id.'
    )
) AS v(question, answer)
WHERE NOT EXISTS (
    SELECT 1 FROM faqs f WHERE f.question = v.question
);

COMMIT;
