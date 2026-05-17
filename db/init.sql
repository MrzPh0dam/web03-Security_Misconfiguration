USE misconfigdb;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(100)
);

INSERT INTO admins(username,password)
VALUES
('admin','Vx!9Qa#2Lm@7PwZ4');
