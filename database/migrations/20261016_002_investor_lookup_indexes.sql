-- Investor ownership and status filters lead every portfolio / certificate query.
CREATE INDEX IF NOT EXISTS idx_entry_investor_status_date ON entry_investment (staff_id, status, payment_date);
CREATE INDEX IF NOT EXISTS idx_profit_investor_branch_status ON investor_profit (staff_id, hospital_branch_id, status);
