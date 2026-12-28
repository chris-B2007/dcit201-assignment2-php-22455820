# DCIT 201 Assignment 2 - PHP

**Name:** Bondam Christopher Kweku
**Student ID:** 22455820
**Repository:** https://github.com/chris-B2007/dcit201-assignment2-php-22455820

---

## AI Tool Usage

**Claude (an AI tool) help me write all the codes by explaining concepts to me.** Claude helped me understand the concepts while I wrote all the codes myself. 

- **Question 1:** I wrote `StudentRecord.php` and `index.php` myself. Claude reviewed them, added the header comments, and fixed one bug: `empty($name)` also rejects the name `"0"`, so it now checks `$name === ""`.
- **Questions 2, 3, 4:** all PHP files were written myself. 
- **README:** I wrote the explanations myself too , and I can defend this work anytime been called .


## Question 1: Encapsulation (Student Academic Record)

### How to run
```bash
cd q1-encapsulation
php index.php
```

### Output
```
===== TESTING STUDENT RECORD =====

Adding valid scores:
bool(true)
bool(true)
bool(true)

Testing invalid inputs:
Score > 100: false
Duplicate course: false
Bad format: false

Student Info:
ID: 22455820
Name: Bondam Christopher
Course count: 3
Average: 85

Grades:
DCIT 201: A
DCIT 202: A
COSC 101: B+
MISSING: N/A

===== TESTING EXCEPTIONS =====
Bad ID caught: Student ID must be exactly 8 digits
Empty name caught: Name cannot be empty
Private access blocked: Error
Readonly blocked: Error

Done!
```

### private vs readonly, and why $studentId is public readonly while $scores is private

`private` controls **who can read or write** a property: only code inside the class can touch it. `readonly` controls **whether it can change after it is set**: it can be assigned once (in the constructor) and never again, by anyone, including the class itself.

`$studentId` is `public readonly` because the ID is safe to show (anyone may read it), but it must never change after the record is created, and `readonly` guarantees that without needing a getter. `$scores` is `private` because scores must only enter through `addScore()`, which checks the course format, the 0 to 100 range and duplicates. If it were public, outside code could write `$record->scores['X'] = 500` and skip every rule.

---

## Question 2: Inheritance (Campus Shop Products)

### How to run
```bash
cd q2-inheritance
php index.php
```

### Output
```
===== SUMMARIES =====
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 15.50 - Expires: 2026-12-01
USB-C Charger (EL-001) - GHS 85.00 - Warranty: 12 months
Tecno Spark 20 (EL-002) - GHS 1800.00 - Warranty: 12 months - Storage: 128GB

===== EXPIRY CHECK (today is 2026-12-28) =====
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-30 -> expired? false
Fresh Milk 1L (FD-002) - GHS 15.50 - Expires: 2026-12-01 -> expired? true

===== DISCOUNT =====
Before: Tecno Spark 20 (EL-002) - GHS 1800.00 - Warranty: 12 months - Storage: 128GB
After 10% off: Tecno Spark 20 (EL-002) - GHS 1620.00 - Warranty: 12 months - Storage: 128GB

===== INHERITANCE CHECKS =====
SmartPhone instanceof Product: true
SmartPhone instanceof ElectronicItem: true
get_parent_class(SmartPhone): ElectronicItem
get_parent_class(ElectronicItem): Product

===== INVALID DATA =====
Caught: Expiry date must be in Y-m-d format
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected`, so Product and all its subclasses (FoodItem, ElectronicItem, SmartPhone) can use it. `$sku` is `private`, so only code written inside `Product` can use it. A subclass that writes `$this->sku` does not see Product's private property, and gets an "Undefined property" warning. SmartPhone has to call `getSku()` instead.

### Trying to override getSku() in FoodItem

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 32
```

`getSku()` is declared `final` in `Product`, and `final` means no subclass may override it. This makes sure every product reports its stock code the same way, so no subclass can change or hide it.

---

## Question 3: Polymorphism (Checkout Payment Methods)

### How to run
```bash
cd q3-polymorphism
php index.php
```

### Output
```
===== CHECKOUT FOR GHS 200 =====
Amount: GHS 200.00 | Method: Mobile Money (MTN 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

===== INVALID MOBILE MONEY NUMBER =====
Caught: Phone must be 10 digits starting with 0
```

### How checkout() gives a different result for each object

`checkout()` only asks the object two questions: `getName()` and `getFee($amount)`. It does not know or care which class it received. Each class answers in its own way (1%, 2.5%, nothing, flat 3.50), and PHP runs the method of the real object at run time. So the code never changes but the result does.

**To add a gift voucher:** create one new class `GiftVoucher implements PaymentMethod` with its own `getName()` and `getFee()`. **Nothing else changes:** not `checkout()`, not the interface, and not the other four classes.

---

## Question 4: Abstraction (Report Exporters)

### How to run
```bash
cd q4-abstraction
php index.php
```

The files `output/lab-scores.csv` and `output/lab-scores.md` are committed.

### Output
```
===== CSV =====
student_id,name,lab1,lab2
22455820,Ama Mensah,85,90
22455821,Kofi Asante,72,68
22455822,Akosua Boateng,91,88
3 records. Generated on 2026-12-28

===== MARKDOWN =====
# Lab Scores

| student_id | name | lab1 | lab2 |
| --- | --- | --- | --- |
| 22455820 | Ama Mensah | 85 | 90 |
| 22455821 | Kofi Asante | 72 | 68 |
| 22455822 | Akosua Boateng | 91 | 88 |
3 records. Generated on 2026-12-28

===== SAVING FILES =====
Saved: output/lab-scores.csv
Saved: output/lab-scores.md

===== ABSTRACT CLASS =====
Caught: Cannot instantiate abstract class ReportExporter
```

### Why export() is final but formatHeader() and formatRow() are abstract

`export()` is the fixed recipe: header, then rows, then footer. Making it `final` means no exporter can change the order or skip a step. `formatHeader()` and `formatRow()` are the steps that differ between CSV and Markdown, so they are abstract: the parent has no sensible default, and each subclass **must** provide its own.

### Interface vs abstract class vs trait

- **Interface (`Exportable`):** a contract only. It says what any exporter must offer (`export`, `getFileExtension`), so `saveReport()` can accept any exporter without knowing its class.
- **Abstract class (`ReportExporter`):** shared code plus required gaps. It holds the title, date, the final `export()` and `formatFooter()`, and forces subclasses to fill in the formatting.
- **Trait (`Timestampable`):** a reusable piece of behaviour (`stamp()`) that can be mixed into any class, even one with a different parent, without inheritance.
