

ALTER TABLE `bookings` CHANGE `status` `status` ENUM('pending','confirmed','cancelled','completed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending';
ALTER TABLE `bookings` ADD `total_time` FLOAT NOT NULL DEFAULT '0' AFTER `amount`;

ALTER TABLE `service_menus` ADD `short_order` BIGINT NULL DEFAULT NULL AFTER `id`;
ALTER TABLE `service_submenus` ADD `short_order` BIGINT NULL DEFAULT NULL AFTER `id`;
ALTER TABLE `services` ADD `short_order` BIGINT NULL DEFAULT NULL AFTER `id`;