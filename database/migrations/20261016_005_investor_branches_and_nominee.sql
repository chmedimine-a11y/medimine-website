CREATE TABLE IF NOT EXISTS investor_branches (
    staff_id INT NOT NULL,
    hospital_branch_id INT NOT NULL,
    PRIMARY KEY (staff_id, hospital_branch_id),
    KEY branch_investor (hospital_branch_id, staff_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS investor_account_details (
    staff_id INT NOT NULL,
    religion VARCHAR(100) NOT NULL DEFAULT '',
    nominee_status TINYINT UNSIGNED NOT NULL DEFAULT 0,
    nominee_name VARCHAR(200) NOT NULL DEFAULT '',
    nominee_relationship VARCHAR(100) NOT NULL DEFAULT '',
    nominee_contact_no VARCHAR(200) NOT NULL DEFAULT '',
    nominee_information TEXT DEFAULT NULL,
    PRIMARY KEY (staff_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO investor_branches (staff_id, hospital_branch_id)
SELECT staff.id, staff.hospital_branch_id FROM staff
WHERE staff.hospital_branch_id > 0 AND EXISTS (SELECT 1 FROM staff_roles WHERE staff_roles.staff_id=staff.id AND staff_roles.role_id=27);
