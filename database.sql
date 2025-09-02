CREATE TABLE IF NOT EXISTS people (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  matric_no VARCHAR(50) NOT NULL UNIQUE,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  department VARCHAR(120) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO people (matric_no, first_name, last_name, email, department) VALUES
('CSC/23/001', 'Victor', 'Lovelace', 'paul@gmail.com',  'Computer Science'),
('21/CSC/23', 'peter', 'praise', 'praise@gmail.com',  'Computer Science');
