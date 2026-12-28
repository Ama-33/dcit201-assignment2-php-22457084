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