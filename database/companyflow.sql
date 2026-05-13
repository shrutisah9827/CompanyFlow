-- ============================================
-- CompanyFlow Pro - Enhanced Enterprise Request Management
-- Database Schema v2.0 - 9 Request Types + Beautiful UI
-- ============================================

-- CREATE DATABASE IF NOT EXISTS companyflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE companyflow;

-- ============================================
-- TABLE: companies
-- ============================================
CREATE TABLE companies (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(150) NOT NULL,
    email      VARCHAR(150) UNIQUE NOT NULL,
    address    TEXT,
    phone      VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: employees
-- ============================================
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) UNIQUE NOT NULL,
    password   VARCHAR(255) NOT NULL COMMENT 'bcrypt hashed using password_hash()',
    department VARCHAR(100),
    role       ENUM('admin', 'employee') DEFAULT 'employee',
    avatar     VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- TABLE: requests
-- ============================================
CREATE TABLE requests (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    company_id  INT NOT NULL,
    employee_id INT NOT NULL,
    type        ENUM('Leave', 'Expense', 'Equipment', 'Training', 'Remote Work', 'Advance Payment', 'Sharing Ideas', 'Promotion', 'Sudden Leave') NOT NULL,
    subtype     ENUM('None', 'Sick', 'Emergency', 'Project Purpose', 'Vacation') DEFAULT 'None',
    subject     VARCHAR(200) NOT NULL,
    details     TEXT NOT NULL,
    amount      DECIMAL(10, 2) DEFAULT NULL,
    from_date   DATE NOT NULL,
    to_date     DATE NOT NULL,
    status      ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id)  REFERENCES companies(id)  ON DELETE CASCADE,
    FOREIGN KEY (employee_id) REFERENCES employees(id)  ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- TABLE: notifications
-- ============================================
CREATE TABLE notifications (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT NOT NULL,
    user_type  ENUM('admin', 'employee') NOT NULL,
    user_id    INT NOT NULL,
    message    TEXT NOT NULL,
    is_read    TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- INDEXES FOR PERFORMANCE
-- ============================================
CREATE INDEX idx_requests_company    ON requests(company_id);
CREATE INDEX idx_requests_employee   ON requests(employee_id);
CREATE INDEX idx_requests_status     ON requests(status);
CREATE INDEX idx_requests_created    ON requests(created_at DESC);
CREATE INDEX idx_notifications_user  ON notifications(user_id, user_type);
CREATE INDEX idx_notifications_company ON notifications(company_id);
CREATE INDEX idx_employees_company   ON employees(company_id);

-- ============================================
-- SEED DATA
-- ============================================
INSERT INTO companies (name, email, address, phone) VALUES
('TechCorp Solutions', 'admin@techcorp.com', '123 Tech Street, San Francisco, CA 94107', '+1-555-0100'),
('Nexus Enterprises',  'admin@nexus.com',    '456 Enterprise Ave, New York, NY 10001',   '+1-555-0200');

-- NOTE: Passwords are now hashed with bcrypt using password_hash()
INSERT INTO employees (company_id, name, email, password, department, role, avatar) VALUES
(1, 'Admin User',    'admin@techcorp.com', '$2y$10$Pt9ai.as92uO9Gkkop5TA.N1P.1k9niAbNboLuM9yXUR44UxD3sfa', 'Administration', 'admin',    'AU'),
(1, 'Alice Johnson', 'alice@techcorp.com', '$2y$10$LA6D3P8aDXheX.i26x.xX.7WMjcg9/YLC82QSOQTGlNMHvm2/GPc2', 'Engineering',    'employee', 'AJ'),
(1, 'Bob Martinez',  'bob@techcorp.com',   '$2y$10$kHDaVRZhHTK5yW1ogMt/O.cvTqPeq8S0c8cpEOEvErIbBad5o3/Oe', 'Marketing',      'employee', 'BM'),
(1, 'Carol White',   'carol@techcorp.com', '$2y$10$7ajnOcp47gwQgz0EBumoieVytAOgxNFahkOCJH84rwhpajapVjgPS', 'Finance',        'employee', 'CW'),
(1, 'David Lee',     'david@techcorp.com', '$2y$10$LTgYvdkv2vCaYlrZwUrWBOlNiADvWyRdadC0e4L5TpeLst03/QCPW', 'HR',             'employee', 'DL'),
(1, 'Eva Chen',      'eva@techcorp.com',   '$2y$10$K4IspN.neTqi2SHtXGblqeWRqiHNW52zwJMxubFYbkMYB0SdHbleq', 'Design',         'employee', 'EC');

INSERT INTO requests (company_id, employee_id, type, subtype, subject, details, amount, from_date, to_date, status) VALUES
(1, 2, 'Leave',       'None', 'Annual Vacation Leave',              'Requesting 5 days of annual leave for family vacation.',                                           NULL,    '2025-07-01', '2025-07-05', 'Approved'),
(1, 3, 'Expense',     'None', 'Client Meeting Travel Reimbursement','Travel expenses for client meeting in NYC including flight and hotel.',                            1250.00, '2025-06-25', '2025-06-27', 'Pending'),
(1, 4, 'Equipment',   'None', 'New Laptop Request',                 'Current laptop is 4 years old and slowing down. Requesting MacBook Pro for better performance.',  2499.00, '2025-07-01', '2025-07-01', 'Pending'),
(1, 5, 'Training',    'None', 'AWS Certification Course',           'Requesting approval for AWS Solutions Architect certification course.',                            499.00,  '2025-07-15', '2025-07-20', 'Approved'),
(1, 6, 'Remote Work', 'None', 'Work From Home - July',              'Requesting permission to work remotely for the month of July due to personal circumstances.',      NULL,    '2025-07-01', '2025-07-31', 'Rejected'),
(1, 2, 'Expense',     'None', 'Conference Registration Fee',        'ReactConf 2025 registration fee reimbursement.',                                                  350.00,  '2025-08-10', '2025-08-12', 'Pending'),
(1, 3, 'Leave',       'None', 'Medical Leave',                      'Sick leave for medical procedure and recovery.',                                                   NULL,    '2025-07-10', '2025-07-14', 'Approved'),
(1, 4, 'Training',    'None', 'Financial Modeling Workshop',        'Advanced financial modeling and forecasting workshop registration.',                               750.00,  '2025-07-22', '2025-07-23', 'Pending'),
(1, 2, 'Advance Payment', 'None', 'Salary Advance Request',         'Requesting advance payment for urgent medical expenses.',                                          1000.00, '2025-07-01', '2025-07-01', 'Pending'),
(1, 3, 'Sharing Ideas',   'None', 'New Project Proposal',           'Proposal for implementing AI-powered customer service chatbot.',                                     NULL,    '2025-07-15', '2025-07-15', 'Pending'),
(1, 4, 'Promotion',       'None', 'Senior Developer Position',      'Applying for Senior Developer position with increased responsibilities.',                           NULL,    '2025-08-01', '2025-08-01', 'Pending'),
(1, 5, 'Sudden Leave',    'Emergency', 'Emergency Family Matter',        'Urgent family emergency requiring immediate attention.',                                             NULL,    '2025-07-20', '2025-07-22', 'Approved'),
(1, 6, 'Sudden Leave',    'Sick', 'Sick Leave',                      'Medical emergency requiring immediate leave.',                                                      NULL,    '2025-07-25', '2025-07-26', 'Pending');

INSERT INTO notifications (company_id, user_type, user_id, message, is_read) VALUES
(1, 'employee', 2, 'Your Leave request "Annual Vacation Leave" has been Approved.',           0),
(1, 'employee', 5, 'Your Training request "AWS Certification Course" has been Approved.',     1),
(1, 'employee', 6, 'Your Remote Work request "Work From Home - July" has been Rejected.',     0),
(1, 'employee', 3, 'Your Leave request "Medical Leave" has been Approved.',                   0),
(1, 'admin',    1, 'New Expense request submitted by Bob Martinez: "Client Meeting Travel Reimbursement".', 0),
(1, 'admin',    1, 'New Equipment request submitted by Carol White: "New Laptop Request".',   0),
(1, 'admin',    1, 'New Expense request submitted by Alice Johnson: "Conference Registration Fee".', 1),
(1, 'admin',    1, 'New Training request submitted by Carol White: "Financial Modeling Workshop".', 0);
