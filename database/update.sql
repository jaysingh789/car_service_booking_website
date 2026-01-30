ALTER TABLE `booking_time_slots` ADD `slot_number` INT NULL DEFAULT NULL AFTER `booking_day_id`;
ALTER TABLE booking_time_slots
ADD COLUMN start_time TIME NOT NULL AFTER slot_number,
ADD COLUMN end_time TIME NOT NULL AFTER start_time;

ALTER TABLE `booking_time_slots` CHANGE `start_time` `start_time` TIME NULL DEFAULT NULL, CHANGE `end_time` `end_time` TIME NULL DEFAULT NULL;

ALTER TABLE `booking_time_slots` CHANGE `time` `time` TIME NULL DEFAULT NULL;

-- today 

ALTER TABLE `bookings` ADD `created_by` VARCHAR(20) NOT NULL DEFAULT 'user' COMMENT 'user, admin' AFTER `total_time`;

