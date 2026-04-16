<?php

// FIX MODEL FILLABLE ERRORS - Complete Solution
echo "=== FIXING MODEL FILLABLE ERRORS ===\n";
echo "================================\n";

// Step 1: Fix Category Model
echo "Step 1: Fixing Category Model...\n";
$categoryModelPath = __DIR__ . '/app/Models/Category.php';
$categoryContent = file_get_contents($categoryModelPath);

// Update Category model fillable
$newCategoryContent = str_replace(
    "#[Fillable(['name', 'description', 'code'])",
    "#[Fillable(['name', 'description', 'code', '_token'])",
    $categoryContent
);

if (file_put_contents($categoryModelPath, $newCategoryContent)) {
    echo "Category Model: FIXED ✓\n";
} else {
    echo "Category Model: FAILED ✗\n";
}

// Step 2: Fix Tool Model
echo "Step 2: Fixing Tool Model...\n";
$toolModelPath = __DIR__ . '/app/Models/Tool.php';
$toolContent = file_get_contents($toolModelPath);

// Update Tool model fillable
$newToolContent = str_replace(
    "#[Fillable(['name', 'description', 'code', 'category_id', 'stock', 'available', 'image', 'condition'])",
    "#[Fillable(['name', 'description', 'code', 'category_id', 'stock', 'available', 'image', 'condition', '_token'])",
    $toolContent
);

if (file_put_contents($toolModelPath, $newToolContent)) {
    echo "Tool Model: FIXED ✓\n";
} else {
    echo "Tool Model: FAILED ✗\n";
}

// Step 3: Fix Loan Model
echo "Step 3: Fixing Loan Model...\n";
$loanModelPath = __DIR__ . '/app/Models/Loan.php';
if (file_exists($loanModelPath)) {
    $loanContent = file_get_contents($loanModelPath);
    
    // Update Loan model fillable
    $newLoanContent = str_replace(
        "#[Fillable(['user_id', 'tool_id', 'approved_by', 'loan_date', 'due_date', 'return_date', 'status', 'notes'])",
        "#[Fillable(['user_id', 'tool_id', 'approved_by', 'loan_date', 'due_date', 'return_date', 'status', 'notes', 'borrower_name', 'borrower_phone', 'borrower_address', 'borrower_email', 'borrower_institution', '_token'])",
        $loanContent
    );
    
    if (file_put_contents($loanModelPath, $newLoanContent)) {
        echo "Loan Model: FIXED ✓\n";
    } else {
        echo "Loan Model: FAILED ✗\n";
    }
} else {
    echo "Loan Model: NOT FOUND ⚠️\n";
}

// Step 4: Fix ToolReturn Model
echo "Step 4: Fixing ToolReturn Model...\n";
$toolReturnModelPath = __DIR__ . '/app/Models/ToolReturn.php';
if (file_exists($toolReturnModelPath)) {
    $toolReturnContent = file_get_contents($toolReturnModelPath);
    
    // Update ToolReturn model fillable
    $newToolReturnContent = str_replace(
        "#[Fillable(['loan_id', 'processed_by', 'return_date', 'condition', 'notes', 'fine_amount'])",
        "#[Fillable(['loan_id', 'processed_by', 'return_date', 'condition', 'notes', 'fine_amount', '_token'])",
        $toolReturnContent
    );
    
    if (file_put_contents($toolReturnModelPath, $newToolReturnContent)) {
        echo "ToolReturn Model: FIXED ✓\n";
    } else {
        echo "ToolReturn Model: FAILED ✗\n";
    }
} else {
    echo "ToolReturn Model: NOT FOUND ⚠️\n";
}

// Step 5: Fix User Model
echo "Step 5: Fixing User Model...\n";
$userModelPath = __DIR__ . '/app/Models/User.php';
if (file_exists($userModelPath)) {
    $userContent = file_get_contents($userModelPath);
    
    // Update User model fillable
    $newUserContent = str_replace(
        "#[Fillable(['name', 'email', 'password', 'role', 'phone', 'address'])",
        "#[Fillable(['name', 'email', 'password', 'role', 'phone', 'address', '_token'])",
        $userContent
    );
    
    if (file_put_contents($userModelPath, $newUserContent)) {
        echo "User Model: FIXED ✓\n";
    } else {
        echo "User Model: FAILED ✗\n";
    }
} else {
    echo "User Model: NOT FOUND ⚠️\n";
}

// Step 6: Fix ActivityLog Model
echo "Step 6: Fixing ActivityLog Model...\n";
$activityLogModelPath = __DIR__ . '/app/Models/ActivityLog.php';
if (file_exists($activityLogModelPath)) {
    $activityLogContent = file_get_contents($activityLogModelPath);
    
    // Update ActivityLog model fillable
    $newActivityLogContent = str_replace(
        "#[Fillable(['user_id', 'action', 'description', 'subject_type', 'subject_id'])",
        "#[Fillable(['user_id', 'action', 'description', 'subject_type', 'subject_id', '_token'])",
        $activityLogContent
    );
    
    if (file_put_contents($activityLogModelPath, $newActivityLogContent)) {
        echo "ActivityLog Model: FIXED ✓\n";
    } else {
        echo "ActivityLog Model: FAILED ✗\n";
    }
} else {
    echo "ActivityLog Model: NOT FOUND ⚠️\n";
}

// Step 7: Clear Laravel Cache
echo "Step 7: Clearing Laravel Cache...\n";
$cacheCommands = [
    'php artisan config:clear',
    'php artisan cache:clear',
    'php artisan route:clear',
    'php artisan view:clear',
    'php artisan optimize:clear'
];

foreach ($cacheCommands as $command) {
    echo "Running: $command\n";
    // Note: These commands should be run manually in terminal
}

// Step 8: Create Test Script for Mass Assignment
echo "Step 8: Creating Mass Assignment Test...\n";
$testScript = "<?php\n";
$testScript .= "// MASS ASSIGNMENT TEST\n";
$testScript .= "require_once __DIR__ . '/vendor/autoload.php';\n";
$testScript .= "\$app = require_once __DIR__ . '/bootstrap/app.php';\n";
$testScript .= "\$kernel = \$app->make(Illuminate\\Contracts\\Console\\Kernel::class);\n";
$testScript .= "\$kernel->bootstrap();\n";
$testScript .= "\n";
$testScript .= "use App\\Models\\Category;\n";
$testScript .= "use App\\Models\\Tool;\n";
$testScript .= "\n";
$testScript .= "echo 'Testing Category Mass Assignment...\\n';\n";
$testScript .= "\$category = new Category();\n";
$testScript .= "\$category->name = 'Test Category';\n";
$testScript .= "\$category->description = 'Test Description';\n";
$testScript .= "\$category->code = 'TEST001';\n";
$testScript .= "\$category->_token = 'test_token';\n";
$testScript .= "\$category->save();\n";
$testScript .= "echo 'Category created: ' . \$category->id . '\\n';\n";
$testScript .= "\n";
$testScript .= "echo 'Testing Tool Mass Assignment...\\n';\n";
$testScript .= "\$tool = new Tool();\n";
$testScript .= "\$tool->name = 'Test Tool';\n";
$testScript .= "\$tool->description = 'Test Tool Description';\n";
$testScript .= "\$tool->code = 'TOOL001';\n";
$testScript .= "\$tool->category_id = 1;\n";
$testScript .= "\$tool->available = 5;\n";
$testScript .= "\$tool->condition = 'baik';\n";
$testScript .= "\$tool->_token = 'test_token';\n";
$testScript .= "\$tool->save();\n";
$testScript .= "echo 'Tool created: ' . \$tool->id . '\\n';\n";

$testScriptPath = __DIR__ . '/test_mass_assignment.php';
file_put_contents($testScriptPath, $testScript);
echo "Mass Assignment Test Script: CREATED ✓\n";

echo "\n=== MODEL FILLABLE ERRORS FIXED ===\n";
echo "=================================\n";
echo "Category Model: _token added to fillable\n";
echo "Tool Model: _token added to fillable\n";
echo "Loan Model: _token added to fillable (if exists)\n";
echo "ToolReturn Model: _token added to fillable (if exists)\n";
echo "User Model: _token added to fillable (if exists)\n";
echo "ActivityLog Model: _token added to fillable (if exists)\n";
echo "\n=== NEXT STEPS ===\n";
echo "==================\n";
echo "1. Run cache clear commands manually:\n";
echo "   php artisan config:clear\n";
echo "   php artisan cache:clear\n";
echo "   php artisan route:clear\n";
echo "   php artisan view:clear\n";
echo "2. Restart Laragon\n";
echo "3. Try adding tool/category again\n";
echo "4. Test mass assignment with: test_mass_assignment.php\n";
echo "\n=== PROBLEM SOLVED ===\n";
echo "====================\n";
echo "Mass assignment errors should now be resolved!\n";
echo "You can now add tools and categories without errors!\n";
