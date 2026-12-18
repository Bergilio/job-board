DROP TABLE IF EXISTS
    users, blocked_users, unblock_request, password_reset_tokens, sessions, job_seeker, employer, administrator, skill, job_posting, application, interview,
    experience, education, job_seeker_skill, job_search, report, configuration, notification,
    notification_job_expiring, notification_application_status, notification_application_received,
    notification_job_match, actions, report_action, job_posting_skill, saved_job, blocked_users
CASCADE;

-- DROP TYPES IF THEY EXIST
DROP TYPE IF EXISTS skill_level CASCADE;
DROP TYPE IF EXISTS job_type CASCADE;
DROP TYPE IF EXISTS job_posting_status CASCADE;
DROP TYPE IF EXISTS application_status CASCADE;
DROP TYPE IF EXISTS report_status CASCADE;
DROP TYPE IF EXISTS user_role CASCADE;
DROP TYPE IF EXISTS interview_status CASCADE;
DROP TYPE IF EXISTS work_mode CASCADE;
DROP TYPE IF EXISTS experience_level CASCADE;
DROP TYPE IF EXISTS unblock_request_status CASCADE;

DROP FUNCTION IF EXISTS job_posting_search_update CASCADE;
DROP FUNCTION IF EXISTS user_search_update CASCADE;
DROP FUNCTION IF EXISTS employer_search_update CASCADE;
DROP FUNCTION IF EXISTS employer_search_update_func CASCADE;
DROP FUNCTION IF EXISTS check_user_role_subtype CASCADE;



CREATE TYPE skill_level AS ENUM('Beginner', 'Intermediate', 'Advanced', 'Expert');
CREATE TYPE job_type AS ENUM('Full-time', 'Part-time', 'Internship', 'One-off', 'Contract');
CREATE TYPE job_posting_status AS ENUM('Open', 'Closed', 'Expired', 'Draft', 'Removed');
CREATE TYPE application_status AS ENUM('Pending', 'Under Review', 'Interview Scheduled', 'Accepted', 'Rejected', 'Withdrawn');
CREATE TYPE report_status AS ENUM ('Pending', 'Reviewed', 'Resolved', 'Dismissed');
CREATE TYPE user_role AS ENUM('JobSeeker', 'Employer', 'Administrator');
CREATE TYPE interview_status AS ENUM ('Scheduled', 'Completed', 'Cancelled', 'Rescheduled');
CREATE TYPE work_mode AS ENUM ('Remote', 'Hybrid', 'On-site');
CREATE TYPE experience_level AS ENUM ('Entry', 'Junior', 'Mid', 'Senior', 'Lead');
CREATE TYPE unblock_request_status AS ENUM ('Pending', 'Approved', 'Denied');

CREATE TABLE users (
    user_id SERIAL PRIMARY KEY,
    username TEXT UNIQUE NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    name TEXT,
    role user_role NOT NULL,
    picture TEXT,
    bio TEXT,
    contact TEXT,
    remember_token TEXT,
    created_at DATE DEFAULT CURRENT_DATE
);

CREATE TABLE blocked_users(
    blocked_id SERIAL PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(user_id) ON DELETE CASCADE,
    reason TEXT,
    blocked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(user_id)
);

CREATE INDEX idx_blocked_users_user_id ON blocked_users(user_id);

CREATE TABLE unblock_request(
    request_id SERIAL PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(user_id) ON DELETE CASCADE,
    reason TEXT NOT NULL,
    status unblock_request_status NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    reviewed_by INT REFERENCES users(user_id) ON DELETE SET NULL
);

CREATE INDEX idx_unblock_request_user_id ON unblock_request(user_id);
CREATE INDEX idx_unblock_request_status ON unblock_request(status);

CREATE TABLE password_reset_tokens(
    email TEXT PRIMARY KEY,
    token TEXT NOT NULL,
    created_at TIMESTAMP NULL
);

CREATE TABLE sessions(
    id TEXT PRIMARY KEY,
    user_id INT NULL REFERENCES users(user_id) ON DELETE CASCADE,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload TEXT NOT NULL,
    last_Activity INT NOT NULL
);

CREATE INDEX idx_sessions_user_id ON sessions(user_id);
CREATE INDEX idx_last_activity ON sessions(last_Activity);

CREATE TABLE job_seeker(
    user_id INT PRIMARY KEY REFERENCES users(user_id) ON DELETE CASCADE,
    resume TEXT,
    open_to_work BOOLEAN NOT NULL
);

CREATE TABLE employer(
    user_id INT PRIMARY KEY REFERENCES users(user_id) ON DELETE CASCADE,
    company_name TEXT NOT NULL,
    founded_date DATE,
    website TEXT,
    industry TEXT
);

CREATE TABLE administrator(
    user_id INT PRIMARY KEY REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE skill(
    skill_id SERIAL PRIMARY KEY,
    name TEXT UNIQUE NOT NULL,
    level skill_level NOT NULL
);

CREATE TABLE job_posting(
    posting_id SERIAL PRIMARY KEY,
    employer_id INT NOT NULL REFERENCES employer(user_id) ON DELETE CASCADE,
    title TEXT NOT NULL,
    description TEXT NOT NULL,
    posted_at DATE NOT NULL DEFAULT CURRENT_DATE,
    location TEXT,
    work_mode work_mode,
    job_type job_type,
    level experience_level,
    salary_min NUMERIC CHECK (salary_min >= 0),
    salary_max NUMERIC CHECK (salary_max >= 0),
    status job_posting_status NOT NULL DEFAULT 'Open',
    application_deadline DATE NOT NULL,
    search_vector tsvector,
    CHECK (application_deadline > posted_at),
    CHECK (salary_max >= salary_min)
);

CREATE INDEX idx_job_posting_search ON job_posting USING gin(search_vector);

CREATE TABLE application(
    application_id SERIAL PRIMARY KEY,
    posting_id INT NOT NULL REFERENCES job_posting(posting_id) ON DELETE CASCADE,
    job_seeker_id INT NOT NULL REFERENCES job_seeker(user_id) ON DELETE CASCADE,
    applied_at DATE NOT NULL DEFAULT CURRENT_DATE,
    cover_text TEXT,
    status application_status NOT NULL,
    UNIQUE(posting_id, job_seeker_id)
);

CREATE TABLE interview(
    interview_id SERIAL PRIMARY KEY,
    application_id INT NOT NULL REFERENCES application(application_id) ON DELETE CASCADE,
    scheduled_at TIMESTAMP,
    location TEXT,
    status interview_status,
    CHECK (scheduled_at IS NULL OR scheduled_at >= CURRENT_TIMESTAMP)
);

CREATE TABLE experience(
    exp_id SERIAL PRIMARY KEY,
    job_seeker_id INT NOT NULL REFERENCES job_seeker(user_id) ON DELETE CASCADE,
    company TEXT,
    position TEXT,
    start_date DATE NOT NULL,
    end_date DATE,
    summary TEXT,
    CHECK (end_date IS NULL OR end_date >= start_date)
);

CREATE TABLE education(
    edu_id SERIAL PRIMARY KEY,
    job_seeker_id INT NOT NULL REFERENCES job_seeker(user_id) ON DELETE CASCADE,
    institution TEXT,
    degree TEXT,
    graduation_year INT,
    CHECK(graduation_year >= 1900 AND graduation_year <= EXTRACT(YEAR FROM CURRENT_DATE) + 10)
);

CREATE TABLE job_seeker_skill(
    job_seeker_id INT REFERENCES job_seeker(user_id) ON DELETE CASCADE,
    skill_id INT REFERENCES skill(skill_id) ON DELETE CASCADE,
    PRIMARY KEY (job_seeker_id, skill_id)
);

CREATE TABLE job_posting_skill(
    posting_id INT REFERENCES job_posting(posting_id) ON DELETE CASCADE,
    skill_id INT REFERENCES skill(skill_id) ON DELETE CASCADE,
    PRIMARY KEY (posting_id, skill_id)
);

CREATE TABLE saved_job(
    user_id INT NOT NULL REFERENCES users(user_id) ON DELETE CASCADE,
    posting_id INT NOT NULL REFERENCES job_posting(posting_id) ON DELETE CASCADE,
    saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, posting_id)
);

CREATE TABLE job_search(
    search_id SERIAL PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(user_id) ON DELETE CASCADE,
    search_text TEXT,
    created_at DATE NOT NULL DEFAULT CURRENT_DATE
);

CREATE TABLE report(
    report_id SERIAL PRIMARY KEY,
    submitter_id INT NOT NULL REFERENCES users(user_id) ON DELETE CASCADE,
    target_user_id INT REFERENCES users(user_id) ON DELETE CASCADE,
    reason TEXT NOT NULL,
    details TEXT,
    created_at DATE NOT NULL DEFAULT CURRENT_DATE,
    status report_status NOT NULL,
    CHECK (submitter_id <> target_user_id OR target_user_id IS NULL)
);

CREATE TABLE configuration(
    config_id SERIAL PRIMARY KEY,
    notification_type TEXT UNIQUE NOT NULL,
    active BOOLEAN NOT NULL
);

CREATE TABLE notification(
    notification_id SERIAL PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(user_id) ON DELETE CASCADE,
    created_at DATE DEFAULT CURRENT_DATE,
    viewed_at DATE
);

CREATE TABLE notification_job_expiring(
    notification_id INT PRIMARY KEY REFERENCES notification(notification_id) ON DELETE CASCADE,
    posting_id INT NOT NULL REFERENCES job_posting(posting_id) ON DELETE CASCADE
);

CREATE TABLE notification_application_status(
    new_status application_status NOT NULL,
    notification_id INT PRIMARY KEY REFERENCES notification(notification_id) ON DELETE CASCADE,
    application_id INT NOT NULL REFERENCES application(application_id) ON DELETE CASCADE
);

CREATE TABLE notification_application_received(
    notification_id INT PRIMARY KEY REFERENCES notification(notification_id) ON DELETE CASCADE,
    application_id INT NOT NULL REFERENCES application(application_id) ON DELETE CASCADE
);

CREATE TABLE notification_job_match(
    match_score TEXT NOT NULL,
    notification_id INT PRIMARY KEY REFERENCES notification(notification_id) ON DELETE CASCADE,
    posting_id INT NOT NULL REFERENCES job_posting(posting_id) ON DELETE CASCADE
);

CREATE TABLE actions(
    action_id SERIAL PRIMARY KEY,
    name TEXT UNIQUE NOT NULL,
    description TEXT
);

CREATE TABLE report_action(
    report_action_id SERIAL PRIMARY KEY,
    report_id INT NOT NULL REFERENCES report(report_id) ON DELETE CASCADE,
    action_id INT NOT NULL REFERENCES actions(action_id) ON DELETE CASCADE,
    performed_by INT REFERENCES users(user_id) ON DELETE CASCADE,
    performed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-----------------------------------------
-- Performance Indexes
-----------------------------------------

-- Performance Index 1: Notification

CREATE INDEX idx_notification_user_unread_date
  ON notification (user_id, created_at DESC)
  WHERE viewed_at IS NULL;


-- Performance Index 2: Application

CREATE INDEX idx_application_posting_recent_active
  ON application (posting_id, applied_at DESC)
  WHERE status IN ('Pending','Under Review','Interview Scheduled');


-- Performance Index 3: Job Posting

CREATE INDEX idx_job_posting_open_filters_newest
  ON job_posting (location, level, work_mode, job_type, posted_at DESC)
  WHERE status = 'Open';

CREATE INDEX idx_saved_job_user ON saved_job(user_id);
CREATE INDEX idx_saved_job_posting ON saved_job(posting_id);
-----------------------------------------
-- Full-text Search Indexes
-----------------------------------------

-- FTS Index 4: Job Posting Search
ALTER TABLE job_posting ADD COLUMN tsvectors TSVECTOR;

CREATE FUNCTION job_posting_search_update() RETURNS TRIGGER AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
        NEW.tsvectors = (
            setweight(to_tsvector('english', COALESCE(NEW.title, '')), 'A') ||
            setweight(to_tsvector('english', COALESCE(NEW.description, '')), 'B') ||
            setweight(to_tsvector('simple', COALESCE(NEW.location, '')), 'C')
        );
    END IF;
    IF TG_OP = 'UPDATE' THEN
        IF (NEW.title IS DISTINCT FROM OLD.title OR
            NEW.description IS DISTINCT FROM OLD.description OR
            NEW.location IS DISTINCT FROM OLD.location) THEN
            NEW.tsvectors = (
                setweight(to_tsvector('english', COALESCE(NEW.title, '')), 'A') ||
                setweight(to_tsvector('english', COALESCE(NEW.description, '')), 'B') ||
                setweight(to_tsvector('simple', COALESCE(NEW.location, '')), 'C')
            );
        END IF;
    END IF;
    RETURN NEW;
END $$
LANGUAGE plpgsql;

CREATE TRIGGER job_posting_search_update
    BEFORE INSERT OR UPDATE ON job_posting
    FOR EACH ROW
    EXECUTE PROCEDURE job_posting_search_update();

CREATE INDEX job_posting_search_idx ON job_posting USING GIN (tsvectors);


-- FTS Index 5: User Search
ALTER TABLE users ADD COLUMN tsvectors TSVECTOR;

CREATE FUNCTION user_search_update() RETURNS TRIGGER AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
        NEW.tsvectors = (
            setweight(to_tsvector('english', COALESCE(NEW.username, '')), 'A') ||
            setweight(to_tsvector('english', COALESCE(NEW.name, '')), 'B') ||
            setweight(to_tsvector('english', COALESCE(NEW.bio, '')), 'C')
        );
    END IF;
    IF TG_OP = 'UPDATE' THEN
        IF (NEW.username IS DISTINCT FROM OLD.username OR
            NEW.name IS DISTINCT FROM OLD.name OR
            NEW.bio IS DISTINCT FROM OLD.bio) THEN
            NEW.tsvectors = (
                setweight(to_tsvector('english', COALESCE(NEW.username, '')), 'A') ||
                setweight(to_tsvector('english', COALESCE(NEW.name, '')), 'B') ||
                setweight(to_tsvector('english', COALESCE(NEW.bio, '')), 'C')
            );
        END IF;
    END IF;
    RETURN NEW;
END $$
LANGUAGE plpgsql;

CREATE TRIGGER user_search_update
    BEFORE INSERT OR UPDATE ON users
    FOR EACH ROW
    EXECUTE PROCEDURE user_search_update();

CREATE INDEX user_search_idx ON users USING GIN (tsvectors);


-- FTS Index 6: Employer/Company Search
ALTER TABLE employer ADD COLUMN tsvectors TSVECTOR;

CREATE FUNCTION employer_search_update() RETURNS TRIGGER AS $$
BEGIN
    IF TG_OP = 'INSERT' THEN
        NEW.tsvectors = (
            setweight(to_tsvector('english', COALESCE(NEW.company_name, '')), 'A') ||
            setweight(to_tsvector('simple', COALESCE(NEW.industry, '')), 'B')
        );
    END IF;
    IF TG_OP = 'UPDATE' THEN
        IF (NEW.company_name IS DISTINCT FROM OLD.company_name OR
            NEW.industry IS DISTINCT FROM OLD.industry) THEN
            NEW.tsvectors = (
                setweight(to_tsvector('english', COALESCE(NEW.company_name, '')), 'A') ||
                setweight(to_tsvector('simple', COALESCE(NEW.industry, '')), 'B')
            );
        END IF;
    END IF;
    RETURN NEW;
END $$
LANGUAGE plpgsql;

-- TRIGGERS
CREATE OR REPLACE FUNCTION employer_search_update_func()
RETURNS TRIGGER AS $$
BEGIN
    NEW.tsvectors := to_tsvector('english', COALESCE(NEW.company_name, '') || ' ' || COALESCE(NEW.website, ''));
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER employer_search_update
BEFORE INSERT OR UPDATE ON employer
FOR EACH ROW
EXECUTE FUNCTION employer_search_update_func();

CREATE INDEX IF NOT EXISTS employer_search_idx ON employer USING GIN (tsvectors);

-- ======================================
-- Trigger 1 - BR01
-- ======================================

CREATE OR REPLACE FUNCTION check_user_role_subtype()
RETURNS TRIGGER AS $$
DECLARE
    subtype_exists BOOLEAN;
BEGIN
    IF NEW.role = 'JobSeeker' THEN
        SELECT EXISTS (SELECT 1 FROM job_seeker WHERE user_id = NEW.user_id)
        INTO subtype_exists;
        IF NOT subtype_exists THEN
            RAISE EXCEPTION 'User with role JobSeeker must exist in job_seeker table';
        END IF;

    ELSIF NEW.role = 'Employer' THEN
        SELECT EXISTS (SELECT 1 FROM employer WHERE user_id = NEW.user_id)
        INTO subtype_exists;
        IF NOT subtype_exists THEN
            RAISE EXCEPTION 'User with role Employer must exist in employer table';
        END IF;

    ELSIF NEW.role = 'Administrator' THEN
        SELECT EXISTS (SELECT 1 FROM administrator WHERE user_id = NEW.user_id)
        INTO subtype_exists;
        IF NOT subtype_exists THEN
            RAISE EXCEPTION 'User with role Administrator must exist in administrator table';
        END IF;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE CONSTRAINT TRIGGER check_user_role
AFTER INSERT OR UPDATE ON users
DEFERRABLE INITIALLY DEFERRED
FOR EACH ROW
EXECUTE FUNCTION check_user_role_subtype();

-- ======================================
-- Trigger 2 - BR02
-- ======================================

CREATE OR REPLACE FUNCTION prevent_duplication_application()
RETURNS TRIGGER AS $$
DECLARE
    exists_app BOOLEAN;
BEGIN
    SELECT EXISTS(
        SELECT 1 FROM application
        WHERE posting_id = NEW.posting_id
          AND job_seeker_id = NEW.job_seeker_id
    ) INTO exists_app;

    IF exists_app THEN
        RAISE EXCEPTION 'Job Seeker % has already applied for Posting %',
            NEW.job_seeker_id, NEW.posting_id;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER application_once_per_posting
BEFORE INSERT ON application
FOR EACH ROW
EXECUTE FUNCTION prevent_duplication_application();

-- ======================================
-- Trigger 3 - BR06
-- ======================================

CREATE OR REPLACE FUNCTION check_withdrawal_allowed()
RETURNS TRIGGER AS $$
DECLARE
    current_status application_status;
BEGIN
    SELECT status INTO current_status FROM application WHERE application_id = NEW.application_id;

    IF NEW.status = 'Withdrawn' AND current_status NOT IN ('Pending', 'Under Review') THEN
        RAISE EXCEPTION 'Application can only be withdrawn if status is Pending or Under Review';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER application_withdrawn_check
BEFORE UPDATE ON application
FOR EACH ROW
EXECUTE FUNCTION check_withdrawal_allowed();

-- ======================================
-- Trigger 4 - BR07
-- ======================================

CREATE OR REPLACE FUNCTION check_interview_application_status()
RETURNS TRIGGER AS $$
DECLARE
    app_status application_status;
BEGIN
    SELECT status INTO app_status FROM application WHERE application_id = NEW.application_id;

    IF app_status NOT IN ('Under Review', 'Interview Scheduled') THEN
        RAISE EXCEPTION 'Interview can only be scheduled for applications under review or already scheduled';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER interview_valid_status
BEFORE INSERT OR UPDATE ON interview
FOR EACH ROW
EXECUTE FUNCTION check_interview_application_status();

-- ======================================
-- Trigger 5 - BR14
-- ======================================

CREATE OR REPLACE FUNCTION check_job_posting_status()
RETURNS TRIGGER AS $$
DECLARE
    post_status job_posting_status;
BEGIN
    SELECT status INTO post_status FROM job_posting WHERE posting_id = NEW.posting_id;
    IF post_status IN ('Closed', 'Expired') THEN
        RAISE EXCEPTION 'Cannot apply to a closed or expired job posting';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER job_posting_status_block_new_apps
BEFORE INSERT ON application
FOR EACH ROW
EXECUTE FUNCTION check_job_posting_status();

-- ======================================
-- Trigger 6 - BR04
-- ======================================

CREATE OR REPLACE FUNCTION check_employer_owns_posting()
RETURNS TRIGGER AS $$
DECLARE
    session_user_id INT;
BEGIN
    SELECT current_setting('app.current_user_id', TRUE)::INT INTO session_user_id;

    IF session_user_id IS NULL THEN
        RAISE EXCEPTION 'Session user not set';
    END IF;

    IF (SELECT employer_id FROM job_posting WHERE posting_id = OLD.posting_id) <> session_user_id THEN
        RAISE EXCEPTION 'Employers may only modify their own postings';
    END IF;

    IF TG_OP = 'DELETE' THEN
        RETURN OLD;
    END IF;

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER employer_edit_own_posting
BEFORE UPDATE OR DELETE ON job_posting
FOR EACH ROW
EXECUTE FUNCTION check_employer_owns_posting();

-- ======================================
-- Trigger 7 - BR05 + BR14
-- ======================================

CREATE OR REPLACE FUNCTION auto_expire_postings()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.application_deadline < CURRENT_DATE THEN
        NEW.status := 'Expired';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER auto_close_expired_postings
BEFORE INSERT OR UPDATE ON job_posting
FOR EACH ROW
EXECUTE FUNCTION auto_expire_postings();

-- ======================================
-- Trigger 8 - BR13
-- ======================================

CREATE OR REPLACE FUNCTION notify_employer_on_new_application()
RETURNS TRIGGER AS $$
DECLARE
    emp_id INT;
    notif_id INT;
BEGIN
    SELECT employer_id INTO emp_id FROM job_posting WHERE posting_id = NEW.posting_id;

    INSERT INTO notification(user_id)
    VALUES (emp_id)
    RETURNING notification_id INTO notif_id;

    INSERT INTO notification_application_received(notification_id, application_id)
    VALUES (notif_id, NEW.application_id);

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER create_notification_on_new_application
AFTER INSERT ON application
FOR EACH ROW
EXECUTE FUNCTION notify_employer_on_new_application();

-- ======================================
-- Trigger 9 - BR13
-- ======================================

CREATE OR REPLACE FUNCTION notify_status_change()
RETURNS TRIGGER AS $$
DECLARE
    notif_id INT;
BEGIN
    IF NEW.status = 'Withdrawn' THEN
        RETURN NEW;
    END IF;

    IF NEW.status IS DISTINCT FROM OLD.status THEN
        INSERT INTO notification(user_id)
        VALUES (NEW.job_seeker_id)
        RETURNING notification_id INTO notif_id;

        INSERT INTO notification_application_status(notification_id, application_id, new_status)
        VALUES (notif_id, NEW.application_id, NEW.status);
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER create_notification_on_status_change
AFTER UPDATE ON application
FOR EACH ROW
EXECUTE FUNCTION notify_status_change();

-- ======================================
-- Trigger 10 - BR13
-- ======================================

CREATE OR REPLACE FUNCTION notify_job_expiring()
RETURNS TRIGGER AS $$
DECLARE
    notif_id INT;
BEGIN
    IF NEW.application_deadline - CURRENT_DATE <= 3 AND NEW.status = 'Open' THEN
        INSERT INTO notification(user_id)
        VALUES (NEW.employer_id)
        RETURNING notification_id INTO notif_id;

        INSERT INTO notification_job_expiring(notification_id, posting_id)
        VALUES (notif_id, NEW.posting_id);
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER create_notification_job_expiring
AFTER UPDATE ON job_posting
FOR EACH ROW
EXECUTE FUNCTION notify_job_expiring();

-- ======================================
-- Trigger 11 - BR12
-- ======================================

CREATE OR REPLACE FUNCTION check_admin_report_action()
RETURNS TRIGGER AS $$
DECLARE
    user_role user_role;
BEGIN
    SELECT role INTO user_role FROM users WHERE user_id = NEW.performed_by;
    IF user_role <> 'Administrator' THEN
        RAISE EXCEPTION 'Only Administrators can perform report actions';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER report_action_admin_only
BEFORE INSERT ON report_action
FOR EACH ROW
EXECUTE FUNCTION check_admin_report_action();

-- ======================================
-- Trigger 12 - BR15
-- ======================================

CREATE OR REPLACE FUNCTION prevent_self_report()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.submitter_id = NEW.target_user_id THEN
        RAISE EXCEPTION 'A user cannot report themselves';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER self_report_check
BEFORE INSERT ON report
FOR EACH ROW
EXECUTE FUNCTION prevent_self_report();

-- ======================================
-- Trigger 13 - BR08
-- ======================================

CREATE OR REPLACE FUNCTION check_salary_consistency()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.salary_min < 0 OR NEW.salary_max < 0 THEN
        RAISE EXCEPTION 'Salary values must be non-negative';
    END IF;
    IF NEW.salary_max < NEW.salary_min THEN
        RAISE EXCEPTION 'salary_max must be greater than or equal to salary_min';
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER salary_consistency
BEFORE INSERT OR UPDATE ON job_posting
FOR EACH ROW
EXECUTE FUNCTION check_salary_consistency();

/*

-- Transactions

-- TX01: User registration and role profile setup
BEGIN;
SET LOCAL TRANSACTION ISOLATION LEVEL READ COMMITTED;

WITH u AS (
  INSERT INTO users(username, email, password, name, role, picture, bio, contact)
  VALUES (:username, :email, :password_hash, :name, :role, :picture, :bio, :contact)
  RETURNING user_id, role
),
js AS (
  INSERT INTO job_seeker(user_id, resume, open_to_work)
  SELECT user_id, :resume, :open_to_work FROM u WHERE role = 'JobSeeker'
),
emp AS (
  INSERT INTO employer(user_id, company_name, founded_date, website, industry)
  SELECT user_id, :company_name, :founded_date, :website, :industry FROM u WHERE role = 'Employer'
)
INSERT INTO administrator(user_id)
SELECT user_id FROM u WHERE role = 'Administrator';

COMMIT;

-- TX02: Job posting creation
BEGIN;
SET LOCAL TRANSACTION ISOLATION LEVEL READ COMMITTED;

INSERT INTO job_posting(
  employer_id, title, description, posted_at, location,
  work_mode, job_type, level, salary_min, salary_max, status, application_deadline
)
VALUES (
  :employer_id, :title, :description, CURRENT_DATE, :location,
  :work_mode, :job_type, :level, :salary_min, :salary_max, 'Open', :application_deadline
)
RETURNING posting_id;

COMMIT;

-- TX03: Application submission and notify employer
BEGIN;
SET LOCAL TRANSACTION ISOLATION LEVEL READ COMMITTED;

WITH app AS (
  INSERT INTO application (posting_id, job_seeker_id, cover_text, status)
  VALUES (:posting_id, :job_seeker_id, :cover_text, 'Pending')
  ON CONFLICT (posting_id, job_seeker_id) DO NOTHING
  RETURNING application_id, posting_id
),
emp AS (
  SELECT p.employer_id AS employer_user_id
  FROM job_posting p
  JOIN app ON app.posting_id = p.posting_id
),
notif AS (
  -- created_at defaults; no need to pass it
  INSERT INTO notification (user_id)
  SELECT employer_user_id FROM emp
  RETURNING notification_id
)
INSERT INTO notification_application_received (notification_id, application_id)
SELECT n.notification_id, a.application_id
FROM notif n, app a;

COMMIT;

-- TX04: Update application status and notify candidate
BEGIN;
SET LOCAL TRANSACTION ISOLATION LEVEL READ COMMITTED;

WITH upd AS (
  UPDATE application
  SET status = :new_status
  WHERE application_id = :application_id
  RETURNING application_id, job_seeker_id
),
notif AS (
  INSERT INTO notification (user_id)
  SELECT u.job_seeker_id FROM upd u
  RETURNING notification_id
)
INSERT INTO notification_application_status (notification_id, application_id, new_status)
SELECT n.notification_id, u.application_id, :new_status
FROM notif n, upd u;

COMMIT;

-- TX05: Schedule/reschedule interview and update status
BEGIN;
SET LOCAL TRANSACTION ISOLATION LEVEL READ COMMITTED;

WITH upsert_int AS (
  INSERT INTO interview (application_id, scheduled_at, location, status)
  VALUES (:application_id, :scheduled_at, :location, 'Scheduled')
  ON CONFLICT (application_id) DO UPDATE
    SET scheduled_at = EXCLUDED.scheduled_at,
        location     = EXCLUDED.location,
        status       = 'Scheduled'
  RETURNING application_id
),
upd_app AS (
  UPDATE application
  SET status = 'Interview Scheduled'
  WHERE application_id IN (SELECT application_id FROM upsert_int)
  RETURNING job_seeker_id, application_id
),
notif AS (
  INSERT INTO notification (user_id)
  SELECT job_seeker_id FROM upd_app
  RETURNING notification_id
)
INSERT INTO notification_application_status (notification_id, application_id, new_status)
SELECT n.notification_id, u.application_id, 'Interview Scheduled'
FROM notif n
JOIN upd_app u ON TRUE;

COMMIT;

-- TX06: Mark notifications as read
BEGIN;
SET LOCAL TRANSACTION ISOLATION LEVEL READ COMMITTED;

UPDATE notification
SET viewed_at = CURRENT_DATE
WHERE user_id = :user_id
  AND viewed_at IS NULL;

COMMIT;

-- TX07: Auto-expire job postings and notify employers
BEGIN;
SET LOCAL TRANSACTION ISOLATION LEVEL READ COMMITTED;

WITH to_expire AS (
  UPDATE job_posting
  SET status = 'Expired'
  WHERE status = 'Open'
    AND application_deadline < CURRENT_DATE
  RETURNING posting_id, employer_id
),
notif AS (
  INSERT INTO notification (user_id)
  SELECT employer_id FROM to_expire
  RETURNING notification_id
)
INSERT INTO notification_job_expiring (notification_id, posting_id)
SELECT n.notification_id, e.posting_id
FROM notif n
JOIN to_expire e ON TRUE;

COMMIT;

-- TX08: Resolve report and record action
BEGIN;
SET LOCAL TRANSACTION ISOLATION LEVEL READ COMMITTED;

WITH act AS (
  INSERT INTO report_action (report_id, action_id, performed_by, performed_at)
  VALUES (:report_id, :action_id, :admin_user_id, NOW())
  RETURNING report_id
)
UPDATE report
SET status = :new_status
WHERE report_id IN (SELECT report_id FROM act);

COMMIT;

-- TX09: Job seeker profile update and replace skills set
BEGIN;
SET LOCAL TRANSACTION ISOLATION LEVEL READ COMMITTED;

UPDATE users
SET name = :name, picture = :picture, bio = :bio, contact = :contact
WHERE user_id = :user_id;

UPDATE job_seeker
SET resume = :resume, open_to_work = :open_to_work
WHERE user_id = :user_id;

DELETE FROM job_seeker_skill WHERE job_seeker_id = :user_id;
INSERT INTO job_seeker_skill (job_seeker_id, skill_id)
SELECT :user_id, UNNEST(:skills::int[]);

COMMIT;

-- TX10: Save job search (create/update)
BEGIN;
SET LOCAL TRANSACTION ISOLATION LEVEL READ COMMITTED;

INSERT INTO job_search (user_id, search_text, created_at)
VALUES (:user_id, :search_text, CURRENT_DATE)
ON CONFLICT DO NOTHING;

COMMIT;
*/

-- populate


INSERT INTO users (user_id, username, email, password, name, role, picture, bio, contact, created_at) VALUES
    (1, 'john_doe', 'john@example.com', 'hashed_password', 'John Doe', 'JobSeeker', NULL, 'Software Developer', '927652147', NOW()),
    (2, 'jane_employer', 'jane@example.com', 'hashed_password', 'Jane Employer', 'Employer', NULL, 'Tech Company', '9876543210', NOW()),
    (3, 'admin_user', 'admin@example.com', 'hashed_password', 'Admin User', 'Administrator', NULL, 'System Administrator', '934567861', NOW()),
    (4, 'alice_seeker', 'alice@example.com', 'hashed_password', 'Alice Seeker', 'JobSeeker', NULL, 'Data Scientist', '921654098', NOW()),
    (5, 'bob_employer', 'bob@example.com', 'hashed_password', 'Bob Employer', 'Employer', NULL, 'Bobs Tech Company', '943210987', NOW()),
    (6, 'tony_seeker', 'tony@example.com', 'hashed_password', 'Tony Seeker', 'JobSeeker', NULL, 'Machine Learning Engineer', '912345678', NOW()),
    (7, 'guilherme_seeker', 'guilherme@example.com', 'hashed_password', 'Guilherme Seeker', 'JobSeeker', NULL, 'Frontend Developer', '987654321', NOW()),
    (8, 'maria_employer', 'maria@example.com', 'hashed_password', 'Maria Employer', 'Employer', NULL, 'Maria Tech Company', '912345678', NOW()),
    (9, 'luis_seeker', 'luis@example.com', 'hashed_password', 'Luis Seeker', 'JobSeeker', NULL, 'Backend Developer', '987654321', NOW()),
    (10, 'sofia_seeker', 'sofia@example.com', 'hashed_password', 'Sofia Seeker', 'JobSeeker', NULL, 'UI/UX Designer', '912345678', NOW()),
    (11, 'carlos_employer', 'carlos@example.com', 'hashed_password', 'Carlos Employer', 'Employer', NULL, 'Carlos Tech Company', '912345678', NOW()),
    (12, 'ana_seeker', 'ana@example.com', 'hashed_password', 'Ana Seeker', 'JobSeeker', NULL, 'Data Analyst', '912345678', NOW()),
    (13, 'pedro_seeker', 'pedro@example.com', 'hashed_password', 'Pedro Seeker', 'JobSeeker', NULL, 'DevOps Engineer', '912345678', NOW()),
    (14, 'rita_seeker', 'rita@example.com', 'hashed_password', 'Rita Seeker', 'JobSeeker', NULL, 'Product Manager', '912345678', NOW()),
    (15, 'joao_employer', 'joao@example.com', 'hashed_password', 'Joao Employer', 'Employer', NULL, 'Joao Tech Company', '912345678', NOW()),
    (16, 'laura_seeker', 'laura@example.com', 'hashed_password', 'Laura Seeker', 'JobSeeker', NULL, 'Marketing Specialist', '912345678', NOW()),
    (17, 'miguel_seeker', 'miguel@example.com', 'hashed_password', 'Miguel Seeker', 'JobSeeker', NULL, 'Data Engineer', '912345678', NOW()),
    (18, 'isabel_employer', 'isabel@example.com', 'hashed_password', 'Isabel Employer', 'Employer', NULL, 'Isabel Tech Company', '912345678', NOW()),
    (19, 'fernando_seeker', 'fernando@example.com', 'hashed_password', 'Fernando Seeker', 'JobSeeker', NULL, 'Cloud Engineer', '912345678', NOW()),
    (20, 'carla_administrator', 'carla@example.com', 'hashed_password', 'Carla Administrator', 'Administrator', NULL, 'System Administrator', '912345678', NOW()),
    (21, 'ricardo_seeker', 'ricardo@example.com', 'hashed_password', 'Ricardo Seeker', 'JobSeeker', NULL, 'Cybersecurity Analyst', '912345678', NOW()),
    (22, 'paula_seeker', 'paula@example.com', 'hashed_password', 'Paula Seeker', 'JobSeeker', NULL, 'Network Engineer', '912345678', NOW()),
    (23, 'andrea_employer', 'andrea@example.com', 'hashed_password', 'Andrea Employer', 'Employer', NULL, 'Andrea Tech Company', '912345678', NOW()),
    (24, 'bruno_seeker', 'bruno@example.com', 'hashed_password', 'Bruno Seeker', 'JobSeeker', NULL, 'Frontend Developer', '912345678', NOW()),
    (25, 'sara_seeker', 'sara@example.com', 'hashed_password', 'Sara Seeker', 'JobSeeker', NULL, 'Full Stack Developer', '912345678', NOW());

INSERT INTO job_seeker (user_id, resume, open_to_work) VALUES
    (1, 'Link to resume 1', TRUE),
    (4, 'Link to resume 4', TRUE),
    (6, 'Link to resume 6', TRUE),
    (7, 'Link to resume 7', TRUE),
    (9, 'Link to resume 9', TRUE),
    (10, 'Link to resume 10', TRUE),
    (12, 'Link to resume 12', TRUE),
    (13, 'Link to resume 13', FALSE),
    (14, 'Link to resume 14', TRUE),
    (16, 'Link to resume 16', TRUE),
    (17, 'Link to resume 17', TRUE),
    (19, 'Link to resume 19', TRUE),
    (21, 'Link to resume 21', FALSE),
    (22, 'Link to resume 22', TRUE),
    (24, 'Link to resume 24', TRUE),
    (25, 'Link to resume 25', TRUE);

INSERT INTO employer (user_id, company_name, founded_date, website, industry) VALUES
    (2, 'Tech Company', '2010-05-15', 'https://techcompany.com', 'Information Technology'),
    (5, 'Bobs Tech Company', '2015-08-22', 'https://bobstech.com', 'Software Development'),
    (8, 'Maria Tech Company', '2012-11-30', 'https://mariatech.com', 'E-commerce'),
    (11, 'Carlos Tech Company', '2008-03-10', 'https://carlostech.com', 'Cybersecurity'),
    (15, 'Joao Tech Company', '2018-07-19', 'https://joaotech.com', 'Cloud Services'),
    (18, 'Isabel Tech Company', '2011-09-25', 'https://isabeltech.com', 'Data Analytics'),
    (23, 'Andrea Tech Company', '2014-12-05', 'https://andreatech.com', 'Mobile Applications');

INSERT INTO administrator (user_id) VALUES
    (3),
    (20);

INSERT INTO skill(skill_id, name, level) VALUES
    (1, 'Python', 'Advanced'),
    (2, 'JavaScript', 'Intermediate'),
    (3, 'SQL', 'Advanced'),
    (4, 'Java', 'Beginner'),
    (5, 'C++', 'Intermediate'),
    (6, 'HTML/CSS', 'Advanced'),
    (7, 'React', 'Intermediate'),
    (8, 'Django', 'Advanced'),
    (9, 'Node.js', 'Intermediate'),
    (10, 'Machine Learning', 'Advanced');

INSERT INTO job_posting (posting_id, employer_id, title, description, posted_at, location, work_mode, job_type, level, salary_min, salary_max, status, application_deadline) VALUES
    (1, 2, 'Software Engineer', 'Develop and maintain web applications.', NOW(), 'New York, NY', 'Remote', 'Full-time', 'Mid', 70000, 90000, 'Open', NOW() + INTERVAL '30 days'),
    (2, 5, 'Data Scientist', 'Analyze and interpret complex data sets.', NOW(), 'San Francisco, CA', 'On-site', 'Full-time', 'Senior', 90000, 120000, 'Open', NOW() + INTERVAL '45 days'),
    (3, 8, 'Frontend Developer', 'Create stunning user interfaces.', NOW(), 'Austin, TX', 'Hybrid', 'Contract', 'Junior', 60000, 80000, 'Open', NOW() + INTERVAL '60 days'),
    (4, 11, 'Backend Developer', 'Build and optimize server-side applications.', NOW(), 'Seattle, WA', 'Remote', 'Full-time', 'Mid', 75000, 95000, 'Open', NOW() + INTERVAL '30 days'),
    (5, 15, 'DevOps Engineer', 'Manage and automate infrastructure.', NOW(), 'Boston, MA', 'On-site', 'Full-time', 'Senior', 85000, 115000, 'Open', NOW() + INTERVAL '40 days'),
    (6, 18, 'UI/UX Designer', 'Design user-friendly interfaces.', NOW(), 'Chicago, IL', 'Hybrid', 'Part-time', 'Junior', 50000, 70000, 'Open', NOW() + INTERVAL '50 days'),
    (7, 23, 'Full Stack Developer', 'Work on both frontend and backend development.', NOW(), 'Denver, CO', 'Remote', 'Full-time', 'Mid', 80000, 100000, 'Open', NOW() + INTERVAL '35 days');

INSERT INTO application (application_id, posting_id, job_seeker_id, applied_at, cover_text, status) VALUES
    (1, 1, 1, NOW(), 'I am very interested in this position.', 'Pending'),
    (2, 2, 4, NOW(), 'My skills match the job requirements.', 'Under Review'),
    (3, 3, 6, NOW(), 'Looking forward to contributing to your team.', 'Interview Scheduled'),
    -- FIXED: Changed status from Pending to Interview Scheduled so the interview insert below works
    (4, 4, 7, NOW(), 'Excited about this opportunity.', 'Interview Scheduled'),
    (5, 5, 9, NOW(), 'I have relevant experience for this role.', 'Rejected'),
    (6, 6, 10, NOW(), 'Eager to bring my design skills to your company.', 'Accepted'),
    (7, 7, 12, NOW(), 'Ready to take on new challenges.', 'Under Review');

INSERT INTO interview (interview_id, application_id, scheduled_at, location, status) VALUES
    (1, 3, NOW() + INTERVAL '7 days', 'Zoom', 'Scheduled'),
    (2, 4, NOW() + INTERVAL '10 days', 'Company HQ', 'Scheduled');

INSERT INTO experience (exp_id, job_seeker_id, company, position, start_date, end_date, summary) VALUES
    (1, 1, 'Tech Solutions', 'Junior Developer', '2018-06-01', '2020-08-31', 'Worked on various web development projects.'),
    (2, 4, 'Data Insights', 'Data Analyst', '2019-03-15', '2021-05-30', 'Analyzed large datasets to extract meaningful insights.'),
    (3, 6, 'Web Creators', 'Frontend Developer', '2020-01-10', NULL, 'Developed responsive web applications using React.'),
    (4, 7, 'App Innovators', 'Mobile Developer', '2017-09-01', '2019-12-31', 'Built and maintained mobile applications for iOS and Android.'),
    (5, 9, 'Cloud Services Inc.', 'Cloud Engineer', '2016-04-20', '2018-11-15', 'Managed cloud infrastructure and deployments.');

INSERT INTO education (edu_id, job_seeker_id, institution, degree, graduation_year) VALUES
    (1, 1, 'University A', 'Bachelor of Science in Computer Science', 2018),
    (2, 4, 'University B', 'Master of Science in Data Science', 2020),
    (3, 6, 'University C', 'Bachelor of Arts in Design', 2019),
    (4, 7, 'University D', 'Bachelor of Science in Software Engineering', 2016),
    (5, 9, 'University E', 'Master of Business Administration', 2017);

INSERT INTO job_seeker_skill (job_seeker_id, skill_id) VALUES
    (1, 1),
    (1, 2),
    (4, 2),
    (4, 3),
    (6, 1),
    (6, 4),
    (7, 3),
    (7, 5),
    (9, 1),
    (9, 2);

INSERT INTO job_search (search_id, user_id, search_text, created_at) VALUES
    (1, 1, 'Software Engineer', NOW()),
    (2, 4, 'Data Scientist', NOW()),
    (3, 6, 'UI/UX Designer', NOW()),
    (4, 7, 'Mobile Developer', NOW()),
    (5, 9, 'Cloud Architect', NOW());

INSERT INTO report (report_id, submitter_id, target_user_id, reason, details, created_at, status) VALUES
    (1, 1, 2, 'Inappropriate Behavior', 'User was reported for inappropriate comments.', NOW(), 'Resolved'),
    (2, 4, 5, 'Spam', 'User was reported for sending spam messages.', NOW(), 'Dismissed'),
    (3, 6, 7, 'Harassment', 'User was reported for harassing other users.', NOW(), 'Resolved'),
    (4, 7, 8, 'Inappropriate Behavior', 'User was reported for inappropriate behavior.', NOW(), 'Pending'),
    (5, 9, 10, 'Spam', 'User was reported for sending spam messages.', NOW(), 'Dismissed');

INSERT INTO configuration (config_id, notification_type, active) VALUES
    (1, 'job_match', true),
    (2, 'application_status', true),
    (3, 'application_received', true);


INSERT INTO actions(action_id, name, description) VALUES
    (1, 'Review Report', 'Review the details of the report'),
    (2, 'Take Action', 'Take appropriate action based on the report'),
    (3, 'Close Report', 'Close the report after resolution');

INSERT INTO report_action (report_action_id, report_id, action_id, performed_by, performed_at) VALUES
    (1, 1, 1, 3, NOW()),
    (2, 2, 2, 20, NOW()),
    (3, 3, 1, 3, NOW()),
    (4, 4, 3, 20, NOW()),
    (5, 5, 2, 3, NOW());


-- =======================================================================
-- FIX SEQUENCES (Run after all inserts to prevent "Duplicate Key" errors)
-- =======================================================================

-- 1. Users
SELECT setval('users_user_id_seq', (SELECT MAX(user_id) FROM users));

-- 2. Skills
SELECT setval('skill_skill_id_seq', (SELECT MAX(skill_id) FROM skill));

-- 3. Job Postings
SELECT setval('job_posting_posting_id_seq', (SELECT MAX(posting_id) FROM job_posting));

-- 4. Applications
SELECT setval('application_application_id_seq', (SELECT MAX(application_id) FROM application));

-- 5. Interviews
SELECT setval('interview_interview_id_seq', (SELECT MAX(interview_id) FROM interview));

-- 6. Experience
SELECT setval('experience_exp_id_seq', (SELECT MAX(exp_id) FROM experience));

-- 7. Education
SELECT setval('education_edu_id_seq', (SELECT MAX(edu_id) FROM education));

-- 8. Job Searches
SELECT setval('job_search_search_id_seq', (SELECT MAX(search_id) FROM job_search));

-- 9. Reports
SELECT setval('report_report_id_seq', (SELECT MAX(report_id) FROM report));

-- 10. Configuration
SELECT setval('configuration_config_id_seq', (SELECT MAX(config_id) FROM configuration));

-- 11. Notifications
SELECT setval('notification_notification_id_seq', (SELECT MAX(notification_id) FROM notification));

-- 12. Actions
SELECT setval('actions_action_id_seq', (SELECT MAX(action_id) FROM actions));

-- 13. Report Actions
SELECT setval('report_action_report_action_id_seq', (SELECT MAX(report_action_id) FROM report_action));
