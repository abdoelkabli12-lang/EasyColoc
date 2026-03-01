-- Active: 1771940605233@@localhost@5432@easycoloc
INSERT INTO users (name, email, password) VALUES
('Alice Martin', 'alice.martin@example.com', '$2y$10$wH6K8Qy5k6z3YJp6qP1k5eFQKqZ8nQ5Yq6r5K9YpXl2VYj3Z7XH8e'),
('Youssef El Amrani', 'youssef.amrani@example.com', '$2y$10$wH6K8Qy5k6z3YJp6qP1k5eFQKqZ8nQ5Yq6r5K9YpXl2VYj3Z7XH8e'),
('Sara Benali', 'sara.benali@example.com', '$2y$10$wH6K8Qy5k6z3YJp6qP1k5eFQKqZ8nQ5Yq6r5K9YpXl2VYj3Z7XH8e'),
('John Doe', 'john.doe@example.com', '$2y$10$wH6K8Qy5k6z3YJp6qP1k5eFQKqZ8nQ5Yq6r5K9YpXl2VYj3Z7XH8e'),
('Fatima Zahra', 'fatima.zahra@example.com', '$2y$10$wH6K8Qy5k6z3YJp6qP1k5eFQKqZ8nQ5Yq6r5K9YpXl2VYj3Z7XH8e');


SELECT * FROM flatshares;
SELECT * FROM users;

SELECT * FROM invitations;

DELETE FROM "users" WHERE email = 'azarplay70@gmail.com';
