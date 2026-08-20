# Dynamic Payroll & Commission Calculator

A responsive PHP-based payroll calculator that helps sales representatives estimate their monthly net pay based on their **base salary, total sales, performance bonus, and tax rate**.

The application uses PHP for backend calculations, Bootstrap for responsive UI, and JavaScript/jQuery for live input validation.

---

## 📌 Project Overview

The **Dynamic Payroll & Commission Calculator** is a simple web application developed to demonstrate PHP form handling, custom functions, conditional statements, input validation, and formatted currency calculations.

Users enter their:

* Base Salary
* Total Sales Amount
* Tax Rate

The application then calculates:

* Bonus Rate
* Total Bonus
* Gross Pay
* Tax Deduction
* Final Net Pay

No database is required because all calculations are performed dynamically using PHP.

---

## 🚀 Features

* Responsive Bootstrap 5 interface
* Two-column layout
* PHP `$_POST` form handling
* Custom PHP calculation functions
* Tiered sales bonus calculation
* Server-side validation
* Client-side JavaScript/jQuery validation
* Prevents negative numbers
* Prevents invalid non-numeric characters
* Tax rate validation from 0% to 100%
* Currency formatting using `number_format()`
* Clear payroll summary
* Mobile-friendly design
* No database required

---

## 💰 Bonus Calculation Rules

The application uses the following performance bonus tiers:

| Total Sales                 | Bonus Rate |
| --------------------------- | ---------: |
| $0 – $10,000                |         0% |
| More than $10,000 – $25,000 |         5% |
| More than $25,000           |        10% |

### Example

If total sales are `$30,000`:

```text
Bonus Rate = 10%

Bonus = $30,000 × 10%
      = $3,000
```

The 5% and 10% bonuses are **mutually exclusive**. Only one bonus tier is applied.

---

## 🧮 Calculation Logic

### 1. Bonus

```text
Bonus = Sales × Bonus Rate / 100
```

### 2. Gross Pay

```text
Gross Pay = Base Salary + Bonus
```

### 3. Tax Deduction

```text
Tax = Gross Pay × Tax Rate / 100
```

### 4. Net Pay

```text
Net Pay = Gross Pay - Tax
```

---

## 🛠️ Technologies Used

### Frontend

* HTML5
* CSS3
* Bootstrap 5
* JavaScript
* jQuery

### Backend

* PHP 8+
* PHP Functions
* `$_POST`
* `if-else`
* `number_format()`

### Database

* No database required

---

## 📂 Project Structure

```text
dynamic-payroll-calculator/
│
├── index.php
├── style.css
├── script.js
└── README.md
```

### File Description

| File        | Description                                                         |
| ----------- | ------------------------------------------------------------------- |
| `index.php` | Main PHP page, form handling, calculations, validation, and results |
| `style.css` | Custom styling and responsive design                                |
| `script.js` | Client-side input validation and live input handling                |
| `README.md` | Project documentation                                               |

---

## 🖥️ User Interface

The application uses a responsive two-column Bootstrap layout.

```text
---------------------------------------------------------
|        Dynamic Payroll & Commission Calculator        |
---------------------------------------------------------
|                     |                                 |
|    Input Form       |       Payroll Results           |
|                     |                                 |
|  Base Salary        |       Bonus Rate                |
|  Total Sales        |       Total Bonus               |
|  Tax Rate           |       Gross Pay                 |
|                     |       Tax Deduction             |
|  Calculate Payroll  |       Final Net Pay             |
|                     |                                 |
---------------------------------------------------------
```

On smaller screens, the two columns automatically stack vertically.

---

## 🔐 Input Validation

The application performs validation on both the frontend and backend.

### Client-Side Validation

JavaScript/jQuery prevents:

* Negative numbers
* Alphabetic characters
* Invalid special characters
* Multiple decimal points
* Invalid numeric input

### Server-Side Validation

PHP validates:

* Required fields
* Numeric values
* Non-negative salary
* Non-negative sales
* Tax rate between 0 and 100
* Valid submitted data

Server-side validation is used even when client-side validation is enabled because browser-side validation cannot be trusted by itself.

---

## 📊 Sample Test Cases

### Test Case 1

**Input:**

```text
Base Salary: $5,000
Sales: $8,000
Tax Rate: 10%
```

**Output:**

```text
Bonus Rate: 0%
Total Bonus: $0.00
Gross Pay: $5,000.00
Tax Deduction: $500.00
Final Net Pay: $4,500.00
```

---

### Test Case 2

**Input:**

```text
Base Salary: $5,000
Sales: $15,000
Tax Rate: 10%
```

**Output:**

```text
Bonus Rate: 5%
Total Bonus: $750.00
Gross Pay: $5,750.00
Tax Deduction: $575.00
Final Net Pay: $5,175.00
```

---

### Test Case 3

**Input:**

```text
Base Salary: $5,000
Sales: $30,000
Tax Rate: 10%
```

**Output:**

```text
Bonus Rate: 10%
Total Bonus: $3,000.00
Gross Pay: $8,000.00
Tax Deduction: $800.00
Final Net Pay: $7,200.00
```

---

## ⚙️ Installation & Setup

### Method 1 — XAMPP

#### Step 1: Install XAMPP

Install XAMPP on your computer.

#### Step 2: Start Apache

Open the XAMPP Control Panel and start:

```text
Apache
```

No MySQL service is required.

#### Step 3: Copy the Project

Place the project inside:

```text
C:\xampp\htdocs\
```

The final path should be:

```text
C:\xampp\htdocs\dynamic-payroll-calculator\
```

Make sure the folder contains:

```text
index.php
style.css
script.js
README.md
```

#### Step 4: Open the Application

Open your browser and visit:

```text
http://localhost/dynamic-payroll-calculator/
```

---

## ⚡ Method 2 — PHP Built-in Server

If PHP is installed on your system, open a terminal inside the project folder:

```bash
cd dynamic-payroll-calculator
```

Run:

```bash
php -S localhost:8000
```

Then open:

```text
http://localhost:8000
```

---

## 🧪 Testing Checklist

Before considering the project complete, test:

* [x] Empty form validation
* [x] Negative salary validation
* [x] Negative sales validation
* [x] Negative tax validation
* [x] Alphabetic input prevention
* [x] Invalid special-character prevention
* [x] Tax greater than 100 validation
* [x] Sales = $10,000
* [x] Sales > $10,000
* [x] Sales = $25,000
* [x] Sales > $25,000
* [x] Tax = 0%
* [x] Tax = 100%
* [x] Decimal values
* [x] Currency formatting
* [x] Responsive layout
* [x] PHP calculations
* [x] Final net pay calculation

---

## 🧑‍💻 PHP Concepts Demonstrated

This project demonstrates the following PHP concepts:

### `$_POST`

Used to receive values submitted through the payroll form.

### Custom Functions

Separate functions are used for:

```text
calculateBonusRate()
calculateBonus()
calculateGrossPay()
calculateTax()
calculateNetPay()
```

### Conditional Statements

`if-else` is used to determine the correct bonus tier.

### `number_format()`

Used to display currency values in a readable format:

```text
$5,175.00
```

### Server-Side Validation

PHP validates user input before performing calculations.

---

## 🎯 Learning Objectives

By completing this project, you can demonstrate knowledge of:

* PHP form handling
* HTML forms
* `$_POST`
* PHP functions
* Conditional statements
* Input validation
* Arithmetic operations
* Currency formatting
* JavaScript/jQuery validation
* Bootstrap responsive design
* Basic frontend and backend integration

---

## 🔄 Application Workflow

```text
User enters salary
        ↓
User enters total sales
        ↓
User enters tax rate
        ↓
Frontend validation
        ↓
Form submitted using POST
        ↓
PHP server-side validation
        ↓
Determine bonus tier
        ↓
Calculate bonus
        ↓
Calculate gross pay
        ↓
Calculate tax
        ↓
Calculate net pay
        ↓
Format currency
        ↓
Display payroll summary
```

---

## 📈 Future Enhancements

Possible improvements for future versions:

* Employee name and ID
* Multiple employee records
* Payroll history
* PDF payroll report generation
* Export results to Excel
* Database integration using MySQL
* Login and authentication
* Admin dashboard
* Monthly payroll reports
* Charts and performance analytics
* Employee bonus history
* REST API integration

---

## 📄 License

This project is created for **educational and learning purposes**.

You are free to modify and improve the project for academic, portfolio, and practice purposes.

---

## 👨‍💻 Author

**Shiva Kiran**

B.Tech – Computer Science Engineering
Specialization: Artificial Intelligence & Machine Learning

---

## ⭐ Project Summary

**Dynamic Payroll & Commission Calculator** is a beginner-friendly PHP project that demonstrates how frontend forms can interact with PHP backend logic to calculate employee payroll dynamically.

The project focuses on:

```text
PHP + HTML + CSS + Bootstrap + JavaScript/jQuery
```

with no database dependency.
