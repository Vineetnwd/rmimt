-- ============================================================
-- 1. USERS (Admin/Staff)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('admin', 'staff') DEFAULT 'staff',

    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL
);

-- ============================================================
-- 2. ACADEMIC SESSIONS  (e.g. 2026-2027)
-- Sessions lock fee structures so a student enrolled in 2026-27
-- always pays that year's fee, even if fees increase next year.
-- ============================================================
CREATE TABLE IF NOT EXISTS academic_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_name VARCHAR(20) NOT NULL UNIQUE,   -- e.g. "2026-2027"
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_current TINYINT(1) DEFAULT 0,            -- only ONE row = 1

    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL
);

-- ============================================================
-- 3. ENQUIRIES
-- ============================================================
CREATE TABLE IF NOT EXISTS enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    course_interested VARCHAR(100) NOT NULL,
    message TEXT,

    status ENUM('new', 'contacted', 'closed') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL
);

-- ============================================================
-- 4. ADMISSIONS  (Application / intake form — full fields)
-- ============================================================
CREATE TABLE IF NOT EXISTS admissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_number VARCHAR(50) NOT NULL UNIQUE,
    session_id INT NULL,                          -- links to academic_sessions

    -- Personal Information
    student_name VARCHAR(150) NOT NULL,
    dob DATE NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    blood_group VARCHAR(5),
    religion VARCHAR(50),
    category ENUM('general','obc','sc','st','ews') DEFAULT 'general',
    nationality VARCHAR(50) DEFAULT 'Indian',

    -- Contact
    phone VARCHAR(20) NOT NULL,
    alt_phone VARCHAR(20),
    email VARCHAR(150),
    address TEXT NOT NULL,
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(10),

    -- Parent / Guardian
    father_name VARCHAR(150),
    father_occupation VARCHAR(100),
    father_phone VARCHAR(20),
    mother_name VARCHAR(150),
    mother_occupation VARCHAR(100),
    mother_phone VARCHAR(20),
    guardian_name VARCHAR(150),
    guardian_relation VARCHAR(50),
    annual_income DECIMAL(12,2),

    -- Academic
    course VARCHAR(150) NOT NULL,
    previous_qualification VARCHAR(100),
    board_university VARCHAR(150),
    passing_year YEAR,
    marks_percentage DECIMAL(5,2),
    subjects VARCHAR(255),
    photo_path VARCHAR(255) NULL,  -- stored in assets/uploads/photos/

    -- Document Flags
    has_marksheet TINYINT(1) DEFAULT 0,
    has_tc TINYINT(1) DEFAULT 0,
    has_aadhar TINYINT(1) DEFAULT 0,
    has_passport_photo TINYINT(1) DEFAULT 0,
    has_caste_cert TINYINT(1) DEFAULT 0,

    -- Remarks
    admin_remarks TEXT,

    status ENUM('pending', 'confirmed', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL,

    FOREIGN KEY (session_id) REFERENCES academic_sessions(id) ON DELETE SET NULL
);

-- ============================================================
-- 5. STUDENTS  (Confirmed students — auto-populated on confirm)
-- ============================================================
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admission_id INT NOT NULL UNIQUE,
    student_id VARCHAR(50) NOT NULL UNIQUE,     -- e.g. RMIMT-2026-BCA-001
    session_id INT NOT NULL,

    -- Core info (copied from admissions on confirm)
    student_name VARCHAR(150) NOT NULL,
    dob DATE,
    gender ENUM('male','female','other'),
    blood_group VARCHAR(5),
    category VARCHAR(20),
    phone VARCHAR(20),
    email VARCHAR(150),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),

    father_name VARCHAR(150),
    father_phone VARCHAR(20),
    mother_name VARCHAR(150),

    course VARCHAR(150) NOT NULL,
    previous_qualification VARCHAR(100),
    marks_percentage DECIMAL(5,2),
    photo_path VARCHAR(255) NULL,  -- passport-size photo path

    -- Assigned at enrolment
    roll_number VARCHAR(50),
    section VARCHAR(10),
    year_of_study TINYINT DEFAULT 1,

    status ENUM('active', 'inactive', 'graduated', 'dropped') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL,

    FOREIGN KEY (admission_id) REFERENCES admissions(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id)   REFERENCES academic_sessions(id)
);

-- ============================================================
-- 6. FEE STRUCTURES  (Locked per session — per course, per type)
-- ============================================================
CREATE TABLE IF NOT EXISTS fee_structures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,                   -- KEY: ties fee to a session
    course VARCHAR(150) NOT NULL,
    fee_type ENUM('tuition','hostel','exam','transport','library','other') NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    description VARCHAR(255) NULL,

    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL,

    FOREIGN KEY (session_id) REFERENCES academic_sessions(id),
    UNIQUE KEY uniq_fee (session_id, course, fee_type)
);

-- ============================================================
-- 7. FEE TRANSACTIONS  (Payments collected)
-- snapshot_amount stores the fee at the time of payment,
-- so changes to fee_structures don't affect past receipts.
-- ============================================================
CREATE TABLE IF NOT EXISTS fee_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admission_id INT NOT NULL,
    student_id INT NULL,                        -- references students.id
    session_id INT NOT NULL,
    receipt_number VARCHAR(50) NOT NULL UNIQUE,
    amount_paid DECIMAL(10,2) NOT NULL,
    fee_type ENUM('tuition','hostel','exam','transport','library','other','consolidated') DEFAULT 'consolidated',
    payment_mode ENUM('cash', 'online', 'cheque', 'dd') NOT NULL,
    transaction_reference VARCHAR(100),
    payment_date DATE NOT NULL,
    remarks TEXT,

    status ENUM('success', 'failed', 'refunded') DEFAULT 'success',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL,

    FOREIGN KEY (admission_id) REFERENCES admissions(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id)   REFERENCES academic_sessions(id)
);

-- ============================================================
-- 8. MEDIA
-- ============================================================
CREATE TABLE IF NOT EXISTS media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    media_type ENUM('campus', 'events') NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    updated_by INT NULL
);

-- ============================================================
-- SEED DATA
-- ============================================================
INSERT INTO users (username, password_hash, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin')
ON DUPLICATE KEY UPDATE id=id;
-- Default password: "password" (bcrypt). Change immediately after setup.

INSERT INTO academic_sessions (session_name, start_date, end_date, is_current) VALUES
('2026-2027', '2026-07-01', '2027-06-30', 1)
ON DUPLICATE KEY UPDATE id=id;
