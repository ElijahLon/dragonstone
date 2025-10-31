ALTER TABLE products ADD COLUMN IF NOT EXISTS carbon_manufacture DECIMAL(6,3) DEFAULT 0 AFTER carbon_material;
