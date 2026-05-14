-- Employee System Database Migration
-- Run this script to add employee management functionality

-- 1. Add hired_at_studio_id column to users table
ALTER TABLE users ADD COLUMN hired_at_studio_id INT NULL DEFAULT NULL;

-- 2. Add foreign key constraint for hired_at_studio_id
ALTER TABLE users ADD CONSTRAINT fk_users_hired_studio 
FOREIGN KEY (hired_at_studio_id) REFERENCES entities(id) ON DELETE SET NULL;

-- 3. Create studio_permissions table for granular module control
CREATE TABLE IF NOT EXISTS studio_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    studio_id INT NOT NULL,
    module_name VARCHAR(100) NOT NULL,
    is_allowed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_studio_module (user_id, studio_id, module_name),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (studio_id) REFERENCES entities(id) ON DELETE CASCADE
);

-- 4. Insert default modules for permission system
INSERT INTO studio_permissions (user_id, studio_id, module_name, is_allowed) 
SELECT 
    u.id as user_id,
    u.hired_at_studio_id as studio_id,
    module.module_name,
    FALSE as is_allowed
FROM users u
CROSS JOIN (
    SELECT 'Financial Management' as module_name
    UNION SELECT 'HR & Staffing'
    UNION SELECT 'Studio Operations'
    UNION SELECT 'Production & Fulfillment'
) as module
WHERE u.hired_at_studio_id IS NOT NULL
ON DUPLICATE KEY UPDATE is_allowed = FALSE;

-- 5. Update existing hired users if any (set them as employees)
-- This will be handled by the hireCandidate function when users are hired

-- 6. Create index for better performance
CREATE INDEX idx_studio_permissions_user_studio ON studio_permissions(user_id, studio_id);
CREATE INDEX idx_users_hired_studio ON users(hired_at_studio_id);
