<?php

\core\App::getDB()->query('CREATE TABLE IF NOT EXISTS obliczenia (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_login VARCHAR(30) NOT NULL,
    loan_amount DECIMAL(12,2) NOT NULL,
    annual_interest_rate DECIMAL(5,2) NOT NULL,
    loan_years INT NOT NULL,
    payment_type VARCHAR(20) NOT NULL,
    monthly_payment DECIMAL(12,2) NOT NULL,
    total_interest DECIMAL(12,2) NOT NULL,
    total_repayment DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
