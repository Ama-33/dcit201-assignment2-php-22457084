# DCIT 201 - Assignment 2

## Object-Oriented Programming in PHP

## Student Information

Full Name: AMA AWUKU-ASABRE

Student ID: 22457084

Course: DCIT 201
GitHub Repository: https://github.com/Ama-33/dcit201-assignment2-php-22457084

## Question 1: Encapsulation

### Description

This program demonstrates encapsulation using a StudentRecord class.

The class stores a student's ID, name and course scores.

It validates student information and prevents unauthorized
modification of protected data.

### How to Run

1. Open the project in VS Code.
2. Open the terminal.
3. Navigate to the q1-encapsulation folder.
4. Run the following command:

```bash
php index.php
```

### Program Output

```text
Student ID: 12345678
Student Name: Ama Mensah

Adding valid scores:
bool(true)
bool(true)
bool(true)

Testing invalid scores:
bool(false)
bool(false)
bool(false)

Course Count: 3
Average: 76.33

Grades:
DCIT 201: A
MATH 123: B+
STAT 111: C+
DCIT 203: N/A

Testing empty name:
Student name cannot be empty.

Testing private scores:
Cannot access private property StudentRecord::$scores

Testing readonly student ID:
Cannot modify readonly property StudentRecord::$studentId

Testing invalid student ID:
Student ID must contain exactly 8 digits.
```

### Explanation of Encapsulation

#### Difference Between Private and Readonly

The private keyword controls access to a property. It prevents
code outside the class from directly accessing the property.

The readonly keyword prevents a property from being modified
after it has been initialized.

#### Why studentId Is Public and Readonly

The studentId property is public because other parts of the
program may need to read the student's ID.

It is readonly because the student's ID must remain unchanged
after the record has been created.

#### Why scores Is Private

The scores property is private because student scores should
not be modified directly from outside the class.

The addScore() method checks the course code, score range,
and duplicates before storing a score.

This ensures that only valid scores are added to the record.

## Question 2: Inheritance

### Testing the Final Method

I attempted to override the getSku() method in the FoodItem class.

The program produced the following error:

```text
Fatal error: Cannot override final method Product::getSku()
```

### Explanation

The getSku() method is declared final in the Product class.

In PHP, a final method can be inherited and called by child
classes, but it cannot be overridden.

Therefore, FoodItem cannot provide a different implementation
of getSku().

### Protected and Private Properties

The SmartPhone class can access $this->name because
the name property is declared protected in the Product class.

Protected properties are accessible within the class
that declares them and its subclasses.

However, SmartPhone cannot directly access $this->sku
because sku is declared private in Product.

Private properties are only directly accessible within
the class where they are declared.

SmartPhone can retrieve the SKU using the inherited
public getSku() method.

### Program Output

```text
PRODUCT SUMMARIES
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2026-01-10
Chocolate Biscuits (FD-002) - GHS 25.00 | Expiry: 2027-06-15
Bluetooth Speaker (EL-001) - GHS 250.00 | Warranty: 12 months
Samsung Galaxy (PH-001) - GHS 2,500.00 | Warranty: 24 months | Storage: 128GB

FOOD EXPIRY TESTS
Rice expired? bool(true)
Biscuits expired? bool(false)

SMARTPHONE DISCOUNT
Before discount: Samsung Galaxy (PH-001) - GHS 2,500.00 | Warranty: 24 months | Storage: 128GB
After discount: Samsung Galaxy (PH-001) - GHS 2,250.00 | Warranty: 24 months | Storage: 128GB

INHERITANCE TESTS
Is SmartPhone a Product? bool(true)
SmartPhone parent class: ElectronicItem
```
### How to Run

1. Open the project in VS Code.
2. Open the terminal.
3. Navigate to the q2-inheritance folder.
4. Run:

```bash
php index.php
```

## Question 3: Polymorphism

### Description

This program demonstrates polymorphism using a checkout payment system.

The system supports four payment methods: MobileMoney, CardPayment,
CashPayment and BankTransfer.

All four classes implement the PaymentMethod interface, which requires
them to provide getName() and getFee() methods.

The checkout() function processes different payment objects using
the same code without checking their individual classes.

### How to Run

1. Open the project in VS Code.
2. Open the terminal.
3. Navigate to the q3-polymorphism folder using:

```bash
cd q3-polymorphism
```

4. Run the program using:

```bash
php index.php
```

### Program Output

```text
CHECKOUT PAYMENT TESTS
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees: GHS 10.50

INVALID MOBILE MONEY TEST
Phone number must contain 10 digits starting with 0.
```

### Explanation of Polymorphism

Polymorphism allows different objects to respond to the same method
call in different ways.

In this program, the MobileMoney, CardPayment, CashPayment and
BankTransfer classes all implement the PaymentMethod interface.

Each class provides its own implementation of the getName() and
getFee() methods.

The checkout() function accepts a PaymentMethod object and calls
these methods without checking which specific class the object
belongs to.

PHP automatically executes the methods belonging to the actual
object passed to checkout().

For example, MobileMoney calculates a fee of 1%, while CardPayment
calculates 2.5%. CashPayment charges no fee, and BankTransfer
charges a fixed fee of GHS 3.50.

Therefore, checkout() produces different results for different
payment objects even though its code remains unchanged.

### Adding a New Payment Method

To support a new payment method such as a gift voucher, I would
create a new class called GiftVoucher that implements the
PaymentMethod interface.

The GiftVoucher class would provide its own getName() and
getFee() methods to define how the payment method works.

I would also create a GiftVoucher object and add it to the
payments array for testing.

I would not need to modify the existing PaymentMethod interface,
the checkout() function or the other payment classes.

This demonstrates how polymorphism makes a program easier to
extend without changing existing functionality.

## Question 4: Abstraction

### Description

This program demonstrates abstraction using a report exporting system
that generates student lab scores in CSV and Markdown formats.

The program uses an Exportable interface, an abstract class called
ReportExporter, and a trait called Timestampable.

The CsvExporter and MarkdownExporter classes inherit from
ReportExporter and provide their own methods for formatting
headers and rows.

Both exporters follow the same process of generating a header,
formatting student records and adding a footer containing the
number of records and the generation date.

### How to Run

1. Open the project in VS Code.
2. Open the terminal.
3. Navigate to the q4-abstraction folder using:

```bash
cd q4-abstraction
```

4. Run the program:

```bash
php index.php
```

5. The program displays both reports and saves them in the
   output folder.

### Program Output

```text
CSV REPORT
Student ID,Course,Score
22457084,DCIT 201,85
12345678,DCIT 201,76
87654321,DCIT 201,68
Records: 3 | Generated on 2026-12-28


MARKDOWN REPORT
# DCIT 201 Lab Scores

| Student ID | Course | Score |
| --- | --- | --- |
| 22457084 | DCIT 201 | 85 |
| 12345678 | DCIT 201 | 76 |
| 87654321 | DCIT 201 | 68 |
Records: 3 | Generated on 2026-12-28


SAVING REPORTS
output/lab_scores.csv
output/lab_scores.md

ABSTRACT CLASS TEST
Cannot instantiate abstract class ReportExporter
```

### Why export() Is Final and formatHeader() and formatRow() Are Abstract

The export() method is declared final because it controls the
common report generation process that all exporters must follow.

It ensures that every exporter creates a header, processes the
data rows and adds a footer in the same order.

Declaring export() as final prevents subclasses from overriding
or changing this process.

The formatHeader() and formatRow() methods are declared abstract
because different report formats require different implementations.

For example, CsvExporter separates values using commas, while
MarkdownExporter formats the information as a Markdown table.

This allows the exporters to share the same overall process
while using different formatting methods.

### Difference Between Interface, Abstract Class and Trait

#### Interface

The Exportable interface defines the methods that every exporter
must provide.

These methods are export() and getFileExtension().

The interface establishes a common contract that different
exporters must follow.

#### Abstract Class

The ReportExporter abstract class provides shared functionality
for the different report exporters.

It stores the report title and date and provides the common
export() and formatFooter() methods.

It also declares the abstract methods formatHeader() and
formatRow(), which subclasses must implement.

The abstract class cannot be instantiated directly.

#### Trait

The Timestampable trait provides a reusable stamp() method
that generates