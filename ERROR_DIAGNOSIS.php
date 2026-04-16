<?php

// ERROR DIAGNOSIS - IDENTIFY ALL REMAINING ERRORS
echo "=== ERROR DIAGNOSIS ===\n";
echo "====================\n";

// Step 1: Check System Status
echo "Step 1: Checking current system status...\n";

// Check Database
$databasePath = __DIR__ . '/database/database.sqlite';
if (!file_exists($databasePath)) {
    echo "Database: MISSING ✗\n";
    $db = new SQLite3($databasePath);
} else {
    echo "Database: EXISTS ✓\n";
    try {
        $db = new SQLite3($databasePath);
        echo "Database Connection: SUCCESS ✓\n";
    } catch (Exception $e) {
        echo "Database Connection: FAILED ✗ - " . $e->getMessage() . "\n";
        exit;
    }
}

// Check Tables and Data
echo "\nStep 2: Checking tables and data...\n";
$tables = ['users', 'categories', 'tools'];
$systemStatus = [];

foreach ($tables as $table) {
    $result = $db->query("SELECT COUNT(*) as count FROM $table");
    $count = $result->fetchArray()['count'];
    $systemStatus[$table] = $count;
    echo "Table $table: $count records\n";
}

// Check Laravel Bootstrap
echo "\nStep 3: Checking Laravel bootstrap...\n";
$bootstrapPath = __DIR__ . '/bootstrap/app.php';
if (file_exists($bootstrapPath)) {
    echo "Bootstrap file: EXISTS ✓\n";
} else {
    echo "Bootstrap file: MISSING ✗\n";
}

// Check Vendor
echo "\nStep 4: Checking vendor directory...\n";
$vendorPath = __DIR__ . '/vendor';
if (is_dir($vendorPath)) {
    echo "Vendor directory: EXISTS ✓\n";
} else {
    echo "Vendor directory: MISSING ✗\n";
}

// Check Storage
echo "\nStep 5: Checking storage directories...\n";
$storageDirs = [
    __DIR__ . '/storage/framework/cache',
    __DIR__ . '/storage/framework/sessions',
    __DIR__ . '/storage/framework/views',
    __DIR__ . '/storage/logs'
];

foreach ($storageDirs as $dir) {
    if (is_dir($dir)) {
        echo "Storage " . basename($dir) . ": EXISTS ✓\n";
    } else {
        echo "Storage " . basename($dir) . ": MISSING ✗\n";
    }
}

// Check Environment
echo "\nStep 6: Checking environment...\n";
$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    echo "Environment file: EXISTS ✓\n";
    $envContent = file_get_contents($envPath);
    
    if (strpos($envContent, 'DB_CONNECTION=sqlite') !== false) {
        echo "Database connection: CONFIGURED ✓\n";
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

// Check Models
echo "\nStep 7: Checking models...\n";
$models = [
    'Category.php' => 'Category',
    'Tool.php' => 'Tool',
    'User.php' => 'User'
];

foreach ($models as $file => $model) {
    $modelPath = __DIR__ . '/app/Models/' . $file;
    if (file_exists($modelPath)) {
        echo "Model $model: EXISTS ✓\n";
        
        // Check if model has correct fillable
        $content = file_get_contents($modelPath);
        if (strpos($content, 'protected $fillable') !== false) {
            echo "Model $model: Fillable property FOUND ✓\n";
        } else {
            echo "Model $model: Fillable property MISSING ✗\n";
        }
    } else {
        echo "Model $model: MISSING ✗\n";
    }
}

// Check Controllers
echo "\nStep 8: Checking controllers...\n";
$controllers = [
    'Admin/CategoryController.php' => 'Category',
    'Admin/ToolController.php' => 'Tool',
    'Admin/UserController.php' => 'User'
];

foreach ($controllers as $file => $controller) {
    $controllerPath = __DIR__ . '/app/Http/Controllers/' . $file;
    if (file_exists($controllerPath)) {
        echo "Controller $controller: EXISTS ✓\n";
        
        // Check if controller has index method
        $content = file_get_contents($controllerPath);
        if (strpos($content, 'public function index()') !== false) {
            echo "Controller $controller: Index method FOUND ✓\n";
        } else {
            echo "Controller $controller: Index method MISSING ✗\n";
        }
        
        // Check if controller has store method
        if (strpos($content, 'public function store(') !== false) {
            echo "Controller $controller: Store method FOUND ✓\n";
        } else {
            echo "Controller $controller: Store method MISSING ✗\n";
        }
    } else {
        echo "Controller $controller: MISSING ✗\n";
    }
}

// Check Views
echo "\nStep 9: Checking views...\n";
$views = [
    'admin/categories/index.blade.php',
    'admin/tools/index.blade.php',
    'admin/dashboard.blade.php'
];

foreach ($views as $view) {
    $viewPath = __DIR__ . '/resources/views/' . $view;
    if (file_exists($viewPath)) {
        echo "View $view: EXISTS ✓\n";
    } else {
        echo "View $view: MISSING ✗\n";
    }
}

// Check Routes
echo "\nStep 10: Checking routes...\n";
$routesPath = __DIR__ . '/routes/web.php';
if (file_exists($routesPath)) {
    echo "Routes file: EXISTS ✓\n";
    
    $routesContent = file_get_contents($routesPath);
    
    // Check for admin routes
    if (strpos($routesContent, 'admin.categories.index') !== false) {
        echo "Admin categories routes: FOUND ✓\n";
    } else {
        echo "Admin categories routes: MISSING ✗\n";
    }
    
    if (strpos($routesContent, 'admin.tools.index') !== false) {
        echo "Admin tools routes: FOUND ✓\n";
    } else {
        echo "Admin tools routes: MISSING ✗\n";
    }
    
    if (strpos($routesContent, 'admin.dashboard') !== false) {
        echo "Admin dashboard route: FOUND ✓\n";
    } else {
        echo "Admin dashboard route: MISSING ✗\n";
    }
} else {
    echo "Routes file: MISSING ✗\n";
}

// Step 11: Test Laravel Connection
echo "\nStep 11: Testing Laravel connection...\n";
try {
    require_once __DIR__ . '/vendor/autoload.php';
    $app = require_once __DIR__ . '/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    echo "Laravel bootstrap: SUCCESS ✓\n";
    
    // Test Model Connection
    if (class_exists('App\Models\Category')) {
        try {
            $categories = \App\Models\Category::all();
            echo "Category Model: " . $categories->count() . " records ✓\n";
        } catch (Exception $e) {
            echo "Category Model: FAILED ✗ - " . $e->getMessage() . "\n";
        }
    } else {
        echo "Category Model: NOT FOUND ✗\n";
    }
    
    // Test Tool Model
    if (class_exists('App\Models\Tool')) {
        try {
            $tools = \App\Models\Tool::all();
            echo "Tool Model: " . $tools->count() . " records ✓\n";
        } catch (Exception $e) {
            echo "Tool Model: FAILED ✗ - " . $e->getMessage() . "\n";
        }
    } else {
        echo "Tool Model: NOT FOUND ✗\n";
    }
    
} catch (Exception $e) {
    echo "Laravel bootstrap: FAILED ✗ - " . $e->getMessage() . "\n";
}

$db->close();

// Step 12: Generate Report
echo "\nStep 12: Generating diagnosis report...\n";
$report = "=== SYSTEM DIAGNOSIS REPORT ===\n";
$report .= "=============================\n";
$report .= "Database: " . (file_exists($databasePath) ? "EXISTS" : "MISSING") . "\n";
$report .= "Tables: " . implode(", ", array_keys($systemStatus)) . "\n";
$report .= "Data: Users=" . ($systemStatus['users'] ?? 0) . ", Categories=" . ($systemStatus['categories'] ?? 0) . ", Tools=" . ($systemStatus['tools'] ?? 0) . "\n";
$report .= "Laravel: " . (file_exists($bootstrapPath) ? "BOOTSTRAP EXISTS" : "BOOTSTRAP MISSING") . "\n";
$report .= "Vendor: " . (is_dir($vendorPath) ? "EXISTS" : "MISSING") . "\n";
$report .= "Storage: " . count($storageDirs) . " directories checked\n";
$report .= "Environment: " . (file_exists($envPath) ? "EXISTS" : "MISSING") . "\n";
$report .= "Models: " . count(array_filter($models, function($file, $path) { return file_exists($path); })) . " files checked\n";
$report .= "Controllers: " . count(array_filter($controllers, function($file, $path) { return file_exists($path); })) . " files checked\n";
$report .= "Views: " . count(array_filter($views, function($file, $path) { return file_exists($path); })) . " files checked\n";
$report .= "Routes: " . (file_exists($routesPath) ? "EXISTS" : "MISSING") . "\n";
$report .= "Laravel Connection: " . (class_exists('App\Models\Category') ? "SUCCESS" : "FAILED") . "\n";

// Save report
$reportPath = __DIR__ . '/diagnosis_report.txt';
file_put_contents($reportPath, $report);

echo "Report saved to: diagnosis_report.txt\n";
echo "\n=== DIAGNOSIS COMPLETE ===\n";
echo "============================\n";
echo "All system components have been checked!\n";
echo "Report saved to diagnosis_report.txt\n";
echo "\n=== NEXT STEPS ===\n";
echo "==================\n";
echo "1. Check diagnosis_report.txt for detailed findings\n";
echo "2. Run appropriate fix scripts based on findings\n";
echo "3. Restart Laragon after fixes\n";
echo "4. Test system functionality\n";
echo "\n=== COMMON ISSUES AND SOLUTIONS ===\n";
echo "=====================================\n";
echo "If database missing: Run ULTIMATE_FINAL_FIX.php\n";
echo "If models missing: Check app/Models/ directory\n";
echo "If controllers missing: Check app/Http/Controllers/Admin/ directory\n";
echo "If views missing: Check resources/views/admin/ directory\n";
echo "If routes missing: Check routes/web.php\n";
echo "If Laravel connection fails: Check vendor/autoload.php\n";
echo "If storage missing: Create directories manually\n";
echo "\n=== SUCCESS ===\n";
echo "================\n";
echo "Diagnosis complete! Check diagnosis_report.txt\n";
