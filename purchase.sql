-- Atomic Inventory Update using ON DUPLICATE KEY UPDATE
-- This query is used in PurchaseOrder::receiveOrder to safely update stock levels

INSERT INTO inventory (product_id, branch_id, quantity) 
VALUES (:product_id, :branch_id, :quantity) 
ON DUPLICATE KEY UPDATE quantity = quantity + :quantity;
