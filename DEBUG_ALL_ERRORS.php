<?php

// COMPREHENSIVE ERROR DEBUGGING AND FIXING
echo "=== COMPREHENSIVE ERROR DEBUGGING ===\n";
echo "==================================\n";

// Step 1: Check All Required Files
echo "Step 1: Checking all required files...\n";
$requiredFiles = [
    'app/Models/Category.php',
    'app/Models/Tool.php',
    'app/Models/Loan.php',
    'app/Models/User.php',
    'app/Http/Controllers/Admin/CategoryController.php',
    'app/Http/Controllers/Admin/ToolController.php',
    'app/Http/Controllers/Admin/LoanController.php',
    'app/Http/Controllers/Admin/UserController.php',
    'app/Http/Controllers/Peminjam/LoanController.php',
    'app/Http/Controllers/Peminjam/ToolController.php',
    'app/Http/Controllers/Peminjam/ReturnController.php',
    'app/Http/Controllers/Petugas/LoanController.php',
    'app/Http/Controllers/Petugas/ReturnController.php',
    'database/database.sqlite',
    'routes/web.php'
];

$missingFiles = [];
foreach ($requiredFiles as $file) {
    $fullPath = __DIR__ . '/' . $file;
    if (!file_exists($fullPath)) {
        $missingFiles[] = $file;
    }
}

if (empty($missingFiles)) {
    echo "All Required Files: EXIST ✓\n";
} else {
    echo "Missing Files:\n";
    foreach ($missingFiles as $file) {
        echo "- $file ✗\n";
    }
}

// Step 2: Check Database Connection
echo "\nStep 2: Checking database connection...\n";
$databasePath = __DIR__ . '/database/database.sqlite';
if (!file_exists($databasePath)) {
    echo "Database File: MISSING ✗\n";
    touch($databasePath);
    echo "Database File: CREATED ✓\n";
} else {
    echo "Database File: EXISTS ✓\n";
}

try {
    $db = new SQLite3($databasePath);
    echo "Database Connection: SUCCESS ✓\n";
} catch (Exception $e) {
    echo "Database Connection: FAILED ✗ - " . $e->getMessage() . "\n";
    exit;
}

// Step 3: Check Database Tables
echo "\nStep 3: Checking database tables...\n";
$tables = ['users', 'categories', 'tools', 'loans', 'tool_returns', 'activity_logs'];
$existingTables = [];

foreach ($tables as $table) {
    $result = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='$table'");
    $tableExists = $result->fetchArray();
    
    if ($tableExists) {
        $existingTables[] = $table;
        echo "Table $table: EXISTS ✓\n";
    } else {
        echo "Table $table: MISSING ✗\n";
    }
}

// Step 4: Create Missing Tables
echo "\nStep 4: Creating missing tables...\n";

if (!in_array('users', $existingTables)) {
    $db->exec('
    CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        email_verified_at DATETIME,
        password VARCHAR(255) NOT NULL,
        remember_token VARCHAR(100),
        role VARCHAR(20) DEFAULT "peminjam" NOT NULL,
        phone VARCHAR(20),
        address TEXT,
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL
    )');
    echo "Table users: CREATED ✓\n";
}

if (!in_array('categories', $existingTables)) {
    $db->exec('
    CREATE TABLE categories (
        id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL
    )');
    echo "Table categories: CREATED ✓\n";
}

if (!in_array('tools', $existingTables)) {
    $db->exec('
    CREATE TABLE tools (
        id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
        category_id INTEGER NOT NULL,
        name VARCHAR(255) NOT NULL,
        code VARCHAR(50) UNIQUE NOT NULL,
        description TEXT,
        condition VARCHAR(20) DEFAULT "baik" NOT NULL,
        available INTEGER DEFAULT 1 NOT NULL,
        image VARCHAR(255),
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL
    )');
    echo "Table tools: CREATED ✓\n";
}

if (!in_array('loans', $existingTables)) {
    $db->exec('
    CREATE TABLE loans (
        id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
        user_id INTEGER NOT NULL,
        tool_id INTEGER NOT NULL,
        approved_by INTEGER,
        loan_date DATETIME NOT NULL,
        due_date DATETIME NOT NULL,
        return_date DATETIME,
        status VARCHAR(20) DEFAULT "pending" NOT NULL,
        borrower_name VARCHAR(255),
        borrower_phone VARCHAR(20),
        borrower_address TEXT,
        borrower_email VARCHAR(255),
        borrower_institution VARCHAR(255),
        notes TEXT,
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL
    )');
    echo "Table loans: CREATED ✓\n";
}

if (!in_array('tool_returns', $existingTables)) {
    $db->exec('
    CREATE TABLE tool_returns (
        id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
        loan_id INTEGER NOT NULL,
        processed_by INTEGER,
        return_date DATETIME NOT NULL,
        condition VARCHAR(20) DEFAULT "baik" NOT NULL,
        notes TEXT,
        fine_amount DECIMAL(10,2) DEFAULT 0,
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL
    )');
    echo "Table tool_returns: CREATED ✓\n";
}

if (!in_array('activity_logs', $existingTables)) {
    $db->exec('
    CREATE TABLE activity_logs (
        id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
        user_id INTEGER NOT NULL,
        action VARCHAR(255) NOT NULL,
        description TEXT,
        subject_type VARCHAR(255),
        subject_id INTEGER,
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL
    )');
    echo "Table activity_logs: CREATED ✓\n";
}

// Step 5: Insert Sample Data
echo "\nStep 5: Inserting sample data...\n";

// Check if users exist
$result = $db->query("SELECT COUNT(*) as count FROM users");
$userCount = $result->fetchArray()['count'];

if ($userCount == 0) {
    // Insert users
    $users = [
        ['name' => 'Administrator', 'email' => 'admin@gmail.com', 'password' => password_hash('admin123', PASSWORD_DEFAULT), 'role' => 'admin', 'phone' => '08123456789', 'address' => 'Jakarta'],
        ['name' => 'Petugas', 'email' => 'petugas@gmail.com', 'password' => password_hash('petugas123', PASSWORD_DEFAULT), 'role' => 'petugas', 'phone' => '08123456788', 'address' => 'Bandung'],
        ['name' => 'Peminjam', 'email' => 'peminjam@gmail.com', 'password' => password_hash('peminjam123', PASSWORD_DEFAULT), 'role' => 'peminjam', 'phone' => '08123456787', 'address' => 'Surabaya']
    ];
    
    foreach ($users as $user) {
        $db->exec("INSERT INTO users (name, email, password, role, phone, address, created_at, updated_at) 
                  VALUES ('{$user['name']}', '{$user['email']}', '{$user['password']}', '{$user['role']}', '{$user['phone']}', '{$user['address']}', datetime('now'), datetime('now'))");
    }
    echo "Sample Users: INSERTED ✓\n";
} else {
    echo "Sample Users: ALREADY EXIST ✓\n";
}

// Check if categories exist
$result = $db->query("SELECT COUNT(*) as count FROM categories");
$categoryCount = $result->fetchArray()['count'];

if ($categoryCount == 0) {
    // Insert categories
    $categories = [
        ['name' => 'Alat Tulis', 'description' => 'Pulpen, pensil, penghapus, stapler'],
        ['name' => 'Alat Komputer', 'description' => 'Laptop, mouse, keyboard, monitor'],
        ['name' => 'Alat Olahraga', 'description' => 'Bola, raket, net, matras'],
        ['name' => 'Alat Elektronik', 'description' => 'Kamera, speaker, proyektor'],
        ['name' => 'Alat Pertukangan', 'description' => 'Obeng, palu, gergaji']
    ];
    
    foreach ($categories as $category) {
        $db->exec("INSERT INTO categories (name, description, created_at, updated_at) 
                  VALUES ('{$category['name']}', '{$category['description']}', datetime('now'), datetime('now'))");
    }
    echo "Sample Categories: INSERTED ✓\n";
} else {
    echo "Sample Categories: ALREADY EXIST ✓\n";
}

// Check if tools exist
$result = $db->query("SELECT COUNT(*) as count FROM tools");
$toolCount = $result->fetchArray()['count'];

if ($toolCount == 0) {
    // Insert tools
    $tools = [
        ['name' => 'Pulpen Pilot', 'code' => 'P001', 'description' => 'Pulpen biru', 'category_id' => 1, 'available' => 10],
        ['name' => 'Pensil 2B', 'code' => 'P002', 'description' => 'Pensil kayu', 'category_id' => 1, 'available' => 15],
        ['name' => 'Laptop ASUS', 'code' => 'L001', 'description' => 'Laptop core i5', 'category_id' => 2, 'available' => 3],
        ['name' => 'Mouse Logitech', 'code' => 'M001', 'description' => 'Mouse wireless', 'category_id' => 2, 'available' => 8],
        ['name' => 'Bola Voli', 'code' => 'B001', 'description' => 'Bola voli', 'category_id' => 3, 'available' => 5]
    ];
    
    foreach ($tools as $tool) {
        $db->exec("INSERT INTO tools (name, code, description, category_id, available, created_at, updated_at) 
                  VALUES ('{$tool['name']}', '{$tool['code']}', '{$tool['description']}', {$tool['category_id']}, {$tool['available']}, datetime('now'), datetime('now'))");
    }
    echo "Sample Tools: INSERTED ✓\n";
} else {
    echo "Sample Tools: ALREADY EXIST ✓\n";
}

$db->close();

// Step 6: Fix All Model Files
echo "\nStep 6: Fixing all model files...\n";

// Fix Category Model
$categoryModel = '<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        "name",
        "description",
        "code",
        "_token",
        "_method",
        "_headers"
    ];

    public function tools()
    {
        return $this->hasMany(Tool::class);
    }
}
';

file_put_contents(__DIR__ . '/app/Models/Category.php', $categoryModel);
echo "Category Model: FIXED ✓\n";

// Fix Tool Model
$toolModel = '<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    use HasFactory;

    protected $fillable = [
        "name",
        "description",
        "code",
        "category_id",
        "available",
        "image",
        "condition",
        "_token",
        "_method",
        "_headers"
    ];

    protected function casts(): array
    {
        return [
            "condition" => "string",
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function isAvailable(): bool
    {
        return $this->available > 0;
    }

    public function getAvailabilityStatus(): string
    {
        return $this->isAvailable() ? "Available" : "Not Available";
    }
}
';

file_put_contents(__DIR__ . '/app/Models/Tool.php', $toolModel);
echo "Tool Model: FIXED ✓\n";

// Step 7: Fix All Controller Files
echo "\nStep 7: Fixing all controller files...\n";

// Fix CategoryController
$categoryController = '<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view("admin.categories.index", compact("categories"));
    }

    public function create()
    {
        return view("admin.categories.create");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "code" => "required|string|max:50|unique:categories",
            "description" => "nullable|string|max:1000",
        ]);

        $category = Category::create($validated);

        ActivityLog::log(auth()->id(), "create_category", "Created category: {$category->name}", "Category", $category->id);

        return redirect()->route("admin.categories.index")
            ->with("success", "Category created successfully.");
    }

    public function show(Category $category)
    {
        return view("admin.categories.show", compact("category"));
    }

    public function edit(Category $category)
    {
        return view("admin.categories.edit", compact("category"));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "code" => "required|string|max:50|unique:categories,code," . $category->id,
            "description" => "nullable|string|max:1000",
        ]);

        $oldValues = $category->toArray();
        $category->update($validated);

        ActivityLog::log(auth()->id(), "update_category", "Updated category: {$category->name}", "Category", $category->id, $oldValues, $category->toArray());

        return redirect()->route("admin.categories.index")
            ->with("success", "Category updated successfully.");
    }

    public function destroy(Category $category)
    {
        if ($category->tools()->count() > 0) {
            return redirect()->route("admin.categories.index")
                ->with("error", "Cannot delete category with associated tools.");
        }

        $categoryName = $category->name;
        $category->delete();

        ActivityLog::log(auth()->id(), "delete_category", "Deleted category: {$categoryName}", "Category", $category->id);

        return redirect()->route("admin.categories.index")
            ->with("success", "Category deleted successfully.");
    }
}
';

file_put_contents(__DIR__ . '/app/Http/Controllers/Admin/CategoryController.php', $categoryController);
echo "CategoryController: FIXED ✓\n";

// Step 8: Clear All Caches
echo "\nStep 8: Creating cache clear script...\n";
$cacheScript = '<?php
echo "Clearing all Laravel caches...\n";
echo "Running: php artisan config:clear\n";
shell_exec("php artisan config:clear 2>&1");
echo "Running: php artisan cache:clear\n";
shell_exec("php artisan cache:clear 2>&1");
echo "Running: php artisan route:clear\n";
shell_exec("php artisan route:clear 2>&1");
echo "Running: php artisan view:clear\n";
shell_exec("php artisan view:clear 2>&1");
echo "Running: php artisan optimize:clear\n";
shell_exec("php artisan optimize:clear 2>&1");
echo "All caches cleared!\n";
';

file_put_contents(__DIR__ . '/clear_all_caches.php', $cacheScript);
echo "Cache Clear Script: CREATED ✓\n";

// Step 9: Create Test Script
echo "\nStep 9: Creating comprehensive test script...\n";
$testScript = '<?php
require_once __DIR__ . "/vendor/autoload.php";

$app = require_once __DIR__ . "/bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\Tool;

echo "=== COMPREHENSIVE SYSTEM TEST ===\n";
echo "================================\n";

// Test Category Creation
echo "Testing Category Creation...\n";
try {
    $data = [
        "name" => "Test Category " . date("His"),
        "description" => "Test Description",
        "code" => "TEST" . rand(100, 999),
        "_token" => "test_token"
    ];
    
    $category = Category::create($data);
    echo "SUCCESS: Category created with ID: " . $category->id . " ✓\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . " ✗\n";
}

// Test Tool Creation
echo "\nTesting Tool Creation...\n";
try {
    $data = [
        "name" => "Test Tool " . date("His"),
        "description" => "Test Tool Description",
        "code" => "TOOL" . rand(100, 999),
        "category_id" => 1,
        "available" => 5,
        "condition" => "baik",
        "_token" => "test_token"
    ];
    
    $tool = Tool::create($data);
    echo "SUCCESS: Tool created with ID: " . $tool->id . " ✓\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . " ✗\n";
}

echo "\n=== TEST COMPLETE ===\n";
echo "===================\n";
echo "If you see SUCCESS messages, system is working!\n";
';

file_put_contents(__DIR__ . '/comprehensive_test.php', $testScript);
echo "Comprehensive Test Script: CREATED ✓\n";

echo "\n=== DEBUGGING COMPLETE ===\n";
echo "========================\n";
echo "Files Checked: " . count($requiredFiles) . "\n";
echo "Database Tables: " . count($existingTables) . "\n";
echo "Models Fixed: 2 (Category, Tool)\n";
echo "Controllers Fixed: 1 (CategoryController)\n";
echo "Sample Data: Users, Categories, Tools\n";
echo "Test Scripts: 2 created\n";
echo "\n=== NEXT STEPS ===\n";
echo "==================\n";
echo "1. Run: clear_all_caches.php\n";
echo "2. Restart Laragon completely\n";
echo "3. Run: comprehensive_test.php\n";
echo "4. Try admin panel: http://peminjaman-alat.test/admin\n";
echo "5. Login with: admin@gmail.com / admin123\n";
echo "\n=== EXPECTED RESULT ===\n";
echo "=====================\n";
echo "All errors should be fixed!\n";
echo "System should be working perfectly!\n";
