-- Database Schema for TOPSIS Smartphone Selection
-- Based on research paper: Lucky Cell Ciracas

-- Table: Criteria
CREATE TABLE IF NOT EXISTS criteria (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(10) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    weight DECIMAL(10,4) NOT NULL,
    type VARCHAR(10) NOT NULL CHECK(type IN ('benefit', 'cost')),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table: Alternatives (Smartphones)
CREATE TABLE IF NOT EXISTS alternatives (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(10) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table: Ratings (values for each alternative-criteria pair)
CREATE TABLE IF NOT EXISTS ratings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    alternative_id INTEGER NOT NULL,
    criteria_id INTEGER NOT NULL,
    value DECIMAL(10,4) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (alternative_id) REFERENCES alternatives(id) ON DELETE CASCADE,
    FOREIGN KEY (criteria_id) REFERENCES criteria(id) ON DELETE CASCADE,
    UNIQUE(alternative_id, criteria_id)
);

-- Table: Calculation Results
CREATE TABLE IF NOT EXISTS calculation_results (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    alternative_id INTEGER NOT NULL,
    positive_distance DECIMAL(10,6),
    negative_distance DECIMAL(10,6),
    preference_value DECIMAL(10,6),
    ranking INTEGER,
    calculation_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (alternative_id) REFERENCES alternatives(id) ON DELETE CASCADE
);

-- Insert Default Criteria from the research paper
INSERT OR IGNORE INTO criteria (code, name, weight, type) VALUES
('C1', 'Harga HP', 4, 'cost'),
('C2', 'RAM HP', 2, 'benefit'),
('C3', 'Memori HP', 4, 'benefit'),
('C4', 'Processor HP', 3, 'benefit'),
('C5', 'Kamera HP', 3, 'benefit');

-- Insert Default Alternatives (Smartphones) from the research paper
INSERT OR IGNORE INTO alternatives (code, name, description) VALUES
('A1', 'Oppo Reno 12 5G', 'Smartphone Oppo Reno 12 5G'),
('A2', 'Oppo A3 Pro 5G', 'Smartphone Oppo A3 Pro 5G'),
('A3', 'Vivo V30E', 'Smartphone Vivo V30E'),
('A4', 'Vivo Y28', 'Smartphone Vivo Y28'),
('A5', 'Xiaomi Poco M6', 'Smartphone Xiaomi Poco M6'),
('A6', 'Xiaomi Redmi 13', 'Smartphone Xiaomi Redmi 13'),
('A7', 'Redmi A3', 'Smartphone Redmi A3'),
('A8', 'Realme C65 NFC', 'Smartphone Realme C65 NFC'),
('A9', 'Samsung Galaxy A25 5G', 'Smartphone Samsung Galaxy A25 5G'),
('A10', 'Samsung Galaxy A35 5G', 'Smartphone Samsung Galaxy A35 5G'),
('A11', 'Tecno Spark 20C', 'Smartphone Tecno Spark 20C'),
('A12', 'Galaxy A05', 'Smartphone Galaxy A05'),
('A13', 'iPhone 12', 'Smartphone iPhone 12'),
('A14', 'iPhone 13', 'Smartphone iPhone 13'),
('A15', 'Infinix Note 40S', 'Smartphone Infinix Note 40S');

-- Insert Default Ratings from the research paper (Table 4)
-- Values: C1 (Harga), C2 (RAM), C3 (Memori), C4 (Processor), C5 (Kamera)
INSERT OR IGNORE INTO ratings (alternative_id, criteria_id, value) VALUES
-- A1: Oppo Reno 12 5G (1,5,5,3,5)
(1, 1, 1), (1, 2, 5), (1, 3, 5), (1, 4, 3), (1, 5, 5),
-- A2: Oppo A3 Pro 5G (3,4,5,3,1)
(2, 1, 3), (2, 2, 4), (2, 3, 5), (2, 4, 3), (2, 5, 1),
-- A3: Vivo V30E (2,4,4,4,5)
(3, 1, 2), (3, 2, 4), (3, 3, 4), (3, 4, 4), (3, 5, 5),
-- A4: Vivo Y28 (4,3,4,3,1)
(4, 1, 4), (4, 2, 3), (4, 3, 4), (4, 4, 3), (4, 5, 1),
-- A5: Xiaomi Poco M6 (4,4,5,3,5)
(5, 1, 4), (5, 2, 4), (5, 3, 5), (5, 4, 3), (5, 5, 5),
-- A6: Xiaomi Redmi 13 (4,4,5,3,3)
(6, 1, 4), (6, 2, 4), (6, 3, 5), (6, 4, 3), (6, 5, 3),
-- A7: Redmi A3 (4,2,4,3,1)
(7, 1, 4), (7, 2, 2), (7, 3, 4), (7, 4, 3), (7, 5, 1),
-- A8: Realme C65 NFC (4,4,4,3,1)
(8, 1, 4), (8, 2, 4), (8, 3, 4), (8, 4, 3), (8, 5, 1),
-- A9: Samsung Galaxy A25 5G (3,4,4,2,3)
(9, 1, 3), (9, 2, 4), (9, 3, 4), (9, 4, 2), (9, 5, 3),
-- A10: Samsung Galaxy A35 5G (2,4,5,2,3)
(10, 1, 2), (10, 2, 4), (10, 3, 5), (10, 4, 2), (10, 5, 3),
-- A11: Tecno Spark 20C (4,2,4,3,1)
(11, 1, 4), (11, 2, 2), (11, 3, 4), (11, 4, 3), (11, 5, 1),
-- A12: Galaxy A05 (4,2,3,3,1)
(12, 1, 4), (12, 2, 2), (12, 3, 3), (12, 4, 3), (12, 5, 1),
-- A13: iPhone 12 (1,2,4,5,3)
(13, 1, 1), (13, 2, 2), (13, 3, 4), (13, 4, 5), (13, 5, 3),
-- A14: iPhone 13 (1,2,4,5,3)
(14, 1, 1), (14, 2, 2), (14, 3, 4), (14, 4, 5), (14, 5, 3),
-- A15: Infinix Note 40S (5,4,5,3,5)
(15, 1, 5), (15, 2, 4), (15, 3, 5), (15, 4, 3), (15, 5, 5);

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_ratings_alternative ON ratings(alternative_id);
CREATE INDEX IF NOT EXISTS idx_ratings_criteria ON ratings(criteria_id);
CREATE INDEX IF NOT EXISTS idx_calculation_results_ranking ON calculation_results(ranking);
