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
    (4, 4, 7, NOW(), 'Excited about this opportunity.', 'Pending'),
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

INSERT INTO notification (notification_id, user_id, viewed_at) VALUES
    (1, 1, NOW()),
    (2, 4, NOW()),
    (3, 6, NOW()),
    (4, 7, NOW()),
    (5, 9, NOW());

INSERT INTO notification_job_expiring (notification_id, posting_id) VALUES
    (1, 1),
    (2, 4),
    (3, 6),
    (4, 7),
    (5, 9);

INSERT INTO notification_application_status (notification_id, application_id, new_status) VALUES
    (1, 1, 'Under Review'),
    (2, 4, 'Accepted'),
    (3, 6, 'Rejected'),
    (4, 7, 'Under Review'),
    (5, 9, 'Accepted');

INSERT INTO notification_application_received (notification_id, application_id) VALUES
    (1, 1),
    (2, 4),
    (3, 6),
    (4, 7),
    (5, 9);

INSERT INTO notification_job_match (notification_id, posting_id, match_score) VALUES
    (1, 1, 95),
    (2, 4, 85),
    (3, 6, 75),
    (4, 7, 90),
    (5, 9, 80);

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