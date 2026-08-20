<?php
/**
 * Dynamic Payroll & Commission Calculator
 * -----------------------------------------
 * A beginner-friendly PHP application that calculates an employee's
 * gross pay, bonus, tax deduction, and final net pay based on
 * their base salary, total sales, and tax rate.
 *
 * No database is used. All calculations happen on form submission
 * using plain PHP functions.
 */

// ---------------------------------------------------------------
// STATE VARIABLES
// ---------------------------------------------------------------
$errors = [];              // Holds validation error messages
$showResults = false;      // Whether to display the results card
$result = [];              // Holds the calculated payroll figures

// Keep track of raw submitted values so the form can be re-populated
// if validation fails (so the user doesn't lose what they typed).
$salaryInput  = '';
$salesInput   = '';
$taxRateInput = '';


// ---------------------------------------------------------------
// CUSTOM PHP FUNCTIONS (Business Logic)
// ---------------------------------------------------------------

/**
 * Determine the bonus rate (%) based on total sales.
 *
 * Tiers:
 *   sales <= 10,000               -> 0%
 *   sales > 10,000 and <= 25,000  -> 5%
 *   sales > 25,000                -> 10%
 *
 * @param float $sales
 * @return int Bonus rate as a whole percentage (0, 5, or 10)
 */
function calculateBonusRate($sales)
{
    if ($sales > 25000) {
        $bonusRate = 10;
    } elseif ($sales > 10000) {
        $bonusRate = 5;
    } else {
        $bonusRate = 0;
    }

    return $bonusRate;
}

/**
 * Calculate the bonus amount based on sales and bonus rate.
 *
 * @param float $sales
 * @param float $bonusRate
 * @return float
 */
function calculateBonus($sales, $bonusRate)
{
    return $sales * ($bonusRate / 100);
}

/**
 * Calculate gross pay = base salary + bonus.
 *
 * @param float $salary
 * @param float $bonus
 * @return float
 */
function calculateGrossPay($salary, $bonus)
{
    return $salary + $bonus;
}

/**
 * Calculate tax deduction based on gross pay and tax rate.
 *
 * @param float $grossPay
 * @param float $taxRate
 * @return float
 */
function calculateTax($grossPay, $taxRate)
{
    return $grossPay * ($taxRate / 100);
}

/**
 * Calculate final net pay = gross pay - tax.
 *
 * @param float $grossPay
 * @param float $tax
 * @return float
 */
function calculateNetPay($grossPay, $tax)
{
    return $grossPay - $tax;
}

/**
 * Validate that a submitted value is a valid, non-negative number.
 * Accepts integers and decimals (e.g. "5000", "5000.50").
 * Rejects empty strings, letters, symbols, and negative numbers.
 *
 * @param string $value  Raw value from $_POST
 * @return bool
 */
function isValidNonNegativeNumber($value)
{
    if ($value === '' || $value === null) {
        return false;
    }

    // Only digits and a single optional decimal point are allowed.
    // This blocks letters, symbols, and negative signs.
    if (!preg_match('/^\d+(\.\d+)?$/', trim($value))) {
        return false;
    }

    return true;
}


// ---------------------------------------------------------------
// FORM HANDLING (POST)
// ---------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Grab raw submitted values (kept as strings for re-display)
    $salaryInput  = isset($_POST['salary']) ? trim($_POST['salary']) : '';
    $salesInput   = isset($_POST['sales']) ? trim($_POST['sales']) : '';
    $taxRateInput = isset($_POST['tax_rate']) ? trim($_POST['tax_rate']) : '';

    // -------------------------------------------------------
    // SERVER-SIDE VALIDATION
    // -------------------------------------------------------

    // Base Salary
    if (!isValidNonNegativeNumber($salaryInput)) {
        $errors[] = "Base Salary must be a valid number and cannot be empty, negative, or contain letters/symbols.";
    }

    // Total Sales
    if (!isValidNonNegativeNumber($salesInput)) {
        $errors[] = "Total Sales Amount must be a valid number and cannot be empty, negative, or contain letters/symbols.";
    }

    // Tax Rate
    if (!isValidNonNegativeNumber($taxRateInput)) {
        $errors[] = "Tax Rate must be a valid number and cannot be empty, negative, or contain letters/symbols.";
    } else {
        // Only check the 0-100 range if it already passed the numeric check
        $taxRateCheck = floatval($taxRateInput);
        if ($taxRateCheck > 100) {
            $errors[] = "Tax Rate cannot be greater than 100%.";
        }
    }

    // -------------------------------------------------------
    // CALCULATION (only runs if there are no validation errors)
    // -------------------------------------------------------
    if (empty($errors)) {

        // Safely convert validated strings to numbers
        $salary  = floatval($salaryInput);
        $sales   = floatval($salesInput);
        $taxRate = floatval($taxRateInput);

        // Run the payroll calculations using our custom functions
        $bonusRate = calculateBonusRate($sales);
        $bonus     = calculateBonus($sales, $bonusRate);
        $grossPay  = calculateGrossPay($salary, $bonus);
        $tax       = calculateTax($grossPay, $taxRate);
        $netPay    = calculateNetPay($grossPay, $tax);

        // Store results for display
        $result = [
            'salary'     => $salary,
            'sales'      => $sales,
            'taxRate'    => $taxRate,
            'bonusRate'  => $bonusRate,
            'bonus'      => $bonus,
            'grossPay'   => $grossPay,
            'tax'        => $tax,
            'netPay'     => $netPay,
        ];

        $showResults = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dynamic Payroll & Commission Calculator</title>

<!-- Bootstrap 5 CSS (CDN) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Custom Styles -->
<link href="style.css" rel="stylesheet">
</head>
<body>

<div class="page-wrapper">
    <div class="container py-5">

        <!-- ============ HEADER ============ -->
        <div class="text-center mb-5 header-block">
            <h1 class="app-title">Dynamic Payroll &amp; Commission Calculator</h1>
            <p class="app-subtitle">Calculate monthly salary, performance bonuses, tax deductions, and final net pay.</p>
        </div>

        <div class="card main-card shadow-lg border-0 mb-4">
            <div class="card-body p-4 p-md-5">

                <h2 class="section-title mb-4">Payroll Calculator</h2>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger shadow-sm" role="alert">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="row g-4">

                    <!-- ============ LEFT COLUMN: FORM ============ -->
                    <div class="col-md-6">
                        <div class="p-4 h-100 input-section">
                            <h5 class="mb-4 subsection-title">
                                <i class="bi"></i> Input Details
                            </h5>

                            <form id="payrollForm" method="POST" action="" novalidate>

                                <!-- Base Salary -->
                                <div class="mb-3">
                                    <label for="salary" class="form-label">Base Salary ($)</label>
                                    <input
                                        type="text"
                                        inputmode="decimal"
                                        class="form-control numeric-input"
                                        id="salary"
                                        name="salary"
                                        placeholder="5000"
                                        min="0"
                                        required
                                        value="<?= htmlspecialchars($salaryInput) ?>"
                                    >
                                    <div class="invalid-feedback" id="salary-feedback">
                                        Please enter a valid, non-negative number.
                                    </div>
                                </div>

                                <!-- Total Sales -->
                                <div class="mb-3">
                                    <label for="sales" class="form-label">Total Sales Amount ($)</label>
                                    <input
                                        type="text"
                                        inputmode="decimal"
                                        class="form-control numeric-input"
                                        id="sales"
                                        name="sales"
                                        placeholder="15000"
                                        min="0"
                                        required
                                        value="<?= htmlspecialchars($salesInput) ?>"
                                    >
                                    <div class="invalid-feedback" id="sales-feedback">
                                        Please enter a valid, non-negative number.
                                    </div>
                                </div>

                                <!-- Tax Rate -->
                                <div class="mb-4">
                                    <label for="tax_rate" class="form-label">Tax Rate (%)</label>
                                    <input
                                        type="text"
                                        inputmode="decimal"
                                        class="form-control numeric-input"
                                        id="tax_rate"
                                        name="tax_rate"
                                        placeholder="10"
                                        min="0"
                                        max="100"
                                        required
                                        value="<?= htmlspecialchars($taxRateInput) ?>"
                                    >
                                    <div class="invalid-feedback" id="tax_rate-feedback">
                                        Please enter a valid tax rate between 0 and 100.
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-calculate btn-lg">
                                        Calculate Payroll
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- ============ RIGHT COLUMN: RESULTS ============ -->
                    <div class="col-md-6">
                        <div class="p-4 h-100 results-section">
                            <h5 class="mb-4 subsection-title">Results Breakdown</h5>

                            <?php if ($showResults): ?>
                                <div class="payroll-summary">

                                    <div class="summary-row">
                                        <span>Base Salary</span>
                                        <span>$<?= number_format($result['salary'], 2) ?></span>
                                    </div>

                                    <div class="summary-row">
                                        <span>Sales Amount</span>
                                        <span>$<?= number_format($result['sales'], 2) ?></span>
                                    </div>

                                    <div class="summary-row">
                                        <span>Bonus Rate</span>
                                        <span><span class="badge bg-info-subtle text-info-emphasis"><?= (int)$result['bonusRate'] ?>%</span></span>
                                    </div>

                                    <div class="summary-row">
                                        <span>Total Bonus</span>
                                        <span>$<?= number_format($result['bonus'], 2) ?></span>
                                    </div>

                                    <div class="summary-row">
                                        <span>Gross Pay</span>
                                        <span>$<?= number_format($result['grossPay'], 2) ?></span>
                                    </div>

                                    <div class="summary-row">
                                        <span>Tax Rate</span>
                                        <span><span class="badge bg-warning-subtle text-warning-emphasis"><?= number_format($result['taxRate'], 2) ?>%</span></span>
                                    </div>

                                    <div class="summary-row">
                                        <span>Tax Deduction</span>
                                        <span>-$<?= number_format($result['tax'], 2) ?></span>
                                    </div>

                                    <hr class="summary-divider">

                                    <div class="summary-row net-pay-row">
                                        <span>Final Net Pay</span>
                                        <span>$<?= number_format($result['netPay'], 2) ?></span>
                                    </div>

                                </div>
                            <?php else: ?>
                                <div class="no-results d-flex flex-column align-items-center justify-content-center text-center h-100">
                                    <p class="text-muted mb-0">
                                        No calculation has been performed yet.<br>
                                        Fill out the form and click <strong>Calculate Payroll</strong> to see your results here.
                                    </p>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <p class="text-center text-muted small mb-0">Dynamic Payroll &amp; Commission Calculator &mdash; Pure PHP, no database required.</p>

    </div>
</div>

<!-- jQuery (CDN) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 JS Bundle (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom Script -->
<script src="script.js"></script>

</body>
</html>
