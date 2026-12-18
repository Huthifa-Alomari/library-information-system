-- Library Information System: database schema
-- Import with:  mysql -u USER -p DB_NAME < sql/schema.sql

CREATE TABLE Admin (
    AdminID  INT AUTO_INCREMENT PRIMARY KEY,
    email    VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL          -- password_hash() output
);

CREATE TABLE Borrower (
    Num      INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    phone    VARCHAR(20)  NOT NULL,
    Bdate    DATE         NOT NULL,
    email    VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL          -- password_hash() output
);

CREATE TABLE Book (
    ID        INT PRIMARY KEY,
    Title     VARCHAR(200) NOT NULL,
    Publisher VARCHAR(100),
    edition   VARCHAR(50),
    price     DECIMAL(8, 2)
);

CREATE TABLE Loan (
    LoanID   INT AUTO_INCREMENT PRIMARY KEY,
    ID       INT  NOT NULL,
    Num      INT  NOT NULL,
    out_date DATE NOT NULL,
    due_date DATE NOT NULL,
    FOREIGN KEY (ID)  REFERENCES Book(ID)      ON DELETE CASCADE,
    FOREIGN KEY (Num) REFERENCES Borrower(Num) ON DELETE CASCADE
);

CREATE TABLE Sell (
    SellID INT AUTO_INCREMENT PRIMARY KEY,
    ID     INT  NOT NULL,
    Num    INT  NOT NULL,
    Sdate  DATE NOT NULL,
    FOREIGN KEY (ID)  REFERENCES Book(ID)      ON DELETE CASCADE,
    FOREIGN KEY (Num) REFERENCES Borrower(Num) ON DELETE CASCADE
);

-- Demo admin account. Email: admin@library.com, password: admin1 (for a local demo only)
INSERT INTO Admin (email, password) VALUES ('admin@library.com', '$2y$10$WvXFepLVtzy5EcSjqqzrnuYdaNpC.kWptUVCqqpMvrTz80f7FeWby');
