CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE مشاريع (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE موظفين (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  role ENUM('employee', 'manager') NOT NULL DEFAULT 'employee',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE المهام (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE users_permissions (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  permission VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE مشاريع_موظفين (
  id INT AUTO_INCREMENT,
  project_id INT NOT NULL,
  employee_id INT NOT NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (project_id) REFERENCES مشاريع(id),
  FOREIGN KEY (employee_id) REFERENCES موظفين(id)
);

CREATE TABLE مشاريع_مهام (
  id INT AUTO_INCREMENT,
  project_id INT NOT NULL,
  task_id INT NOT NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (project_id) REFERENCES مشاريع(id),
  FOREIGN KEY (task_id) REFERENCES المهام(id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO مشاريع (name, description) VALUES
('مشروع 1', 'وصف مشروع 1'),
('مشروع 2', 'وصف مشروع 2');

INSERT INTO موظفين (name, email, role) VALUES
('موظف 1', 'موظف1@example.com', 'employee'),
('موظف 2', 'موظف2@example.com', 'manager');

INSERT INTO المهام (name, description) VALUES
('المهمة 1', 'وصف المهمة 1'),
('المهمة 2', 'وصف المهمة 2');

INSERT INTO users_permissions (user_id, permission) VALUES
(1, 'create_project'),
(1, 'create_employee'),
(1, 'create_task'),
(1, 'index'),
(1, 'list_projects'),
(1, 'list_tasks');

INSERT INTO مشاريع_موظفين (project_id, employee_id) VALUES
(1, 1),
(1, 2),
(2, 1);

INSERT INTO مشاريع_مهام (project_id, task_id) VALUES
(1, 1),
(1, 2),
(2, 1);