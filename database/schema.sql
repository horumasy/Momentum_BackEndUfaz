SET NAMES utf8mb4;

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS tasks_tags;

DROP TABLE IF EXISTS tasks;

DROP TABLE IF EXISTS tags;

DROP TABLE IF EXISTS priorities;

DROP TABLE IF EXISTS statuses;

DROP TABLE IF EXISTS categories;

DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users(userID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,username VARCHAR(50) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,passwordHash VARCHAR(255) NOT NULL,createdAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories(categoryID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,categoryTitle VARCHAR(50) NOT NULL UNIQUE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE priorities(priorityID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,priorityTitle VARCHAR(30) NOT NULL UNIQUE,sortOrder TINYINT UNSIGNED NOT NULL UNIQUE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE statuses(statusID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,statusTitle VARCHAR(30) NOT NULL UNIQUE,sortOrder TINYINT UNSIGNED NOT NULL UNIQUE,isCompleted TINYINT(1) NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tags(tagID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,tagTitle VARCHAR(40) NOT NULL UNIQUE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tasks(taskID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,userID INT UNSIGNED NOT NULL,taskTitle VARCHAR(120) NOT NULL,taskDescription TEXT NULL,startDate DATE NOT NULL,dueDate DATE NULL,categoryID INT UNSIGNED NOT NULL,statusID INT UNSIGNED NOT NULL,priorityID INT UNSIGNED NOT NULL,progressPercent TINYINT UNSIGNED NOT NULL DEFAULT 0,completedAt DATETIME NULL,isArchived TINYINT(1) NOT NULL DEFAULT 0,createdAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,updatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,CONSTRAINT chk_progress CHECK(progressPercent BETWEEN 0 AND 100),CONSTRAINT fk_task_user FOREIGN KEY(userID) REFERENCES users(userID) ON DELETE CASCADE,CONSTRAINT fk_task_category FOREIGN KEY(categoryID) REFERENCES categories(categoryID),CONSTRAINT fk_task_status FOREIGN KEY(statusID) REFERENCES statuses(statusID),CONSTRAINT fk_task_priority FOREIGN KEY(priorityID) REFERENCES priorities(priorityID),INDEX idx_user_tasks(userID),INDEX idx_task_due(dueDate),INDEX idx_user_completed_at(userID,completedAt)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tasks_tags(taskID INT UNSIGNED NOT NULL,tagID INT UNSIGNED NOT NULL,PRIMARY KEY(taskID,tagID),FOREIGN KEY(taskID) REFERENCES tasks(taskID) ON DELETE CASCADE,FOREIGN KEY(tagID) REFERENCES tags(tagID) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users(userID,username,email,passwordHash) VALUES(1,'Sample User','sample@taskflow.local','$2y$10$abcdefghijklmnopqrstuu7l9jQ3R5FqgXj2Q1k0qk5o2J8K2m');

INSERT INTO categories(categoryTitle) VALUES('Studies'),('Work'),('Personal'),('Home'),('Health'),('Hobbies');

INSERT INTO priorities(priorityTitle,sortOrder) VALUES('Urgent',1),('High',2),('Medium',3),('Low',4);

INSERT INTO statuses(statusTitle,sortOrder,isCompleted) VALUES('Pending',1,0),('In Progress',2,0),('Completed',3,1),('Cancelled',4,0);

INSERT INTO tags(tagTitle) VALUES('exam'),('important'),('university'),('project'),('deadline'),('personal'),('meeting'),('research'),('errand'),('follow-up');

INSERT INTO tasks(userID,taskTitle,taskDescription,startDate,dueDate,categoryID,statusID,priorityID,progressPercent) VALUES
(1,'Finish Database Homework','Complete ER diagram and SQL queries.','2026-12-20','2026-12-28',1,2,1,55),
(1,'Morning Workout','Cardio and stretching exercises.','2026-12-21','2026-12-25',5,1,3,0),
(1,'Clean Bedroom','Organise desk and clean the room.','2026-12-19','2026-12-23',4,3,4,100),
(1,'Java Project','Work on game development project.','2026-12-18','2026-12-30',2,2,2,40),
(1,'Read a Book','Read 50 pages of a novel.','2026-12-22','2026-12-29',6,1,4,10),
(1,'Dentist Appointment','Annual checkup.','2026-12-22','2026-12-27',5,1,2,0),
(1,'Math Revision','Prepare for linear algebra exam.','2026-12-20','2026-12-26',1,2,1,65),
(1,'Buy Groceries','Buy vegetables and fruits.','2026-12-23','2026-12-24',4,1,3,0);

UPDATE tasks SET completedAt=CURDATE() WHERE taskID=3 AND statusID=3;

INSERT INTO tasks_tags(taskID,tagID) VALUES(1,2),(1,3),(1,4),(1,5),(2,6),(3,6),(4,4),(4,7),(5,6),(6,6),(7,1),(7,3),(8,9);
