INSERT INTO students (name, group_name, average_grade)
WITH digits AS (
    SELECT 0 AS d UNION ALL SELECT 1
    UNION ALL SELECT 2 UNION ALL SELECT 3
    UNION ALL SELECT 4 UNION ALL SELECT 5
    UNION ALL SELECT 6 UNION ALL SELECT 7
    UNION ALL SELECT 8 UNION ALL SELECT 9
)
SELECT
    CONCAT('Test Student ', n),
    CONCAT('BENCH-', LPAD(MOD(n, 100), 3, '0')),
    60 + MOD(n, 4001) / 100
FROM (
    SELECT
        a.d * 1000 + b.d * 100 + c.d * 10 + d.d + 1 AS n
    FROM digits a
    CROSS JOIN digits b
    CROSS JOIN digits c
    CROSS JOIN digits d
) AS numbers;