-- Update job_applications status ENUM to include new statuses
ALTER TABLE `job_applications` 
MODIFY COLUMN `status` ENUM('Pending', 'Invited', 'Interviewing', 'Interview_Scheduled', 'Hired', 'Rejected') DEFAULT 'Pending';

-- Update any empty status values to 'Pending'
UPDATE `job_applications` SET `status` = 'Pending' WHERE `status` = '' OR `status` IS NULL;
