-- File metadata remains in the database; new uploads are stored on disk.
ALTER TABLE investor_profile_documents
    ADD COLUMN IF NOT EXISTS file_path VARCHAR(255) DEFAULT NULL,
    MODIFY COLUMN file_content MEDIUMBLOB NULL;
-- Profile deletion removes portal access without destroying financial history.
ALTER TABLE staff
    ADD COLUMN IF NOT EXISTS investor_deleted_at DATETIME DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS investor_deleted_by INT DEFAULT NULL;
