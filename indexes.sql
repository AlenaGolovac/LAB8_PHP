CREATE INDEX idx_students_group_grade
ON students (group_name, average_grade DESC, id ASC);