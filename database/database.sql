-- Create users table
CREATE TABLE IF NOT EXISTS "users" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "email" VARCHAR(255) UNIQUE NOT NULL,
    "email_verified_at" DATETIME,
    "password" VARCHAR(255) NOT NULL,
    "remember_token" VARCHAR(100),
    "role" VARCHAR(20) DEFAULT 'peminjam' NOT NULL,
    "phone" VARCHAR(20),
    "address" TEXT,
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL
);

-- Create categories table
CREATE TABLE IF NOT EXISTS "categories" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "description" TEXT,
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL
);

-- Create tools table
CREATE TABLE IF NOT EXISTS "tools" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "category_id" INTEGER NOT NULL,
    "name" VARCHAR(255) NOT NULL,
    "code" VARCHAR(50) UNIQUE NOT NULL,
    "description" TEXT,
    "condition" VARCHAR(20) DEFAULT 'baik' NOT NULL,
    "available" INTEGER DEFAULT 1 NOT NULL,
    "image" VARCHAR(255),
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL,
    FOREIGN KEY ("category_id") REFERENCES "categories" ("id")
);

-- Create loans table
CREATE TABLE IF NOT EXISTS "loans" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "user_id" INTEGER NOT NULL,
    "tool_id" INTEGER NOT NULL,
    "approved_by" INTEGER,
    "loan_date" DATETIME NOT NULL,
    "due_date" DATETIME NOT NULL,
    "return_date" DATETIME,
    "status" VARCHAR(20) DEFAULT 'pending' NOT NULL,
    "notes" TEXT,
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL,
    FOREIGN KEY ("user_id") REFERENCES "users" ("id"),
    FOREIGN KEY ("tool_id") REFERENCES "tools" ("id"),
    FOREIGN KEY ("approved_by") REFERENCES "users" ("id")
);

-- Create activity_logs table
CREATE TABLE IF NOT EXISTS "activity_logs" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "user_id" INTEGER NOT NULL,
    "action" VARCHAR(255) NOT NULL,
    "description" TEXT,
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL,
    FOREIGN KEY ("user_id") REFERENCES "users" ("id")
);

-- Create tool_returns table
CREATE TABLE IF NOT EXISTS "tool_returns" (
    "id" INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    "loan_id" INTEGER NOT NULL,
    "processed_by" INTEGER NOT NULL,
    "return_date" DATETIME NOT NULL,
    "condition" VARCHAR(20) DEFAULT 'baik' NOT NULL,
    "notes" TEXT,
    "created_at" DATETIME NOT NULL,
    "updated_at" DATETIME NOT NULL,
    FOREIGN KEY ("loan_id") REFERENCES "loans" ("id"),
    FOREIGN KEY ("processed_by") REFERENCES "users" ("id")
);

-- Insert default categories
INSERT OR REPLACE INTO "categories" ("id", "name", "description", "created_at", "updated_at") VALUES
(1, 'Alat Tulis', 'Pulpen, pensil, penghapus, dll', datetime('now'), datetime('now')),
(2, 'Alat Komputer', 'Laptop, mouse, keyboard, dll', datetime('now'), datetime('now')),
(3, 'Alat Olahraga', 'Bola, raket, net, dll', datetime('now'), datetime('now'));

-- Insert default tools
INSERT OR REPLACE INTO "tools" ("id", "category_id", "name", "code", "description", "condition", "available", "created_at", "updated_at") VALUES
(1, 1, 'Pulpen Pilot', 'P001', 'Pulpen biru tinta hitam', 'baik', 5, datetime('now'), datetime('now')),
(2, 1, 'Pensil 2B', 'P002', 'Pensil kayu standar', 'baik', 10, datetime('now'), datetime('now')),
(3, 2, 'Laptop ASUS', 'L001', 'Laptop core i5 RAM 8GB', 'baik', 2, datetime('now'), datetime('now')),
(4, 2, 'Mouse Logitech', 'M001', 'Mouse wireless', 'baik', 3, datetime('now'), datetime('now'));

-- Insert default users with hashed passwords
INSERT OR REPLACE INTO "users" ("id", "name", "email", "password", "role", "phone", "address", "created_at", "updated_at") VALUES
(1, 'Administrator Sistem', 'admin@gmail.com', '$2y$12$Q9jGzJzQKQKQKQKQKQKOzGzJzQKQKQKQKQKQKOzGzJzQKQKQKQKQKQKOz', 'admin', '08123456789', 'Jakarta, Indonesia', datetime('now'), datetime('now')),
(2, 'Petugas Peminjaman', 'petugas@gmail.com', '$2y$12$Q9jGzJzQKQKQKQKQKOzGzJzQKQKQKQKQKQKOzGzJzQKQKQKQKQKQKOz', 'petugas', '08123456788', 'Bandung, Indonesia', datetime('now'), datetime('now')),
(3, 'Peminjam Alat', 'peminjam@gmail.com', '$2y$12$Q9jGzJzQKQKQKQKQKOzGzJzQKQKQKQKQKQKOzGzJzQKQKQKQKQKQKOz', 'peminjam', '08123456787', 'Surabaya, Indonesia', datetime('now'), datetime('now'));
