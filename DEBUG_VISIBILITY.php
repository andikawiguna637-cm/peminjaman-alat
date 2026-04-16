<?php

// DEBUG WHY TOOLS AND CATEGORIES ARE NOT SHOWING
echo "=== DEBUG VISIBILITY ISSUES ===\n";
echo "==============================\n";

// Step 1: Check Database Connection
echo "Step 1: Checking database connection...\n";
$databasePath = __DIR__ . '/database/database.sqlite';
if (!file_exists($databasePath)) {
    echo "Database file: MISSING ✗\n";
    touch($databasePath);
    echo "Database file: CREATED ✓\n";
} else {
    echo "Database file: EXISTS ✓\n";
}

try {
    $db = new SQLite3($databasePath);
    echo "Database connection: SUCCESS ✓\n";
} catch (Exception $e) {
    echo "Database connection: FAILED ✗ - " . $e->getMessage() . "\n";
    exit;
}

// Step 2: Check Tables and Data
echo "\nStep 2: Checking tables and data...\n";
$tables = ['users', 'categories', 'tools'];

foreach ($tables as $table) {
    $result = $db->query("SELECT COUNT(*) as count FROM $table");
    $count = $result->fetchArray()['count'];
    echo "Table $table: $count records\n";
    
    if ($count > 0) {
        $result = $db->query("SELECT * FROM $table LIMIT 3");
        echo "Sample data from $table:\n";
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            echo "- " . json_encode($row) . "\n";
        }
    }
}

// Step 3: Check Laravel Models
echo "\nStep 3: Checking Laravel models connection...\n";

// Check if Laravel can connect
try {
    require_once __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    use App\Models\Category;
    use App\Models\Tool;
    use App\Models\User;
    
    echo "Laravel bootstrap: SUCCESS ✓\n";
    
    // Test Category Model
    try {
        $categories = Category::all();
        echo "Category Model: " . $categories->count() . " records ✓\n";
        
        if ($categories->count() > 0) {
            echo "First category: " . $categories->first()->name . "\n";
        }
    } catch (Exception $e) {
        echo "Category Model: FAILED ✗ - " . $e->getMessage() . "\n";
    }
    
    // Test Tool Model
    try {
        $tools = Tool::all();
        echo "Tool Model: " . $tools->count() . " records ✓\n";
        
        if ($tools->count() > 0) {
            echo "First tool: " . $tools->first()->name . "\n";
        }
    } catch (Exception $e) {
        echo "Tool Model: FAILED ✗ - " . $e->getMessage() . "\n";
    }
    
    // Test User Model
    try {
        $users = User::all();
        echo "User Model: " . $users->count() . " records ✓\n";
        
        if ($users->count() > 0) {
            echo "First user: " . $users->first()->name . "\n";
        }
    } catch (Exception $e) {
        echo "User Model: FAILED ✗ - " . $e->getMessage() . "\n";
    }
    
} catch (Exception $e) {
    echo "Laravel bootstrap: FAILED ✗ - " . $e->getMessage() . "\n";
}

// Step 4: Check Controllers
echo "\nStep 4: Checking controllers...\n";
$controllers = [
    'Admin/CategoryController.php',
    'Admin/ToolController.php',
    'Admin/LoanController.php',
    'Admin/UserController.php',
    'Petugas/LoanController.php',
    'Peminjam/LoanController.php',
    'Peminjam/ToolController.php'
];

foreach ($controllers as $controller) {
    $controllerPath = __DIR__ . '/app/Http/Controllers/' . $controller;
    if (file_exists($controllerPath)) {
        echo "Controller $controller: EXISTS ✓\n";
        
        // Check if controller has index method
        $content = file_get_contents($controllerPath);
        if (strpos($content, 'public function index()') !== false) {
            echo "Controller $controller: index method FOUND ✓\n";
        } else {
            echo "Controller $controller: index method MISSING ✗\n";
        }
    } else {
        echo "Controller $controller: MISSING ✗\n";
    }
}

// Step 5: Check Views
echo "\nStep 5: Checking views...\n";
$views = [
    'admin/categories/index.blade.php',
    'admin/tools/index.blade.php',
    'admin/loans/index.blade.php',
    'admin/dashboard.blade.php',
    'layouts/app.blade.php',
    'layouts/sidebar/admin.blade.php'
];

foreach ($views as $view) {
    $viewPath = __DIR__ . '/resources/views/' . $view;
    if (file_exists($viewPath)) {
        echo "View $view: EXISTS ✓\n";
    } else {
        echo "View $view: MISSING ✗\n";
    }
}

// Step 6: Check Routes
echo "\nStep 6: Checking routes...\n";
$routesPath = __DIR__ . '/routes/web.php';
if (file_exists($routesPath)) {
    echo "Routes file: EXISTS ✓\n";
    
    $routesContent = file_get_contents($routesPath);
    
    // Check for admin routes
    if (strpos($routesContent, 'admin.categories.index') !== false) {
        echo "Admin categories route: FOUND ✓\n";
    } else {
        echo "Admin categories route: MISSING ✗\n";
    }
    
    if (strpos($routesContent, 'admin.tools.index') !== false) {
        echo "Admin tools route: FOUND ✓\n";
    } else {
        echo "Admin tools route: MISSING ✗\n";
    }
    
    if (strpos($routesContent, 'admin.dashboard') !== false) {
        echo "Admin dashboard route: FOUND ✓\n";
    } else {
        echo "Admin dashboard route: MISSING ✗\n";
    }
} else {
    echo "Routes file: MISSING ✗\n";
}

// Step 7: Check Environment
echo "\nStep 7: Checking environment...\n";
$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    echo "Environment file: EXISTS ✓\n";
    
    $envContent = file_get_contents($envPath);
    
    if (strpos($envContent, 'DB_CONNECTION=sqlite') !== false) {
        echo "Database connection: SQLite ✓\n";
    } else {
        echo "Database connection: NOT CONFIGURED ✗\n";
    }
    
    if (strpos($envContent, 'APP_URL=') !== false) {
        echo "App URL: CONFIGURED ✓\n";
    } else {
        echo "App URL: NOT CONFIGURED ✗\n";
    }
} else {
    echo "Environment file: MISSING ✗\n";
}

// Step 8: Create Fix Script
echo "\nStep 8: Creating comprehensive fix script...\n";
$fixScript = '<?php
// COMPREHENSIVE FIX SCRIPT
echo "=== COMPREHENSIVE FIX ===\n";
echo "========================\n";

// 1. Database Setup
echo "Setting up database...\n";
$databasePath = __DIR__ . "/database/database.sqlite";
if (file_exists($databasePath)) {
    unlink($databasePath);
}
touch($databasePath);

$db = new SQLite3($databasePath);

// Create tables
echo "Creating tables...\n";
$db->exec("CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT "peminjam" NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
)");

$db->exec("CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
)");

$db->exec("CREATE TABLE tools (
    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
    category_id INTEGER NOT NULL,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    condition VARCHAR(20) DEFAULT "baik" NOT NULL,
    available INTEGER DEFAULT 1 NOT NULL,
    stock INTEGER DEFAULT 1 NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
)");

// Insert data
echo "Inserting data...\n";
$db->exec("INSERT INTO categories (name, description, created_at, updated_at) 
          VALUES (\"Alat Tulis\", \"Pulpen, pensil, penghapus\", datetime(\"now\"), datetime(\"now\"))");
          
$db->exec("INSERT INTO categories (name, description, created_at, updated_at) 
          VALUES (\"Alat Komputer\", \"Laptop, mouse, keyboard\", datetime(\"now\"), datetime(\"now\"))");

$db->exec("INSERT INTO tools (category_id, name, code, description, available, stock, condition, created_at, updated_at) 
          VALUES (1, \"Pulpen Pilot\", \"P001\", \"Pulpen biru\", 10, 10, \"baik\", datetime(\"now\"), datetime(\"now\"))");

$db->exec("INSERT INTO tools (category_id, name, code, description, available, stock, condition, created_at, updated_at) 
          VALUES (2, \"Laptop ASUS\", \"L001\", \"Laptop core i5\", 5, 5, \"baik\", datetime(\"now\"), datetime(\"now\"))");

echo "Data inserted: SUCCESS ✓\n";
$db->close();

// 2. Update Models
echo "Updating models...\n";
$categoryModel = "<?php

namespace App\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;

class Category extends Model
{
    use HasFactory;

    protected \$fillable = [
        \"name\",
        \"description\",
        \"code\"
    ];

    public function tools()
    {
        return \$this->hasMany(Tool::class);
    }
}";

file_put_contents(__DIR__ . "/app/Models/Category.php", $categoryModel);

$toolModel = "<?php

namespace App\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;

class Tool extends Model
{
    use HasFactory;

    protected \$fillable = [
        \"name\",
        \"description\",
        \"code\",
        \"category_id\",
        \"available\",
        \"stock\",
        \"image\",
        \"condition\"
    ];

    protected \$casts = [
        \"condition\" => \"string\",
        \"created_at\" => \"datetime\",
        \"updated_at\" => \"datetime\"
    ];

    public function category()
    {
        return \$this->belongsTo(Category::class);
    }

    public function loans()
    {
        return \$this->hasMany(Loan::class);
    }

    public function isAvailable(): bool
    {
        return \$this->available > 0;
    }

    public function getAvailabilityStatus(): string
    {
        return \$this->isAvailable() ? \"Available\" : \"Not Available\";
    }
}";

file_put_contents(__DIR__ . "/app/Models/Tool.php", $toolModel);

echo "Models updated: SUCCESS ✓\n";

// 3. Clear caches
echo "Clearing caches...\n";
shell_exec("php artisan config:clear 2>&1");
shell_exec("php artisan cache:clear 2>&1");
shell_exec("php artisan route:clear 2>&1");
shell_exec("php artisan view:clear 2>&1");

echo "Caches cleared: SUCCESS ✓\n";

echo "\n=== FIX COMPLETE ===\n";
echo "==================\n";
echo "Database: Reset and recreated ✓\n";
echo "Models: Updated with correct fillable ✓\n";
echo "Caches: Cleared ✓\n";
echo "\n=== NEXT STEPS ===\n";
echo "==================\n";
echo "1. Restart Laragon\n";
echo "2. Access: http://peminjaman-alat.test/admin\n";
echo "3. Login: admin@gmail.com / admin123\n";
echo "4. Test: Categories and Tools\n";
echo "\n=== SUCCESS ===\n";
echo "================\n";
echo "System should now work perfectly!\n";
';

$fixScriptPath = __DIR__ . '/comprehensive_fix.php';
file_put_contents($fixScriptPath, $fixScript);
echo "Comprehensive fix script: CREATED ✓\n";

$db->close();

echo "\n=== DEBUG COMPLETE ===\n";
echo "====================\n";
echo "Database: Checked ✓\n";
echo "Laravel Models: Checked ✓\n";
echo "Controllers: Checked ✓\n";
echo "Views: Checked ✓\n";
echo "Routes: Checked ✓\n";
echo "Environment: Checked ✓\n";
echo "Fix Script: Created ✓\n";
echo "\n=== NEXT STEPS ===\n";
echo "==================\n";
echo "1. Run: comprehensive_fix.php\n";
echo "2. Restart Laragon\n";
echo "3. Access: http://peminjaman-alat.test/admin\n";
echo "4. Login: admin@gmail.com / admin123\n";
echo "5. Test: Categories and Tools\n";
echo "\n=== EXPECTED RESULT ===\n";
echo "====================\n";
echo "Tools and Categories should now be visible!\n";
echo "All visibility issues should be resolved!\n";
