SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `accounts` (
  `account_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `account_type_id` int(11) NOT NULL,
  `account_number` varchar(34) NOT NULL,
  `balance` decimal(15,2) DEFAULT '0.00',
  `currency` varchar(3) DEFAULT 'EUR',
  `status` enum('active','inactive','frozen') DEFAULT 'active',
  `opening_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `accounts` (`account_id`, `customer_id`, `account_type_id`, `account_number`, `balance`, `currency`, `status`, `opening_date`) VALUES
(1, 1, 1, 'FR7630001007941234567890185', '2500.00', 'EUR', 'active', '2024-01-09 23:00:00'),
(2, 2, 1, 'FR7630001007941234567890186', '1800.50', 'EUR', 'active', '2024-01-14 23:00:00'),
(3, 3, 2, 'FR7630001007941234567890187', '5000.00', 'EUR', 'active', '2024-01-31 23:00:00'),
(4, 4, 1, 'FR7630001007941234567890188', '3200.75', 'EUR', 'active', '2024-02-09 23:00:00'),
(5, 5, 3, 'FR7630001007941234567890189', '15000.00', 'EUR', 'active', '2024-02-19 23:00:00'),
(6, 6, 1, 'FR7630001007941234567890190', '950.25', 'EUR', 'active', '2024-02-29 23:00:00'),
(7, 7, 2, 'FR7630001007941234567890191', '8500.00', 'EUR', 'active', '2024-03-04 23:00:00'),
(8, 8, 1, 'FR7630001007941234567890192', '2100.00', 'EUR', 'active', '2024-03-09 23:00:00'),
(9, 9, 1, 'FR7630001007941234567890193', '1250.50', 'EUR', 'active', '2024-03-14 23:00:00'),
(10, 10, 4, 'FR7630001007941234567890194', '450.00', 'EUR', 'active', '2024-03-19 23:00:00'),
(11, 11, 1, 'FR7630001007941234567890195', '3800.00', 'EUR', 'active', '2024-03-24 23:00:00'),
(12, 12, 2, 'FR7630001007941234567890196', '12000.00', 'EUR', 'active', '2024-03-31 22:00:00'),
(13, 13, 1, 'FR7630001007941234567890197', '2750.25', 'EUR', 'active', '2024-04-04 22:00:00'),
(14, 14, 1, 'FR7630001007941234567890198', '890.00', 'EUR', 'active', '2024-04-09 22:00:00'),
(15, 15, 3, 'FR7630001007941234567890199', '25000.00', 'EUR', 'active', '2024-04-11 22:00:00'),
(16, 16, 1, 'FR7630001007941234567890200', '1650.75', 'EUR', 'active', '2024-04-14 22:00:00'),
(17, 17, 2, 'FR7630001007941234567890201', '7200.00', 'EUR', 'active', '2024-04-17 22:00:00'),
(18, 18, 4, 'FR7630001007941234567890202', '320.50', 'EUR', 'active', '2024-04-19 22:00:00'),
(19, 19, 1, 'FR7630001007941234567890203', '4100.00', 'EUR', 'active', '2024-04-21 22:00:00'),
(20, 20, 1, 'FR7630001007941234567890204', '2900.25', 'EUR', 'active', '2024-04-24 22:00:00');

CREATE TABLE `account_types` (
  `account_type_id` int(11) NOT NULL,
  `type_code` varchar(20) NOT NULL,
  `wording` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `account_types` (`account_type_id`, `type_code`, `wording`) VALUES
(1, 'CURRENT', 'Compte Courant'),
(2, 'SAVINGS', 'Compte Épargne'),
(3, 'BUSINESS', 'Compte Professionnel'),
(4, 'YOUTH', 'Compte Jeune');

CREATE TABLE `audit_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `transaction_id` int(11) DEFAULT NULL,
  `alert_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `record_table` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `cards` (
  `card_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `card_number` varchar(16) NOT NULL,
  `card_type` enum('debit','credit') DEFAULT 'debit',
  `expiry_date` date NOT NULL,
  `status` enum('active','inactive','blocked') DEFAULT 'active',
  `daily_limit` decimal(10,2) DEFAULT '1000.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `cards` (`card_id`, `account_id`, `card_number`, `card_type`, `expiry_date`, `status`, `daily_limit`) VALUES
(1, 1, '4532123456789012', 'debit', '2027-01-31', 'active', '1000.00'),
(2, 2, '4532123456789013', 'debit', '2027-01-31', 'active', '800.00'),
(3, 4, '4532123456789014', 'debit', '2027-02-28', 'active', '1200.00'),
(4, 5, '4532123456789015', 'credit', '2027-02-28', 'active', '3000.00'),
(5, 6, '4532123456789016', 'debit', '2027-03-31', 'active', '500.00'),
(6, 8, '4532123456789017', 'debit', '2027-03-31', 'active', '1000.00'),
(7, 9, '4532123456789018', 'debit', '2027-03-31', 'blocked', '1000.00'),
(8, 11, '4532123456789019', 'debit', '2027-04-30', 'active', '1500.00'),
(9, 13, '4532123456789020', 'debit', '2027-04-30', 'active', '1000.00'),
(10, 14, '4532123456789021', 'debit', '2027-04-30', 'active', '600.00'),
(11, 15, '4532123456789022', 'credit', '2027-04-30', 'active', '5000.00'),
(12, 16, '4532123456789023', 'debit', '2027-04-30', 'active', '900.00'),
(13, 19, '4532123456789024', 'debit', '2027-04-30', 'active', '1100.00'),
(14, 20, '4532123456789025', 'debit', '2027-04-30', 'active', '1000.00');

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `registration_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `customers` (`customer_id`, `first_name`, `last_name`, `email`, `phone`, `birth_date`, `registration_date`) VALUES
(1, 'Mamoun', 'LABRHOUMI', 'mamoun.labrhoumi@email.fr', '0612345678', '1995-03-15', '2024-01-09 23:00:00'),
(2, 'Pharell', 'TITI', 'pharell.titi@email.fr', '0623456789', '1998-07-22', '2024-01-14 23:00:00'),
(3, 'Dorian', 'FRANOT', 'dorian.franot@email.fr', '0634567890', '1997-11-08', '2024-01-31 23:00:00'),
(4, 'Nolwen', 'FERNANDEZ', 'nolwen.fernandez@email.fr', '0645678901', '1999-05-30', '2024-02-09 23:00:00'),
(5, 'Merlin', 'COUDOL', 'merlin.coudol@email.fr', '0656789012', '1996-09-12', '2024-02-19 23:00:00'),
(6, 'Othman', 'ABDI', 'othman.abdi@email.fr', '0667890123', '2000-01-25', '2024-02-29 23:00:00'),
(7, 'Johanne', 'ANDRIAN', 'johanne.andrian@email.fr', '0678901234', '1994-12-05', '2024-03-04 23:00:00'),
(8, 'Romain', 'SERRETTE', 'romain.serrette@email.fr', '0689012345', '1993-08-18', '2024-03-09 23:00:00'),
(9, 'Louis', 'DAVIN', 'louis.davin@email.fr', '0690123456', '1997-04-22', '2024-03-14 23:00:00'),
(10, 'Sebastien', 'LIN', 'sebastien.lin@email.fr', '0601234567', '1995-06-14', '2024-03-19 23:00:00'),
(11, 'Casanova', 'MARUJO', 'casanova.marujo@email.fr', '0612345679', '1998-02-28', '2024-03-24 23:00:00'),
(12, 'Ryan', 'SEBBOUH', 'ryan.sebbouh@email.fr', '0623456780', '1999-10-11', '2024-03-31 22:00:00'),
(13, 'Riles', 'VILLAR', 'riles.villar@email.fr', '0634567891', '1996-07-03', '2024-04-04 22:00:00'),
(14, 'Mouad', 'BOUNOKRA', 'mouad.bounokra@email.fr', '0645678902', '2001-03-19', '2024-04-09 22:00:00'),
(15, 'Francis', 'BULLOCK', 'francis.bullock@email.fr', '0656789013', '1992-11-27', '2024-04-11 22:00:00'),
(16, 'Eliott', 'MAILLE', 'eliott.maille@email.fr', '0667890124', '1997-09-08', '2024-04-14 22:00:00'),
(17, 'Yahya', 'BOUBAKER', 'yahya.boubaker@email.fr', '0678901235', '1998-05-16', '2024-04-17 22:00:00'),
(18, 'Kylian', 'GUILLERMIER', 'kylian.guillermier@email.fr', '0689012346', '1999-12-02', '2024-04-19 22:00:00'),
(19, 'Nassim', 'ROSAIA', 'nassim.rosaia@email.fr', '0690123457', '1994-08-24', '2024-04-21 22:00:00'),
(20, 'Wissal', 'LIDAM', 'wissal.lidam@email.fr', '0601234568', '1996-04-30', '2024-04-24 22:00:00');

CREATE TABLE `fraud_alerts` (
  `alert_id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `risk_level` enum('low','medium','high','critical') DEFAULT 'medium',
  `risk_score` decimal(5,2) DEFAULT NULL,
  `reason` text,
  `status` enum('pending','reviewed','confirmed','dismissed') DEFAULT 'pending',
  `detection_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `transaction_type_id` int(11) NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `currency` varchar(3) DEFAULT 'EUR',
  `transaction_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `description` text,
  `status` enum('pending','completed','failed','cancelled') DEFAULT 'completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `transaction_types` (
  `transaction_type_id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `label` varchar(100) NOT NULL,
  `category` enum('deposit','withdrawal','transfer','payment') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `transaction_types` (`transaction_type_id`, `code`, `label`, `category`) VALUES
(1, 'DEP_CASH', 'Dépôt Espèces', 'deposit'),
(2, 'DEP_CHECK', 'Dépôt Chèque', 'deposit'),
(3, 'WITH_ATM', 'Retrait DAB', 'withdrawal'),
(4, 'TRANS_INT', 'Virement Interne', 'transfer'),
(5, 'TRANS_EXT', 'Virement Externe', 'transfer'),
(6, 'PAY_CARD', 'Paiement Carte', 'payment'),
(7, 'PAY_DIRECT', 'Prélèvement', 'payment');

CREATE TABLE `transfers` (
  `transfer_id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `source_account_id` int(11) NOT NULL,
  `destination_account_id` int(11) NOT NULL,
  `reference` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('customer','admin','support') DEFAULT 'customer',
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `users` (`user_id`, `customer_id`, `username`, `password_hash`, `role`, `last_login`) VALUES
(1, 1, 'mlabrhoumi', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567890', 'customer', '2024-04-02 07:30:00'),
(2, 2, 'ptiti', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567891', 'customer', '2024-04-01 12:20:00'),
(3, 3, 'dfranot', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567892', 'customer', '2024-04-02 06:15:00'),
(4, 4, 'nfernandez', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567893', 'customer', '2024-03-31 16:45:00'),
(5, 5, 'mcoudol', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567894', 'customer', '2024-04-02 08:00:00'),
(6, 6, 'oabdi', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567895', 'customer', NULL),
(7, 7, 'jandrian', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567896', 'customer', '2024-04-01 14:30:00'),
(8, 8, 'rserrette', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567897', 'customer', '2024-04-02 05:45:00'),
(9, 9, 'ldavin', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567898', 'customer', '2024-03-30 11:00:00'),
(10, 10, 'slin', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567899', 'customer', '2024-04-01 18:15:00'),
(11, 11, 'cmarujo', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567800', 'customer', '2024-04-02 04:30:00'),
(12, 12, 'rsebbouh', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567801', 'customer', '2024-04-01 09:20:00'),
(13, 13, 'rvillar', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567802', 'customer', '2024-04-02 07:00:00'),
(14, 14, 'mbounokra', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567803', 'customer', NULL),
(15, 15, 'fbullock', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567804', 'admin', '2024-04-02 06:00:00'),
(16, 16, 'emaille', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567805', 'customer', '2024-03-29 14:45:00'),
(17, 17, 'yboubaker', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567806', 'customer', '2024-04-01 17:30:00'),
(18, 18, 'kguillermier', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567807', 'customer', '2024-03-28 09:15:00'),
(19, 19, 'nrosaia', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567808', 'support', '2024-04-02 05:00:00'),
(20, 20, 'wlidam', '$2y$10$abcdefghijklmnopqrstuvwxyz1234567809', 'customer', '2024-04-01 11:25:00');

ALTER TABLE `accounts`
  ADD PRIMARY KEY (`account_id`),
  ADD UNIQUE KEY `account_number` (`account_number`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `account_type_id` (`account_type_id`);

ALTER TABLE `account_types`
  ADD PRIMARY KEY (`account_type_id`),
  ADD UNIQUE KEY `type_code` (`type_code`);

ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `alert_id` (`alert_id`);

ALTER TABLE `cards`
  ADD PRIMARY KEY (`card_id`),
  ADD UNIQUE KEY `card_number` (`card_number`),
  ADD KEY `account_id` (`account_id`);

ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `fraud_alerts`
  ADD PRIMARY KEY (`alert_id`),
  ADD KEY `transaction_id` (`transaction_id`);

ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `account_id` (`account_id`),
  ADD KEY `transaction_type_id` (`transaction_type_id`);

ALTER TABLE `transaction_types`
  ADD PRIMARY KEY (`transaction_type_id`),
  ADD UNIQUE KEY `code` (`code`);

ALTER TABLE `transfers`
  ADD PRIMARY KEY (`transfer_id`),
  ADD UNIQUE KEY `transaction_id` (`transaction_id`),
  ADD KEY `source_account_id` (`source_account_id`),
  ADD KEY `destination_account_id` (`destination_account_id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `customer_id` (`customer_id`),
  ADD UNIQUE KEY `username` (`username`);

ALTER TABLE `accounts`
  MODIFY `account_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

ALTER TABLE `account_types`
  MODIFY `account_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `audit_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `cards`
  MODIFY `card_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

ALTER TABLE `fraud_alerts`
  MODIFY `alert_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `transaction_types`
  MODIFY `transaction_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

ALTER TABLE `transfers`
  MODIFY `transfer_id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `accounts_ibfk_2` FOREIGN KEY (`account_type_id`) REFERENCES `account_types` (`account_type_id`);

ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `audit_logs_ibfk_2` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`transaction_id`),
  ADD CONSTRAINT `audit_logs_ibfk_3` FOREIGN KEY (`alert_id`) REFERENCES `fraud_alerts` (`alert_id`);

ALTER TABLE `cards`
  ADD CONSTRAINT `cards_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`account_id`);

ALTER TABLE `fraud_alerts`
  ADD CONSTRAINT `fraud_alerts_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`transaction_id`);

ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `accounts` (`account_id`),
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`transaction_type_id`) REFERENCES `transaction_types` (`transaction_type_id`);

ALTER TABLE `transfers`
  ADD CONSTRAINT `transfers_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`transaction_id`),
  ADD CONSTRAINT `transfers_ibfk_2` FOREIGN KEY (`source_account_id`) REFERENCES `accounts` (`account_id`),
  ADD CONSTRAINT `transfers_ibfk_3` FOREIGN KEY (`destination_account_id`) REFERENCES `accounts` (`account_id`);

ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);

COMMIT;
