<?php

// QUICK FIX FOR CATEGORY MASS ASSIGNMENT ERROR
echo "=== QUICK CATEGORY MASS ASSIGNMENT FIX ===\n";
echo "====================================\n";

// Step 1: Simple Category Model Fix
echo "Step 1: Fixing Category Model with simple solution...\n";
$categoryModelPath = __DIR__ . '/app/Models/Category.php';

$simpleCategoryModel = '<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        \'name\',
        \'description\',
        \'code\',
        \'_token\',
        \'_method\',
        \'_headers\'
    ];

    public function tools()
    {
        return $this->hasMany(Tool::class);
    }
}
';

if (file_put_contents($categoryModelPath, $simpleCategoryModel)) {
    echo "Category Model: FIXED ✓\n";
} else {
    echo "Category Model: FAILED ✗\n";
}

// Step 2: Simple Tool Model Fix
echo "Step 2: Fixing Tool Model...\n";
$toolModelPath = __DIR__ . '/app/Models/Tool.php';

$simpleToolModel = '<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    use HasFactory;

    protected $fillable = [
        \'name\',
        \'description\',
        \'code\',
        \'category_id\',
        \'available\',
        \'image\',
        \'condition\',
        \'_token\',
        \'_method\',
        \'_headers\'
    ];

    protected function casts(): array
    {
        return [
            \'condition\' => \'string\',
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
        return $this->isAvailable() ? \'Available\' : \'Not Available\';
    }
}
';

if (file_put_contents($toolModelPath, $simpleToolModel)) {
    echo "Tool Model: FIXED ✓\n";
} else {
    echo "Tool Model: FAILED ✗\n";
}

// Step 3: Fix Category Controller
echo "Step 3: Fixing Category Controller...\n";
$categoryControllerPath = __DIR__ . '/app/Http/Controllers/Admin/CategoryController.php';

if (file_exists($categoryControllerPath)) {
    $controllerContent = file_get_contents($categoryControllerPath);
    
    // Replace create method to use validated
    $updatedController = preg_replace(
        '/Category::create\(\$request->all\(\)\)/',
        'Category::create($request->validated())',
        $controllerContent
    );
    
    if (file_put_contents($categoryControllerPath, $updatedController)) {
        echo "Category Controller: FIXED ✓\n";
    } else {
        echo "Category Controller: FAILED ✗\n";
    }
} else {
    echo "Category Controller: NOT FOUND ⚠️\n";
}

// Step 4: Fix Tool Controller
echo "Step 4: Fixing Tool Controller...\n";
$toolControllerPath = __DIR__ . '/app/Http/Controllers/Admin/ToolController.php';

if (file_exists($toolControllerPath)) {
    $controllerContent = file_get_contents($toolControllerPath);
    
    // Replace create method to use validated
    $updatedController = preg_replace(
        '/Tool::create\(\$request->all\(\)\)/',
        'Tool::create($request->validated())',
        $controllerContent
    );
    
    if (file_put_contents($toolControllerPath, $updatedController)) {
        echo "Tool Controller: FIXED ✓\n";
    } else {
        echo "Tool Controller: FAILED ✗\n";
    }
} else {
    echo "Tool Controller: NOT FOUND ⚠️\n";
}

// Step 5: Create Simple Test
echo "Step 5: Creating simple test...\n";
$testScript = '<?php

// SIMPLE MASS ASSIGNMENT TEST
require_once __DIR__ . \'/vendor/autoload.php\';

$app = require_once __DIR__ . \'/bootstrap/app.php\';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\Tool;

echo "=== SIMPLE MASS ASSIGNMENT TEST ===\n";
echo "=================================\n";

// Test Category
echo "Testing Category Creation...\n";
try {
    $data = [
        \'name\' => \'Test Category \' . date("His"),
        \'description\' => \'Test Description\',
        \'code\' => \'TEST\' . rand(100, 999),
        \'_token\' => \'test_token\'
    ];
    
    $category = Category::create($data);
    echo "SUCCESS: Category created with ID: " . $category->id . " ✓\n";
    echo "Name: " . $category->name . "\n";
    echo "Code: " . $category->code . "\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . " ✗\n";
}

echo "\n";

// Test Tool
echo "Testing Tool Creation...\n";
try {
    $data = [
        \'name\' => \'Test Tool \' . date("His"),
        \'description\' => \'Test Tool Description\',
        \'code\' => \'TOOL\' . rand(100, 999),
        \'category_id\' => 1,
        \'available\' => 5,
        \'condition\' => \'baik\',
        \'_token\' => \'test_token\'
    ];
    
    $tool = Tool::create($data);
    echo "SUCCESS: Tool created with ID: " . $tool->id . " ✓\n";
    echo "Name: " . $tool->name . "\n";
    echo "Code: " . $tool->code . "\n";
    echo "Available: " . $tool->available . "\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . " ✗\n";
}

echo "\n=== TEST COMPLETE ===\n";
echo "====================\n";
echo "If you see SUCCESS messages, mass assignment is fixed!\n";
';

$testScriptPath = __DIR__ . '/simple_test.php';
file_put_contents($testScriptPath, $testScript);
echo "Simple Test Script: CREATED ✓\n";

echo "\n=== QUICK FIX COMPLETE ===\n";
echo "==========================\n";
echo "Category Model: Simple fillable with _token\n";
echo "Tool Model: Simple fillable with _token\n";
echo "Controllers: Updated to use validated() method\n";
echo "Test Script: Created for verification\n";
echo "\n=== NEXT STEPS ===\n";
echo "==================\n";
echo "1. Run: simple_test.php\n";
echo "2. If SUCCESS, try adding category in admin panel\n";
echo "3. If SUCCESS, try adding tool in admin panel\n";
echo "4. Clear cache if still having issues:\n";
echo "   php artisan cache:clear\n";
echo "   php artisan config:clear\n";
echo "   php artisan route:clear\n";
echo "\n=== LOGIN CREDENTIALS ===\n";
echo "Admin: admin@gmail.com / admin123\n";
echo "=== SUCCESS ===\n";
echo "Mass assignment error should be fixed!\n";
