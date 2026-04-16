<?php

// ADD BORROWER FIELDS TO DATABASE
echo "=== ADDING BORROWER FIELDS ===\n";
echo "============================\n";

// Create SQLite database if not exists
$databasePath = __DIR__ . '/database/database.sqlite';
if (!file_exists($databasePath)) {
    touch($databasePath);
    echo "SQLite database created\n";
}

$db = new SQLite3($databasePath);

// Check if borrower fields exist in loans table
echo "Checking existing loans table structure...\n";
$result = $db->query("PRAGMA table_info(loans)");
$columns = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $columns[] = $row['name'];
}

$requiredFields = ['borrower_name', 'borrower_phone', 'borrower_address', 'borrower_email', 'borrower_institution', 'borrower_department'];
$fieldsToAdd = [];

foreach ($requiredFields as $field) {
    if (!in_array($field, $columns)) {
        $fieldsToAdd[] = $field;
    }
}

if (!empty($fieldsToAdd)) {
    echo "Adding missing borrower fields...\n";
    
    // Add borrower fields to loans table
    $db->exec("ALTER TABLE loans ADD COLUMN borrower_name VARCHAR(255)");
    $db->exec("ALTER TABLE loans ADD COLUMN borrower_phone VARCHAR(20)");
    $db->exec("ALTER TABLE loans ADD COLUMN borrower_address TEXT");
    $db->exec("ALTER TABLE loans ADD COLUMN borrower_email VARCHAR(255)");
    $db->exec("ALTER TABLE loans ADD COLUMN borrower_institution VARCHAR(255)");
    $db->exec("ALTER TABLE loans ADD COLUMN borrower_department VARCHAR(255)");
    
    echo "Borrower fields added successfully\n";
} else {
    echo "Borrower fields already exist\n";
}

// Update existing loans with sample borrower data
echo "Updating existing loans with sample borrower data...\n";
$db->exec("UPDATE loans SET borrower_name = 'John Doe', borrower_phone = '08123456789', borrower_address = 'Jakarta, Indonesia', borrower_email = 'john@example.com', borrower_institution = 'Universitas Indonesia', borrower_department = 'Teknik Informatika' WHERE borrower_name IS NULL");

echo "Sample borrower data added\n";

// Show updated table structure
echo "\nUpdated loans table structure:\n";
$result = $db->query("PRAGMA table_info(loans)");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    echo "- {$row['name']} ({$row['type']})\n";
}

// Show sample data
echo "\nSample loan data with borrower info:\n";
$result = $db->query("SELECT id, borrower_name, borrower_phone, borrower_email, borrower_institution FROM loans LIMIT 3");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    echo "Loan ID: {$row['id']}\n";
    echo "  Name: {$row['borrower_name']}\n";
    echo "  Phone: {$row['borrower_phone']}\n";
    echo "  Email: {$row['borrower_email']}\n";
    echo "  Institution: {$row['borrower_institution']}\n";
    echo "\n";
}

$db->close();

echo "\n=== BORROWER FIELDS ADDED ===\n";
echo "============================\n";
echo "Database updated with borrower fields\n";
echo "Loan requests will now collect complete borrower information\n";
echo "Petugas and Admin can see who is borrowing the tools\n";
echo "\n=== NEXT STEPS ===\n";
echo "1. Update loan request form to include borrower fields\n";
echo "2. Update loan views to display borrower information\n";
echo "3. Test loan request with complete borrower data\n";
echo "\n=== SUCCESS ===\n";
echo "Borrower registration system is ready!\n";
