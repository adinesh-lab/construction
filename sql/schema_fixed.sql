-- SQL schema for Smart Construction System (fixed copy)

CREATE DATABASE IF NOT EXISTS smart_construction CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE smart_construction;

-- users table (admin, builder, contractor, customer)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','builder','contractor','customer') NOT NULL DEFAULT 'customer',
  phone VARCHAR(50),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- enquiries
CREATE TABLE IF NOT EXISTS enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  email VARCHAR(150),
  phone VARCHAR(50),
  message TEXT,
  status VARCHAR(50) DEFAULT 'new',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- projects
CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  location VARCHAR(255),
  start_date DATE,
  end_date DATE,
  builder_id INT,
  contractor_id INT,
  progress INT DEFAULT 0,
  status VARCHAR(50) DEFAULT 'Ongoing',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (builder_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (contractor_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- project_updates (images, progress descriptions)
CREATE TABLE IF NOT EXISTS project_updates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  user_id INT,
  description TEXT,
  image_path VARCHAR(255),
  progress INT DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- consultations
CREATE TABLE IF NOT EXISTS consultations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  enquiry_id INT,
  date DATE,
  time TIME,
  status VARCHAR(50) DEFAULT 'pending',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (enquiry_id) REFERENCES enquiries(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data (projects and enquiries). Create an admin user via PHP or manually and set a password using password_hash.
INSERT INTO enquiries (name,email,phone,message,status) VALUES
('Ravi','ravi@example.com','0709001111','Interested in a 3BHK construction.','new'),
('Meena','meena@example.com','0709002222','Need consultation for interior design.','new');

INSERT INTO projects (name,location,start_date,end_date,progress,status) VALUES
('Sunrise Residency','Karamadai','2025-01-10','2025-12-31',25,'Ongoing'),
('Lakeview Villas','Coimbatore','2024-05-01','2025-05-01',72,'Ongoing'),
('Green Homes','Nehru Nagar','2023-03-01','2024-09-30',100,'Completed');

-- Note: to create an admin user, use a small PHP snippet to insert with password_hash(), e.g.:
-- <?php require 'inc/db.php'; $pw = password_hash('admin123', PASSWORD_DEFAULT); $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)')->execute(['Admin','admin@akbuilders.local',$pw,'admin']); ?>
