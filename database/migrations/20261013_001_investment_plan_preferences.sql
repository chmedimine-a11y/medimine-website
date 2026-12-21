-- New applications store interested_amount in BDT. Legacy amounts remain unchanged.
-- Nullable fields preserve compatibility with existing records and admin entry flows.
ALTER TABLE investment_information
    ADD COLUMN IF NOT EXISTS amount_unit VARCHAR(20) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS deposit_frequency VARCHAR(50) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS risk_percent TINYINT UNSIGNED DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS scheme_name VARCHAR(255) DEFAULT NULL;
