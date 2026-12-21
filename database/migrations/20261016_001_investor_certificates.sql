-- Immutable PDF snapshots. PDF bytes stay private in the database.
CREATE TABLE IF NOT EXISTS investor_certificates (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    staff_id INT NOT NULL,
    version INT UNSIGNED NOT NULL,
    reference VARCHAR(80) NOT NULL,
    investor_name VARCHAR(512) NOT NULL,
    total_amount DECIMAL(24,2) NOT NULL,
    fingerprint CHAR(64) NOT NULL,
    generated_at DATETIME NOT NULL,
    pdf_content LONGBLOB NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY investor_version (staff_id, version),
    KEY investor_history (staff_id, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
