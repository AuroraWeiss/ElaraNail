CREATE TABLE sessions (
 id serial PRIMARY KEY, course integer NOT NULL CHECK(course>0),
 starts date NOT NULL, capacity integer NOT NULL CHECK(capacity>0),
 UNIQUE(course,starts)
);
CREATE TABLE applications (
 id bigserial PRIMARY KEY, slot integer NOT NULL REFERENCES sessions(id),
 fullname varchar(100) NOT NULL, phone varchar(30) NOT NULL, email varchar(180) NOT NULL,
 experience smallint NOT NULL CHECK(experience BETWEEN 0 AND 2), message varchar(1500) NOT NULL DEFAULT '',
 consent_at timestamptz NOT NULL DEFAULT now(),
 status text NOT NULL DEFAULT 'pending' CHECK(status in ('pending','confirmed','cancelled'))
);
CREATE UNIQUE INDEX one_email ON applications(slot,lower(email)) WHERE status <> 'cancelled';
CREATE UNIQUE INDEX one_phone ON applications(slot,regexp_replace(phone,'[^0-9]','','g')) WHERE status <> 'cancelled';
CREATE VIEW schedule AS SELECT s.id,s.course,s.starts AS date,
 s.capacity-count(a.id)::int AS remaining FROM sessions s
 LEFT JOIN applications a ON s.id=a.slot AND a.status='confirmed' GROUP BY s.id;
CREATE FUNCTION confirm_application(app bigint) RETURNS void LANGUAGE plpgsql AS $$
DECLARE sid integer;
BEGIN
 SELECT slot INTO STRICT sid FROM applications WHERE id=app AND status='pending' FOR UPDATE;
 PERFORM 1 FROM sessions WHERE id=sid FOR UPDATE;
 IF NOT EXISTS(SELECT FROM schedule WHERE id=sid AND remaining>0 AND date>=CURRENT_DATE)
 THEN RAISE EXCEPTION 'Unavailable'; END IF;
 UPDATE applications SET status='confirmed' WHERE id=app;
END $$;
