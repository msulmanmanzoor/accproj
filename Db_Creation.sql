-- =========================================
-- DATABASE 1
-- =========================================
DROP DATABASE IF EXISTS myerp_db1;
CREATE DATABASE myerp_db1;
USE myerp_db1;

CREATE TABLE account_code (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mcode INT,
    ccode INT,
    acode INT,
    name VARCHAR(150),
    cnic VARCHAR(20),
    phno VARCHAR(20),
    status VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- DATABASE 2
-- =========================================
DROP DATABASE IF EXISTS myerp_db2;
CREATE DATABASE myerp_db2;
USE myerp_db2;

CREATE TABLE account_code (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mcode INT,
    ccode INT,
    acode INT,
    name VARCHAR(150),
    cnic VARCHAR(20),
    phno VARCHAR(20),
    status VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);