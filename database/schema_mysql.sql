DROP TABLE IF EXISTS replenishment_requests;
DROP TABLE IF EXISTS alerts;
DROP TABLE IF EXISTS stock_movements;
DROP TABLE IF EXISTS movement_types;
DROP TABLE IF EXISTS lots;
DROP TABLE IF EXISTS suppliers;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS contracts;
DROP TABLE IF EXISTS companies;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255) NULL,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    tax_id VARCHAR(30) NULL,
    contact_name VARCHAR(150) NULL,
    contact_email VARCHAR(150) NULL,
    phone VARCHAR(50) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contracts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    name VARCHAR(180) NOT NULL,
    code VARCHAR(50) NOT NULL UNIQUE,
    priority ENUM('Alta','Media','Baja') NOT NULL DEFAULT 'Media',
    start_date DATE NULL,
    end_date DATE NULL,
    notes TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_contracts_company FOREIGN KEY (company_id) REFERENCES companies(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(180) NOT NULL,
    sku VARCHAR(80) NULL,
    unit VARCHAR(40) NOT NULL DEFAULT 'unidad',
    min_stock DECIMAL(12,2) NOT NULL DEFAULT 0,
    description TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    tax_id VARCHAR(30) NULL,
    contact_name VARCHAR(150) NULL,
    contact_email VARCHAR(150) NULL,
    phone VARCHAR(50) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE lots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    supplier_id INT NOT NULL,
    lot_code VARCHAR(100) NOT NULL UNIQUE,
    expiry_date DATE NULL,
    unit_cost DECIMAL(12,2) NOT NULL DEFAULT 0,
    notes TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_lots_product FOREIGN KEY (product_id) REFERENCES products(id),
    CONSTRAINT fk_lots_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE movement_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE,
    direction INT NOT NULL,
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE stock_movements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contract_id INT NOT NULL,
    lot_id INT NOT NULL,
    movement_type_id INT NOT NULL,
    quantity DECIMAL(12,2) NOT NULL,
    movement_date DATETIME NOT NULL,
    responsible_user_id INT NOT NULL,
    notes TEXT NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT fk_stock_contract FOREIGN KEY (contract_id) REFERENCES contracts(id),
    CONSTRAINT fk_stock_lot FOREIGN KEY (lot_id) REFERENCES lots(id),
    CONSTRAINT fk_stock_type FOREIGN KEY (movement_type_id) REFERENCES movement_types(id),
    CONSTRAINT fk_stock_user FOREIGN KEY (responsible_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contract_id INT NULL,
    product_id INT NULL,
    lot_id INT NULL,
    type VARCHAR(80) NOT NULL,
    priority ENUM('Alta','Media','Baja') NOT NULL DEFAULT 'Media',
    title VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    suggestion TEXT NULL,
    status ENUM('Abierta','Resuelta') NOT NULL DEFAULT 'Abierta',
    generated_by_system TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    resolved_at DATETIME NULL,
    resolved_by_user_id INT NULL,
    CONSTRAINT fk_alerts_contract FOREIGN KEY (contract_id) REFERENCES contracts(id),
    CONSTRAINT fk_alerts_product FOREIGN KEY (product_id) REFERENCES products(id),
    CONSTRAINT fk_alerts_lot FOREIGN KEY (lot_id) REFERENCES lots(id),
    CONSTRAINT fk_alerts_user FOREIGN KEY (resolved_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE replenishment_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    contract_id INT NOT NULL,
    product_id INT NOT NULL,
    requested_by_user_id INT NOT NULL,
    priority ENUM('Alta','Media','Baja') NOT NULL DEFAULT 'Media',
    requested_quantity DECIMAL(12,2) NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('Pendiente','Aprobada','Rechazada') NOT NULL DEFAULT 'Pendiente',
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_requests_contract FOREIGN KEY (contract_id) REFERENCES contracts(id),
    CONSTRAINT fk_requests_product FOREIGN KEY (product_id) REFERENCES products(id),
    CONSTRAINT fk_requests_user FOREIGN KEY (requested_by_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
