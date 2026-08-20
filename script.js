/**
 * Dynamic Payroll & Commission Calculator
 * -----------------------------------------
 * Client-side live validation using jQuery.
 *
 * IMPORTANT: This is a convenience layer for the user only.
 * The PHP backend (index.php) always re-validates every value
 * on the server, so this script is not relied upon for security.
 */

$(function () {

    // Regex that allows only digits and a single optional decimal point.
    // Examples that MATCH: "5000", "15000", "10", "25000.50"
    // Examples that DO NOT MATCH: "-5000", "abc", "$5000", "10abc", "100.50.25"
    var NUMERIC_PATTERN = /^\d*\.?\d*$/;

    var $form = $('#payrollForm');
    var $salary = $('#salary');
    var $sales = $('#sales');
    var $taxRate = $('#tax_rate');

    /**
     * Strip out any character that is not a digit or a decimal point,
     * and collapse multiple decimal points down to just the first one.
     * This runs live as the user types, so invalid characters never
     * "stick" in the field.
     */
    function sanitizeLiveInput(rawValue) {
        // Remove anything that isn't a digit or a dot
        var cleaned = rawValue.replace(/[^0-9.]/g, '');

        // Allow only the first decimal point; strip any extras
        var firstDotIndex = cleaned.indexOf('.');
        if (firstDotIndex !== -1) {
            var before = cleaned.substring(0, firstDotIndex + 1);
            var after = cleaned.substring(firstDotIndex + 1).replace(/\./g, '');
            cleaned = before + after;
        }

        return cleaned;
    }

    /**
     * Validate a single field's numeric value.
     * Returns true if the value is a valid non-negative number.
     */
    function isValidNumber(value) {
        if (value === '' || value === null || typeof value === 'undefined') {
            return false;
        }
        return NUMERIC_PATTERN.test(value) && value !== '.' && value.replace(/\./g, '') !== '';
    }

    /**
     * Apply Bootstrap valid/invalid styling and feedback text to a field.
     */
    function setFieldState($field, isValid, message) {
        var $feedback = $('#' + $field.attr('id') + '-feedback');

        if (isValid) {
            $field.removeClass('is-invalid').addClass('is-valid');
        } else {
            $field.removeClass('is-valid').addClass('is-invalid');
            if (message) {
                $feedback.text(message);
            }
        }
    }

    /**
     * Validate the Base Salary and Total Sales fields (simple non-negative numbers).
     */
    function validateGenericNumberField($field, fieldLabel) {
        var value = $field.val();

        if (!isValidNumber(value)) {
            setFieldState($field, false, fieldLabel + ' must be a valid, non-negative number.');
            return false;
        }

        setFieldState($field, true);
        return true;
    }

    /**
     * Validate the Tax Rate field (0-100 range in addition to being numeric).
     */
    function validateTaxRateField() {
        var value = $taxRate.val();

        if (!isValidNumber(value)) {
            setFieldState($taxRate, false, 'Tax Rate must be a valid number.');
            return false;
        }

        var numericValue = parseFloat(value);
        if (numericValue < 0 || numericValue > 100) {
            setFieldState($taxRate, false, 'Tax Rate must be between 0 and 100.');
            return false;
        }

        setFieldState($taxRate, true);
        return true;
    }

    // ---------------------------------------------------------------
    // LIVE VALIDATION WHILE TYPING
    // ---------------------------------------------------------------

    $('.numeric-input').on('input', function () {
        var $this = $(this);
        var sanitized = sanitizeLiveInput($this.val());

        // Only update the field if sanitizing actually changed something,
        // to avoid disrupting the cursor position unnecessarily.
        if (sanitized !== $this.val()) {
            $this.val(sanitized);
        }
    });

    $salary.on('input blur', function () {
        validateGenericNumberField($salary, 'Base Salary');
    });

    $sales.on('input blur', function () {
        validateGenericNumberField($sales, 'Total Sales Amount');
    });

    $taxRate.on('input blur', function () {
        validateTaxRateField();
    });

    // ---------------------------------------------------------------
    // VALIDATION BEFORE FORM SUBMISSION
    // ---------------------------------------------------------------

    $form.on('submit', function (event) {
        var salaryValid = validateGenericNumberField($salary, 'Base Salary');
        var salesValid = validateGenericNumberField($sales, 'Total Sales Amount');
        var taxValid = validateTaxRateField();

        if (!salaryValid || !salesValid || !taxValid) {
            event.preventDefault();

            // Scroll to the first invalid field for a better user experience
            var $firstInvalid = $('.is-invalid').first();
            if ($firstInvalid.length) {
                $firstInvalid.trigger('focus');
            }
        }
    });

});
