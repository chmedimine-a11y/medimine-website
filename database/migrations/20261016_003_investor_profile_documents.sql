-- Private investor photos and optional identity/supporting documents.
CREATE TABLE IF NOT EXISTS investor_profile_documents (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    staff_id INT NOT NULL,
    document_type VARCHAR(40) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    mime_type VARCHAR(80) NOT NULL,
    file_size INT UNSIGNED NOT NULL,
    file_content MEDIUMBLOB NOT NULL,
    uploaded_by INT NOT NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY investor_document_type (staff_id, document_type, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
