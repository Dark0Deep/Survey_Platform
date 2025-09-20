-- Create database
CREATE DATABASE IF NOT EXISTS online_survey;
USE online_survey;

-- Users table (for both admin and regular users; role column)
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Surveys
CREATE TABLE surveys (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  created_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Questions (each question belongs to a survey)
CREATE TABLE questions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  survey_id INT NOT NULL,
  question_text TEXT NOT NULL,
  qtype ENUM('radio','checkbox','text') DEFAULT 'radio',
  required TINYINT(1) DEFAULT 1,
  FOREIGN KEY (survey_id) REFERENCES surveys(id) ON DELETE CASCADE
);

-- Options for radio/checkbox questions
CREATE TABLE options (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question_id INT NOT NULL,
  option_text VARCHAR(255) NOT NULL,
  FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);

-- Responses (one row per submission)
CREATE TABLE responses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  survey_id INT NOT NULL,
  user_id INT DEFAULT NULL,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (survey_id) REFERENCES surveys(id) ON DELETE CASCADE
);

-- Individual answers (link to response + question)
CREATE TABLE answers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  response_id INT NOT NULL,
  question_id INT NOT NULL,
  answer_text TEXT,
  FOREIGN KEY (response_id) REFERENCES responses(id) ON DELETE CASCADE,
  FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);

-- Sample admin user
INSERT INTO users (name, email, password, role) VALUES
('Admin','admin@example.com','Admin@123','admin');

-- Sample regular user (optional)
INSERT INTO users (name, email, password, role) VALUES
('Demo User','user1@example.com','user123','user');

-- Sample survey + questions + options
INSERT INTO surveys (title, description, created_by) VALUES
('Customer Satisfaction Survey', 'Tell us how you feel about our services.', 1);

-- Suppose survey id = 1
INSERT INTO questions (survey_id, question_text, qtype, required) VALUES
(1, 'How satisfied are you with our service?', 'radio', 1),
(1, 'Which features did you use? (select all that apply)', 'checkbox', 0),
(1, 'Any suggestions for improvement?', 'text', 0);

-- Insert options for Q1 (id will be 1)
INSERT INTO options (question_id, option_text) VALUES
(1, 'Very Satisfied'),
(1, 'Satisfied'),
(1, 'Neutral'),
(1, 'Dissatisfied'),
(1, 'Very Dissatisfied');

-- Options for Q2 (id will be 2)
INSERT INTO options (question_id, option_text) VALUES
(2, 'Feature A'),
(2, 'Feature B'),
(2, 'Feature C'),
(2, 'Feature D');
