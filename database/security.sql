-- Run once as schema owner in a dedicated academy database.
BEGIN;
REVOKE CREATE ON SCHEMA public FROM PUBLIC;
CREATE ROLE elara_web NOLOGIN;
REVOKE ALL ON FUNCTION public.confirm_application(bigint) FROM PUBLIC;
REVOKE ALL ON public.sessions, public.applications, public.schedule FROM PUBLIC, elara_web;
GRANT USAGE ON SCHEMA public TO elara_web;
GRANT SELECT ON public.schedule TO elara_web;

ALTER TABLE public.applications ADD CONSTRAINT valid_application CHECK (
 length(trim(fullname)) BETWEEN 2 AND 100 AND phone ~ '^[+0-9 ().-]+$'
 AND length(regexp_replace(phone,'[^0-9]','','g')) BETWEEN 7 AND 15
 AND email ~ '^[^[:space:]@]+@[^[:space:]@]+$'
);
CREATE TABLE public.attempts (
 visitor char(64) NOT NULL, bucket bigint NOT NULL, hits int NOT NULL,
 PRIMARY KEY(visitor,bucket)
);
REVOKE ALL ON public.attempts FROM PUBLIC, elara_web;
CREATE FUNCTION public.request_seat(
 visitor_hash text, wanted int, course_id int, person text,
 tel text, mail text, skill smallint, note text
) RETURNS integer LANGUAGE plpgsql SECURITY DEFINER
SET search_path = pg_catalog, pg_temp AS $$
DECLARE period bigint := floor(extract(epoch FROM clock_timestamp())/600);
        total integer;
BEGIN
 IF visitor_hash IS NULL OR visitor_hash !~ '^[a-f0-9]{64}$' THEN RETURN 422; END IF;
 INSERT INTO public.attempts AS a VALUES(visitor_hash,period,1)
 ON CONFLICT(visitor,bucket) DO UPDATE SET hits=least(7,a.hits+1) RETURNING hits INTO total;
 IF total > 6 THEN RETURN 429; END IF;
 IF random()<0.05 THEN DELETE FROM public.attempts WHERE bucket < period-1; END IF;
 PERFORM 1 FROM public.sessions WHERE id=wanted AND course=course_id FOR UPDATE;
 IF NOT FOUND THEN RETURN 422; END IF;
 INSERT INTO public.applications(slot,fullname,phone,email,experience,message)
 SELECT id,person,tel,mail,skill,note FROM public.schedule
 WHERE id=wanted AND remaining>0 AND date>=CURRENT_DATE
 ON CONFLICT DO NOTHING;
 IF NOT FOUND THEN RETURN 409; END IF;
 RETURN 201;
END $$;
REVOKE ALL ON FUNCTION public.request_seat(text,int,int,text,text,text,smallint,text) FROM PUBLIC;
GRANT EXECUTE ON FUNCTION public.request_seat(text,int,int,text,text,text,smallint,text) TO elara_web;
COMMIT;
