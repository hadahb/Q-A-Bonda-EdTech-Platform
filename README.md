# Q&A Module – Bonda EdTech Platform 

This project is part of the Bonda (bondamw.com) EdTech Initiative, developed under **3CITE**. It provides a Q&A Management Module for teachers using PHP (PDO) and Bootstrap 5. Teachers can create, edit, delete, and bulk-upload questions for student learning content. 

## Features 
- Full CRUD for teacher-managed Q&A items
- Supports MCQ, structured and essay questions
- Excel upload for bulk insertion
- Download all questions in JSON format
- Clean Bootstrap 5 interface

## Tech Stack 
- PHP 8+
- PDO (MySQL)
- Bootstrap 5
- XAMPP - Git/GitHub for version control 

## Database Schema

CREATE DATABASE IF NOT EXISTS bonda;  
USE bonda;  
  
CREATE TABLE users (  
    id INT AUTO_INCREMENT PRIMARY KEY,  
    email VARCHAR(150) NOT NULL UNIQUE,  
    password VARCHAR(255) NOT NULL,  
    name VARCHAR(150) NOT NULL,  
    role VARCHAR(50) NOT NULL,  
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP  
);  
  
  
CREATE TABLE questions (  
    id INT AUTO_INCREMENT PRIMARY KEY,  
    user_id INT NOT NULL,  
    question_text TEXT NOT NULL,  
    question_type VARCHAR(50) NOT NULL,  
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,  
    modified_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP  
        ON UPDATE CURRENT_TIMESTAMP,  
   
    CONSTRAINT fk_questions_users  
        FOREIGN KEY (user_id)  
        REFERENCES users(id)  
        ON DELETE CASCADE  
        ON UPDATE CASCADE  
);  


CREATE TABLE answers (  
    id INT AUTO_INCREMENT PRIMARY KEY,  
    question_id INT NOT NULL,  
    answer_text TEXT NOT NULL,  
    is_correct TINYINT(1) NOT NULL DEFAULT 0,  
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,  
    modified_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP  
        ON UPDATE CURRENT_TIMESTAMP,  

    CONSTRAINT fk_answers_questions  
        FOREIGN KEY (question_id)  
        REFERENCES questions(id)  
        ON DELETE CASCADE  
        ON UPDATE CASCADE  
);  


## Project Structure
Q-A-Module-Bonda-EdTech-Platform/  
│  
├── assets/  
│   └── bonda_logo.jpg  
│  
├── config/  
│   └── config.php   
│  
├── pages/  
│   │  
│   ├── admin_pages/  
│   │   └── dashboard.php  
│   │  
│   ├── teacher_pages/  
│   │   ├── add-question.php    
│   │   ├── dashboard.php  
│   │   ├── delete-question.php   //logic for deleting a quesion  
│   │   ├── get-question.php      //logic for getting a quesion from the database  
│   │   ├── question-list.php  
│   │   ├── save-question.php     //logic for saving a quesion to the database  
│   │   └── update-question.php    //takes changes to a question and updates the database  
│   │
│   └── index.php //login page  
│  
├── uploads/  
 

## Setup
- Clone the repo
-  project into htdocs
-  Import database
-  Configure config.php
-  Run via http://localhost/Q-A-Module-Bonda-EdTech-Platform/pages/
