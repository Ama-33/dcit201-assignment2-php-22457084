# DCIT 201 - Assignment 2

## Object-Oriented Programming in PHP

## Student Information

Full Name: YOUR FULL NAME

Student ID: YOUR STUDENT ID

Course: DCIT 201

GitHub Repository: LINK TO YOUR REPOSITORY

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