INSERT IGNORE INTO users(id,name,email,password,user_type,profile,onboarding_done) VALUES
(9001,'Demo Employer','employer@demo.com','$2y$10$abcdefghijklmnopqrstuu1OdfC699c3j4Y95jcssc39NuLVqdsPe','employer','{"company":"BlueOak Tech","location":"Jaipur"}',1),
(9002,'Asha Demo','seeker@demo.com','$2y$10$abcdefghijklmnopqrstuu1OdfC699c3j4Y95jcssc39NuLVqdsPe','employee','{"qualification":"MCA","experience":"Fresher","location":"Jaipur"}',1),
(9003,'Ravi Demo','seeker2@demo.com','$2y$10$abcdefghijklmnopqrstuu1OdfC699c3j4Y95jcssc39NuLVqdsPe','employee','{"qualification":"BCA","experience":"1 year","location":"Delhi"}',1);
INSERT IGNORE INTO jobs(id,employer_id,title,company,employment_type,experience,salary,location,job_type,workplace_type,industry,description) VALUES
(9001,9001,'PHP Developer','BlueOak Tech','Full time','0-2 years','4 LPA','Jaipur','Permanent','Hybrid','IT','Build and maintain PHP web apps.'),
(9002,9001,'UI Designer','BlueOak Tech','Full time','1 year','5 LPA','Remote','Permanent','Remote','IT','Design clean web interfaces.'),
(9003,9001,'Support Intern','BlueOak Tech','Internship','Fresher','15,000 per month','Jaipur','Internship','On-site','IT','Help customers solve issues.');
INSERT IGNORE INTO applications(id,job_id,employee_id,status) VALUES(9001,9001,9002,'Applied'),(9002,9002,9003,'Accepted');
INSERT IGNORE INTO interviews(id,employee_id,employer_id,job_id,interview_date,mode,notes) VALUES(9001,9003,9001,9002,'2027-01-08 11:00:00','Video call','Bring your portfolio.');
INSERT IGNORE INTO notifications(id,user_id,message) VALUES(9001,9001,'Asha Demo applied for PHP Developer.'),(9002,9003,'Interview scheduled for UI Designer.');
UPDATE interviews SET meeting_url='https://meet.jit.si/HireSwipe-demo-1e3f21872b5c89f2' WHERE id=9001 AND meeting_url IS NULL;
