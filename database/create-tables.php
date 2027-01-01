<?php

if (php_sapi_name() !== 'cli') {
    die('This script can be started via terminal only!');
}

require __DIR__ . '/../variables/variables.php';

$charset = $config['database']['charset'];

$db->query("
    CREATE TABLE IF NOT EXISTS `role` (
        `id` int NOT NULL AUTO_INCREMENT,
        `role_name` varchar(255) NOT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET={$charset}
");

$db->query("
    CREATE TABLE IF NOT EXISTS `users` (
        `id` int NOT NULL AUTO_INCREMENT,
        `first_name` varchar(255) NOT NULL,
        `last_name` varchar(255) DEFAULT NULL,
        `email_address` varchar(255) NOT NULL,
        `password` varchar(255) NOT NULL DEFAULT 'admin',
        `is_active` tinyint DEFAULT 0,
        `role_id` int NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `fk_users_role_id` (`role_id`),
        CONSTRAINT `fk_users_role_id` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET={$charset}
");

$db->query("
CREATE TABLE IF NOT EXISTS `parameters` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `short_code` VARCHAR(8) NOT NULL,
  `description` TEXT NULL,
  `measurement_unit` VARCHAR(32) NOT NULL,
  `active` TINYINT NOT NULL DEFAULT 1,
  `minimum` DECIMAL(12,4) NULL,
  `maximum` DECIMAL(12,4) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_parameters_short_code` (`short_code`),
  UNIQUE KEY `uq_parameters_name` (`name`),
  CONSTRAINT `chk_parameters_short_code`
    CHECK (`short_code` REGEXP '^[A-Z0-9]{2,8}$'),
  CONSTRAINT `chk_parameters_limits`
    CHECK (
      `minimum` IS NULL
      OR `maximum` IS NULL
      OR `minimum` < `maximum`
    )
) ENGINE=InnoDB DEFAULT CHARSET={$charset};");

$db->query("
CREATE TABLE IF NOT EXISTS `sample_types` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `short_code` VARCHAR(8) NOT NULL,
    `sampling_point` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `active` TINYINT NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_sample_types_name` (`name`),
    UNIQUE KEY `uq_sample_types_short_code` (`short_code`),
    CONSTRAINT `chk_sample_types_short_code`
      CHECK (`short_code` REGEXP '^[A-Z0-9]{2,8}$')
) ENGINE=InnoDB DEFAULT CHARSET={$charset};");

### Junction table: one sample type can have many parameters,
### and one parameter can belong to many sample types (many-to-many).
### Extra columns live here because they describe THE LINK, not the type or the parameter alone.
$db->query("
CREATE TABLE IF NOT EXISTS `sample_type_parameters` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `sample_type_id` INT NOT NULL,
    `parameter_id` INT NOT NULL,
    `required` TINYINT NOT NULL DEFAULT 0,
    `minimum` DECIMAL(12,4) NULL,
    `maximum` DECIMAL(12,4) NULL,
    `instructions` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_sample_type_parameter` (`sample_type_id`, `parameter_id`),
    KEY `fk_stp_sample_type_id` (`sample_type_id`),
    KEY `fk_stp_parameter_id` (`parameter_id`),
    CONSTRAINT `fk_stp_sample_type_id`
      FOREIGN KEY (`sample_type_id`) REFERENCES `sample_types` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_stp_parameter_id`
      FOREIGN KEY (`parameter_id`) REFERENCES `parameters` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `chk_stp_limits`
      CHECK (
        `minimum` IS NULL
        OR `maximum` IS NULL
        OR `minimum` < `maximum`
      )
) ENGINE=InnoDB DEFAULT CHARSET={$charset};");

### One saved laboratory entry: one sample type, one time, one person.
$db->query("
CREATE TABLE IF NOT EXISTS `measurements` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(32) NOT NULL,
    `sample_type_id` INT NOT NULL,
    `sampling_point` VARCHAR(255) NOT NULL,
    `measured_at` DATETIME NOT NULL,
    `measured_by` INT NOT NULL,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_measurements_code` (`code`),
    KEY `fk_measurements_sample_type_id` (`sample_type_id`),
    KEY `fk_measurements_measured_by` (`measured_by`),
    CONSTRAINT `fk_measurements_sample_type_id`
      FOREIGN KEY (`sample_type_id`) REFERENCES `sample_types` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_measurements_measured_by`
      FOREIGN KEY (`measured_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET={$charset};");

### Values that belong to one measurement. Limits and unit are copied at save time.
$db->query("
CREATE TABLE IF NOT EXISTS `measurement_values` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `measurement_id` INT NOT NULL,
    `parameter_id` INT NOT NULL,
    `value` DECIMAL(12,4) NOT NULL,
    `required` TINYINT NOT NULL DEFAULT 0,
    `minimum` DECIMAL(12,4) NULL,
    `maximum` DECIMAL(12,4) NULL,
    `measurement_unit` VARCHAR(32) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_measurement_parameter` (`measurement_id`, `parameter_id`),
    KEY `fk_mv_measurement_id` (`measurement_id`),
    KEY `fk_mv_parameter_id` (`parameter_id`),
    CONSTRAINT `fk_mv_measurement_id`
      FOREIGN KEY (`measurement_id`) REFERENCES `measurements` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_mv_parameter_id`
      FOREIGN KEY (`parameter_id`) REFERENCES `parameters` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET={$charset};");


$adminRole = $db->query('SELECT id FROM role WHERE id = 1')->find();

if (!$adminRole) {
    $db->query('INSERT INTO role (id, role_name) VALUES (1, :role_name)', [
        'role_name' => 'admin',
    ]);
}

$technicianRole = $db->query('SELECT id FROM role WHERE id = 2')->find();

if (!$technicianRole) {
    $db->query('INSERT INTO role (id, role_name) VALUES (2, :role_name)', [
        'role_name' => 'technician',
    ]);
}

$user = $db->query('SELECT id FROM users WHERE email_address = :email', [
    'email' => 'admin@admin.com',
])->find();

if (!$user) {
    $db->query(
        'INSERT INTO users (first_name, email_address, password, is_active, role_id)
         VALUES (:first_name, :email, :password, :is_active, :role_id)',
        [
            'first_name' => 'admin',
            'email' => 'admin@admin.com',
            'password' => 'admin',
            'is_active' => 1,
            'role_id' => 1,
        ]
    );
}

echo 'Tables ready: role, users, parameters, sample_types, sample_type_parameters, measurements, measurement_values. Default admin user is seeded if missing.' . PHP_EOL;
