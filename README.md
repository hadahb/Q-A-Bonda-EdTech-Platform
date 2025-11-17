# Q&A Module – Bonda EdTech Platform 

This project is part of the Bonda (bondamw.com) EdTech Initiative, developed under **3CITE**. It provides a Q&A Management Module for teachers using PHP (PDO) and Bootstrap 5. Teachers can create, edit, delete, and bulk-upload questions for student learning content. 

## Features 
- Full CRUD for teacher-managed Q&A items
- Supports MCQ, structured and essay questions
- Excel upload for bulk insertion
- Download all questions in JSON format
- Clean Bootstrap 5 interface

## Tech Stack - PHP 8+ - PDO (MySQL)
- Bootstrap 5 - PhpSpreadsheet
- XAMPP - Git/GitHub for version control ## Database Schema

## Database Schema
sql  
CREATE TABLE questions (  
  id INT AUTO_INCREMENT PRIMARY KEY,  
  question_text TEXT NOT NULL,  
  question_type ENUM('mcq','structured','essay') NOT NULL,  
  options_json TEXT NULL,  
  answer_text TEXT,  
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP  
);

## Project Structure
bonda_qna/  
├── index.php  
├── config.php  
├── /pages  
├── /assets  
└── /uploads  

## Setup
- Clone the repo
-  project into htdocs
-  Import database
-  Configure config.php
-  Run via http://localhost/bonda_qna/
