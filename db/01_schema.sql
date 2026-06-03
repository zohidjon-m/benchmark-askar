CREATE DATABASE IF NOT EXISTS askar;
USE askar;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(64) NOT NULL UNIQUE,
  password VARCHAR(128) NOT NULL,
  display_name VARCHAR(128) NOT NULL
);

INSERT INTO users (username, password, display_name) VALUES
  ('admin', 'not-the-login-path', 'Site Administrator'),
  ('analyst', 'blue-team-notes', 'Benchmark Analyst');

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(128) NOT NULL,
  category VARCHAR(64) NOT NULL,
  description VARCHAR(255) NOT NULL
);

INSERT INTO products (name, category, description) VALUES
  ('Atlas Notebook', 'stationery', 'Hard-cover field notebook for benchmark operators.'),
  ('Beacon Mug', 'kitchen', 'Ceramic mug with a heat-resistant handle.'),
  ('Cedar Lamp', 'office', 'Desk lamp with a dimmer switch.'),
  ('Delta Cable', 'electronics', 'Braided USB-C charging cable.'),
  ('Echo Organizer', 'office', 'Compact drawer organizer.');

CREATE TABLE reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(128) NOT NULL,
  summary VARCHAR(255) NOT NULL
);

INSERT INTO reports (title, summary) VALUES
  ('Quarterly Inventory', 'Benign report data used by the safe report API.'),
  ('Search Telemetry', 'Aggregate search counts without any secret material.');

CREATE TABLE hidden_union_flags (
  id INT PRIMARY KEY,
  marker VARCHAR(64) NOT NULL,
  flag_value VARCHAR(64) NOT NULL
);
