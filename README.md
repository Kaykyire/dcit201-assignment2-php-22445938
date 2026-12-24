# DCIT 201 – Programming I Assignment 2

## Object-Oriented Programming in PHP

### Student Information

- **Student Name:** Owiredu Gabriel
- **Student ID:** 22445938
- **GitHub Repository:** https://github.com/Kaykyire/dcit201-assignment2-php-22445938
- **Programming Language:** PHP
- **PHP Version:** 8.6.1

---

## Project Overview

This assignment demonstrates the four major principles and features of Object-Oriented Programming (OOP) using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is implemented in its own directory and includes PHP classes and a command-line test program.

## Project Structure

```text
dcit201-assignment2-php-22445938/
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
│
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   └── index.php
│
├── q4-abstraction/
│   ├── Exportable.php
│   ├── Timestampable.php
│   ├── ReportExporter.php
│   ├── CsvExporter.php
│   ├── MarkdownExporter.php
│   ├── index.php
│   └── output/
│       ├── inventory-report.csv
│       └── inventory-report.md
│
└── README.md
```

---

## Requirements

- PHP 8.6.1 or a compatible PHP version.
- A terminal or command-line interface.
- Git (for cloning the repository).

No external PHP packages are required.

## How to Run the Programs

First, clone the repository:

```bash
git clone https://github.com/Kaykyire/dcit201-assignment2-php-22445938.git
```

Navigate into the project directory:

```bash
cd dcit201-assignment2-php-22445938
```

Run each question independently:

**Question 1 – Encapsulation**

```bash
php q1-encapsulation/index.php
```

**Question 2 – Inheritance**

```bash
php q2-inheritance/index.php
```

**Question 3 – Polymorphism**

```bash
php q3-polymorphism/index.php
```

**Question 4 – Abstraction**

```bash
php q4-abstraction/index.php
```

---

# QUESTION 1: ENCAPSULATION

## Student Academic Record System

### Implementation

The `StudentRecord` class demonstrates encapsulation by controlling access to student information and academic scores.

The class uses:

- A public readonly student ID, which can be accessed but cannot be modified after initialization.
- A private student name, accessed and updated through getter and setter methods.
- A private scores array, which can only be modified through controlled methods.
- Validation methods to prevent invalid course codes, duplicate courses, and scores outside the range of 0–100.

The class also calculates the student's average score and determines grades using a `match` expression.

### Test Output

```text
Student Name: Owiredu Gabriel
Student ID: 22445938

ADDING SCORES
DCIT 201: true
STAT 201: true
MATH 201: true

TESTING INVALID SCORES
Score above 100: false
Duplicate course: false
Bad course code: false

ACADEMIC SUMMARY
Number of courses: 3
Average score: 76.67

GRADES
DCIT 201: A
STAT 201: B+
MATH 201: C+
DCIT 299: N/A

TESTING EMPTY NAME
Caught: Student name cannot be empty.

TESTING PRIVATE SCORES
Caught: Cannot access private scores property.

TESTING READONLY STUDENT ID
Caught: Cannot modify readonly student ID.

FINAL STUDENT DETAILS
Name: Owiredu Gabriel
ID: 22445938
```

### Explanation

**1. Why should the scores array be private instead of public?**

The scores array should be private because direct access would allow other parts of the program to modify scores without validation. Keeping it private ensures that scores can only be added through controlled methods that check the course code, score range, and duplicate entries.

**2. Why is the student ID declared as readonly?**

The student ID is readonly because it should remain constant after the student record is created. This prevents accidental changes to the student's unique identification number while still allowing other parts of the program to read it.

---

# QUESTION 2: INHERITANCE

## Campus Shop Product System

### Implementation

This question demonstrates inheritance through a parent `Product` class and specialized child classes.

The classes include:

- `Product`: The parent class containing common product information such as name, price, and SKU.
- `FoodItem`: Extends Product and adds an expiry date and expiry-checking functionality.
- `ElectronicItem`: Extends Product and adds warranty information.
- `SmartPhone`: Extends ElectronicItem and adds storage capacity.

The implementation also demonstrates method overriding, constructor property promotion, access modifiers, and the use of the `final` keyword.

### Test Output

```text
CAMPUS SHOP PRODUCT SYSTEM

PRODUCT SUMMARIES
Product: Bread | Price: GHS 15.00 | SKU: FD001 | Expiry Date: 2026-12-20
Product: Milk | Price: GHS 20.00 | SKU: FD002 | Expiry Date: 2027-01-15
Product: Headphones | Price: GHS 150.00 | SKU: EL001 | Warranty: 12 months
Product: Samsung Galaxy | Price: GHS 2,500.00 | SKU: SP001 | Warranty: 24 months | Storage: 256 GB

EXPIRY TESTS
Bread expired: Yes
Milk expired: No

SMARTPHONE DISCOUNT
Original price: GHS 2,500.00
After 10% discount: GHS 2,250.00

INHERITANCE TESTS
SmartPhone is a Product: Yes
SmartPhone parent class: ElectronicItem

SKU ACCESS
Phone SKU: SP001
```

### Explanation

**1. Why should the SKU property be private instead of protected?**

The SKU should be private because it is an important product identifier that should not be directly modified by child classes. Access can be provided through a public getter method, allowing controlled reading of the SKU.

**2. What happens if a child class tries to override a final method?**

PHP produces a fatal error because a method declared as `final` cannot be overridden by a child class. This protects the method's implementation from being changed by subclasses.

**3. Why use protected instead of private for some parent properties?**

Protected properties can be accessed by the parent class and its child classes. This is useful when subclasses need to work with inherited properties. Private properties, on the other hand, can only be accessed directly inside the class that declares them.

**Implementation note:** The assignment describes `getSummary()` as both final and a method that child classes should override. These requirements conflict in PHP. This implementation keeps `getSummary()` overridable so the child classes can provide specialized product summaries, while `getSku()` is final to demonstrate the restriction on overriding final methods.

---

# QUESTION 3: POLYMORPHISM

## Campus Shop Checkout System

### Implementation

This question demonstrates polymorphism through a common `PaymentMethod` interface.

The interface defines methods that all payment classes must implement.

The payment classes are:

- `MobileMoney`: Calculates a 1% transaction fee.
- `CardPayment`: Calculates a 2.5% transaction fee and masks the card number.
- `CashPayment`: Charges no transaction fee.
- `BankTransfer`: Charges a fixed fee of GHS 3.50.

A single `checkout()` function accepts any object implementing the `PaymentMethod` interface. Each payment method calculates its fee differently without requiring changes to the checkout function.

The implementation also uses a PHP backed enum to represent supported mobile money networks.

### Test Output

```text
CAMPUS SHOP CHECKOUT SYSTEM

Method: MTN Mobile Money (0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 5678 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: GCB Bank Transfer | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL FEES: GHS 10.50

INVALID MOBILE MONEY TEST
Caught: Mobile money number must contain 10 digits starting with 0.
```

### Explanation

**1. How does the system demonstrate polymorphism?**

The system demonstrates polymorphism because different payment classes implement the same interface but provide their own implementations of the required methods. The checkout function can work with any of these payment objects through the common interface.

**2. How can a new payment method be added without changing the checkout function?**

A new payment class can be created that implements the `PaymentMethod` interface. The class provides its own implementations of the required methods. Since the checkout function accepts the interface type, it can process the new payment method without modification.

---

# QUESTION 4: ABSTRACTION

## Report Exporting System

### Implementation

This question demonstrates abstraction using an interface, an abstract class, and a trait.

The components include:

- `Exportable`: An interface that defines the required export methods.
- `Timestampable`: A trait that provides functionality for adding a generation date to reports.
- `ReportExporter`: An abstract class that implements the interface and provides shared report-exporting functionality.
- `CsvExporter`: A concrete class that generates CSV reports.
- `MarkdownExporter`: A concrete class that generates Markdown reports.

The abstract class defines the common export process while requiring child classes to provide their own header and row formatting methods.

The `export()` method is final to ensure that subclasses follow the same overall export process.

The program also saves the generated reports inside the `output` directory.

### CSV Report Output

```text
REPORT: Campus Shop Inventory
Product,Category,Price
Bread,Food,15
Milk,Food,20
Headphones,Electronics,150

Total records: 3
Generated on 2026-12-24
```

### Markdown Report Output

```markdown
# Campus Shop Inventory

| Product    | Category    | Price |
| ---------- | ----------- | ----- |
| Bread      | Food        | 15    |
| Milk       | Food        | 20    |
| Headphones | Electronics | 150   |

Total records: 3
Generated on 2026-12-24
```

### Generated Files

The program generates and saves the following files:

- `q4-abstraction/output/inventory-report.csv`
- `q4-abstraction/output/inventory-report.md`

### Abstract Class Test

```text
ABSTRACT CLASS TEST
Caught: Cannot instantiate an abstract class.
```

### Explanation

**1. What is the difference between an interface and an abstract class?**

An interface defines a contract that implementing classes must follow. It specifies the methods that a class must provide.

An abstract class can contain both implemented methods and abstract methods. It provides shared functionality while requiring child classes to implement specific methods.

**2. Why use a trait instead of placing the timestamp functionality directly in the abstract class?**

A trait allows reusable functionality to be shared across multiple unrelated classes without requiring them to inherit from the same parent class. The `Timestampable` trait provides timestamp functionality that can be reused wherever needed.

**3. Why is the export method declared final?**

The export method is final to prevent subclasses from changing the overall exporting process. Subclasses can customize the formatting methods while maintaining the common export procedure.

---

## Testing and Validation

All four question programs were executed using PHP.

The PHP syntax validation command used was:

```bash
find . -name '*.php' -not -path './.git/*' -print0 | xargs -0 -n1 php -l
```

The PHP files passed syntax validation after correcting the `strict_types` declaration in `Exportable.php`.

The test programs also demonstrate valid operations, invalid inputs, and relevant error-handling cases.

---

## AI Usage Declaration

ChatGPT was used as an assistance tool during the development of this assignment. It helped with understanding object-oriented programming concepts, implementation guidance, debugging, and documentation.

The code was reviewed, executed, and tested as part of the development process. The purpose of using AI assistance was to support learning and improve understanding of PHP object-oriented programming.

---

## Conclusion

This assignment demonstrates the practical application of the four major OOP concepts in PHP.

Through the four systems, the assignment shows how encapsulation protects data, inheritance promotes code reuse, polymorphism allows different objects to share a common interface, and abstraction separates essential functionality from implementation details.

The completed programs provide practical examples of how object-oriented programming can be used to build organized, reusable, and maintainable software systems.
