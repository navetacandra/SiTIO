-- Drop all SiTIO tables in dependency order.

-- Clear any aborted transaction left by a previous failed run.
ROLLBACK;

BEGIN;

DROP TABLE IF EXISTS paspor_dinas;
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
DROP FUNCTION IF EXISTS fn_eligible_pdln_for_paspor(UUID);
DROP FUNCTION IF EXISTS fn_dashboard_status_summary(VARCHAR);
DROP FUNCTION IF EXISTS fn_pdln_has_access(UUID, UUID);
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

DROP PROCEDURE IF EXISTS sp_submit_pdln_report(UUID, TEXT, TEXT, NUMERIC, TEXT);
DROP PROCEDURE IF EXISTS sp_update_paspor_dinas_status(UUID, VARCHAR);
DROP PROCEDURE IF EXISTS sp_update_pdln_status(UUID, VARCHAR, TEXT);
DROP PROCEDURE IF EXISTS sp_soft_delete_ticket(UUID);
DROP PROCEDURE IF EXISTS sp_soft_delete_user(UUID);
DROP PROCEDURE IF EXISTS sp_soft_delete_department(UUID);

DROP FUNCTION IF EXISTS fn_trg_document_types_generate_code();
DROP FUNCTION IF EXISTS fn_trg_pdln_participant_responded_at();
DROP FUNCTION IF EXISTS fn_trg_reports_mark_pdln_done();
DROP FUNCTION IF EXISTS fn_trg_validate_program_dates();
DROP FUNCTION IF EXISTS fn_trg_validate_pdln_dates();
DROP FUNCTION IF EXISTS fn_trg_set_updated_at();
DROP FUNCTION IF EXISTS fn_trg_users_init_legal();
DROP FUNCTION IF EXISTS fn_eligible_pdln_for_paspor(UUID);
DROP FUNCTION IF EXISTS fn_dashboard_status_summary(VARCHAR);
DROP FUNCTION IF EXISTS fn_pdln_has_access(UUID, UUID);
DROP FUNCTION IF EXISTS fn_user_legal_progress(UUID);

COMMIT;
