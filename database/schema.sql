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

CREATE TABLE مستحضرات (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE الموردين (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE المبيعات (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE المخزون (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE المستحضرات_الموردين (
  id INT AUTO_INCREMENT,
  مستحضرات_id INT NOT NULL,
  الموردين_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (مستحضرات_id),
  KEY (الموردين_id),
  CONSTRAINT fk_مستحضرات_الموردين مستحضرات_id FOREIGN KEY (مستحضرات_id) REFERENCES مستحضرات (id),
  CONSTRAINT fk_الموردين_المستحضرات_الموردين الموردين_id FOREIGN KEY (الموردين_id) REFERENCES الموردين (id)
);

CREATE TABLE المستحضرات_المبيعات (
  id INT AUTO_INCREMENT,
  مستحضرات_id INT NOT NULL,
  المبيعات_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (مستحضرات_id),
  KEY (المبيعات_id),
  CONSTRAINT fk_مستحضرات_المبيعات مستحضرات_id FOREIGN KEY (مستحضرات_id) REFERENCES مستحضرات (id),
  CONSTRAINT fk_المبيعات_المستحضرات_المبيعات المبيعات_id FOREIGN KEY (المبيعات_id) REFERENCES المبيعات (id)
);

CREATE TABLE المستحضرات_المخزون (
  id INT AUTO_INCREMENT,
  مستحضرات_id INT NOT NULL,
  المخزون_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (مستحضرات_id),
  KEY (المخزون_id),
  CONSTRAINT fk_مستحضرات_المخزون مستحضرات_id FOREIGN KEY (مستحضرات_id) REFERENCES مستحضرات (id),
  CONSTRAINT fk_المخزون_المستحضرات_المخزون المخزون_id FOREIGN KEY (المخزون_id) REFERENCES المخزون (id)
);

CREATE TABLE الموردين_المبيعات (
  id INT AUTO_INCREMENT,
  الموردين_id INT NOT NULL,
  المبيعات_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (الموردين_id),
  KEY (المبيعات_id),
  CONSTRAINT fk_الموردين_المبيعات الموردين_id FOREIGN KEY (الموردين_id) REFERENCES الموردين (id),
  CONSTRAINT fk_المبيعات_الموردين_المبيعات المبيعات_id FOREIGN KEY (المبيعات_id) REFERENCES المبيعات (id)
);

CREATE TABLE الموردين_المخزون (
  id INT AUTO_INCREMENT,
  الموردين_id INT NOT NULL,
  المخزون_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (الموردين_id),
  KEY (المخزون_id),
  CONSTRAINT fk_الموردين_المخزون الموردين_id FOREIGN KEY (الموردين_id) REFERENCES الموردين (id),
  CONSTRAINT fk_المخزون_الموردين_المخزون المخزون_id FOREIGN KEY (المخزون_id) REFERENCES المخزون (id)
);

CREATE TABLE المبيعات_المخزون (
  id INT AUTO_INCREMENT,
  المبيعات_id INT NOT NULL,
  المخزون_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (المبيعات_id),
  KEY (المخزون_id),
  CONSTRAINT fk_المبيعات_المخزون المبيعات_id FOREIGN KEY (المبيعات_id) REFERENCES المبيعات (id),
  CONSTRAINT fk_المخزون_المبيعات_المخزون المخزون_id FOREIGN KEY (المخزون_id) REFERENCES المخزون (id)
);

INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO مستحضرات (name, description) VALUES ('Aspirin', 'Pain reliever');
INSERT INTO مستحضرات (name, description) VALUES ('Ibuprofen', 'Pain reliever');
INSERT INTO مستحضرات (name, description) VALUES ('Paracetamol', 'Pain reliever');

INSERT INTO الموردين (name, description) VALUES ('Company A', 'Pharmaceutical company');
INSERT INTO الموردين (name, description) VALUES ('Company B', 'Pharmaceutical company');
INSERT INTO الموردين (name, description) VALUES ('Company C', 'Pharmaceutical company');

INSERT INTO المبيعات (name, description) VALUES ('Sale 1', 'Sale description');
INSERT INTO المبيعات (name, description) VALUES ('Sale 2', 'Sale description');
INSERT INTO المبيعات (name, description) VALUES ('Sale 3', 'Sale description');

INSERT INTO المخزون (name, description) VALUES ('Stock 1', 'Stock description');
INSERT INTO المخزون (name, description) VALUES ('Stock 2', 'Stock description');
INSERT INTO المخزون (name, description) VALUES ('Stock 3', 'Stock description');