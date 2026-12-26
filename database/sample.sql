-- DEMO ONLY, fictional availability
INSERT INTO sessions(course,starts,capacity)
SELECT i, (date_trunc('month',CURRENT_DATE)+n*interval '1 month')::date+2+(i-1)*4,
 CASE WHEN i=6 OR (i=4 AND n=1) THEN 1 ELSE 5 END
FROM generate_series(1,5)n CROSS JOIN generate_series(1,6)i;
INSERT INTO applications(slot,fullname,phone,email,experience,status)
SELECT min(id),'Demo Student','000000000','demo@example.invalid',2,'confirmed' FROM sessions WHERE course=4;
