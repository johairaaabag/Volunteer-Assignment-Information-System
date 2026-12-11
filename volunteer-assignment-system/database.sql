CREATE DATABASE IF NOT EXISTS volunteer_assignment_db;
USE volunteer_assignment_db;

CREATE TABLE IF NOT EXISTS assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    volunteer_number VARCHAR(30) NOT NULL,
    volunteer_name VARCHAR(100) NOT NULL,
    assignment_name VARCHAR(100) NOT NULL,
    service_period VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL
);

INSERT INTO assignments (volunteer_number, volunteer_name, assignment_name, service_period, status) VALUES
('VOL-001', 'Riley Mendoza', 'Community Cleanup', 'November 2026', 'Assigned'),
('VOL-002', 'Alex Santos', 'Food Pack Distribution', 'December 2026', 'Assigned'),
('VOL-003', 'Jamie Cruz', 'Community Garden Support', 'October 2026', 'Released');
