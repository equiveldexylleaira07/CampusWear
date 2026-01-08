-- Add PayPal transaction tracking to purchases table
USE campuswear_db;

ALTER TABLE purchases 
ADD COLUMN IF NOT EXISTS paypal_transaction_id VARCHAR(255) DEFAULT NULL,
ADD COLUMN IF NOT EXISTS paypal_order_id VARCHAR(255) DEFAULT NULL,
ADD COLUMN IF NOT EXISTS payment_method VARCHAR(50) DEFAULT 'paypal',
ADD INDEX idx_paypal_transaction (paypal_transaction_id),
ADD INDEX idx_paypal_order (paypal_order_id);
