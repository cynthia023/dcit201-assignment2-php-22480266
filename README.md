# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

**Name:** Asante Cynthia
**Student ID:** 22480266
**Repository:** https://github.com/Cynthia023/dcit201-assignment2-php-22480266

Needs PHP 8.1 or newer (enums and readonly properties). Every file starts with `declare(strict_types=1);`.

## Question 1: Encapsulation (Student Academic Record)

Run:

```
cd q1-encapsulation
php index.php
```

Output:

```
Name: "Naana Boadu", ID: 10456789

Good scores:
  addScore('DCIT 201', 88) => OK
  addScore('DCIT 203', 71.5) => OK
  addScore('UGRC 110', 62) => OK
  addScore('MATH 121', 54.5) => OK
  addScore('STAT 111', 43) => OK

Bad scores:
  addScore('DCIT 207', 100.5) => NOT ADDED
  addScore('DCIT 207', -10) => NOT ADDED
  addScore('UGRC 110', 70) => NOT ADDED
  addScore('DCIT 2070', 70) => NOT ADDED
  addScore('DCIT  207', 70) => NOT ADDED
  addScore('dcit 207', 70) => NOT ADDED

Numbers:
  Courses: 5
  Average: 63.80
  DCIT 201: score 88.0, grade A
  DCIT 203: score 71.5, grade B
  UGRC 110: score 62.0, grade C
  MATH 121: score 54.5, grade D
  STAT 111: score 43.0, grade F
  CSCD 999: score NULL, grade N/A
  Empty record average: 0.00

Must fail:
  Blank name -> Name may not be empty
  ID of letters -> Student ID has to be 8 digits
  Reading $scores -> Cannot access private property StudentRecord::$scores
  Changing $studentId -> Cannot modify readonly property StudentRecord::$studentId
```

### In your README

**private vs readonly.** `private` limits *who can use* a property: only code inside the same class. `readonly` limits *whether it can change*: the value can be assigned once (in the constructor) and never again, by anyone, including the class itself. They are different protections, and a property may have either one or both.

**Why `$studentId` is public readonly.** Reading the ID is harmless, so outside code may do it (public). But the ID identifies the student and must stay fixed, so it is `readonly`. The output shows PHP stopping an attempt to change it ("Cannot modify readonly property").

**Why `$scores` is private.** Scores are only supposed to enter through `addScore()`, which checks the course code format, the 0 to 100 range, and duplicate courses. If the array were public, other code could write straight into it and skip those checks. Private means the checked method is the only way in, and the output shows PHP refusing a direct read ("Cannot access private property").

## Question 2: Inheritance (Campus Shop Products)

Run:

```
cd q2-inheritance
php index.php
```

Output:

```
SUMMARIES
  Maggi Cubes Pack (FD-510) - GHS 11.00 - Expires: 2027-02-28
  Fresh Eggs Crate (FD-511) - GHS 48.00 - Expires: 2026-12-25
  Hair Dryer (EL-510) - GHS 150.00 - Warranty: 12 months
  Redmi Note 13 (PH-510) - GHS 1900.00 - Warranty: 18 months - Storage: 128 GB

EXPIRY CHECK (2026-12-28)
  FD-510: not expired
  FD-511: expired
  Eggs on 2026-12-25 itself: not expired

DISCOUNTS
  Redmi Note 13 (PH-510) - GHS 1900.00 - Warranty: 18 months - Storage: 128 GB
  15% off: Redmi Note 13 (PH-510) - GHS 1615.00 - Warranty: 18 months - Storage: 128 GB
  100% off the hair dryer: GHS 0.00
  100.5% off: A discount must be between 0 and 100

INHERITANCE
  SmartPhone instanceof Product: yes
  SmartPhone instanceof ElectronicItem: yes
  SmartPhone instanceof FoodItem: no
  get_parent_class(SmartPhone) = ElectronicItem
  get_parent_class(ElectronicItem) = Product

BAD INPUT
  Not a valid Y-m-d date: 28-12-2027
```

### In your README

**Why `SmartPhone` can use `$this->name` but not `$this->sku`.** In `Product`, `$name` is `protected`, which lets the class and every class that inherits from it use the property. `$sku` is `private`, which keeps it for `Product` alone. `SmartPhone` is a child (through `ElectronicItem`), so it can reach `$name` but not `$sku`, and has to call `getSku()`. When I tried `echo $this->sku;` in `SmartPhone`, PHP could not find it:

```
Warning: Undefined property: SmartPhone::$sku in SmartPhone.php on line 22
```

**Overriding `getSku()` in `FoodItem`.** I added a `getSku()` method to `FoodItem` as an experiment, and PHP refused to run the script:

```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 37
```

`getSku()` is declared `final` in `Product`, and PHP does not allow a `final` method to be overridden. This guarantees that the stock code of every product is always returned in the same way. I removed the experiment afterwards.

## Question 3: Polymorphism (Checkout Payment Methods)

Run:

```
cd q3-polymorphism
php index.php
```

Output:

```
Paying GHS 200 each way:
1. GHS 200.00 paid by MTN Mobile Money 0244556677, fee GHS 2.00, total GHS 202.00
2. GHS 200.00 paid by Card **** 5100, fee GHS 5.00, total GHS 205.00
3. GHS 200.00 paid by Cash, fee GHS 0.00, total GHS 200.00
4. GHS 200.00 paid by Absa bank transfer, fee GHS 3.50, total GHS 203.50
All fees together: GHS 10.50

Paying GHS 80.50 by mobile money and by bank transfer:
- GHS 80.50 paid by MTN Mobile Money 0244556677, fee GHS 0.81, total GHS 81.31
- GHS 80.50 paid by Absa bank transfer, fee GHS 3.50, total GHS 84.00

The Network enum has these cases:
- MTN (MTN)
- Telecel (Telecel)
- AirtelTigo (AirtelTigo)

Things that must fail:
- Phone number '0244' must be 10 digits starting with 0
- Phone number '9244556677' must be 10 digits starting with 0
- Phone number '02445566AA' must be 10 digits starting with 0
- Card numbers contain digits only
- Payment amount must be greater than zero
```

### In your README

**How `checkout()` produces a different result for each object.** The parameter is typed as the `PaymentMethod` interface, so `checkout()` only calls `getFee()` and `getName()`. It never asks which class it was given. When PHP runs those calls it uses the methods of the actual object: mobile money charges 1%, card 2.5%, cash nothing and bank transfer a flat GHS 3.50. The code in `checkout()` is the same every time, and the objects supply the different behaviour.

**Adding a gift voucher.** I would write one new class, `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`. `checkout()`, the interface and the four existing payment classes would all stay unchanged, and a voucher could be passed to `checkout()` straight away.

## Question 4: Abstraction (Report Exporters)

Run:

```
cd q4-abstraction
php index.php
```

Output:

```
--- CSV, extension csv ---
id,name,lab,score
10456789,Naana Boadu,Lab 4,16
10456790,Yaa Serwaa,Lab 4,19.5
10456791,"Quartey, Nii",Lab 4,13
10456792,"Efe ""Kay"" Dogbe",Lab 4,17.5
4 records. Generated on 2026-12-28

--- Markdown, extension md ---
# DCIT 201 Lab 4 Scores

| id | name | lab | score |
| --- | --- | --- | --- |
| 10456789 | Naana Boadu | Lab 4 | 16 |
| 10456790 | Yaa Serwaa | Lab 4 | 19.5 |
| 10456791 | Quartey, Nii | Lab 4 | 13 |
| 10456792 | Efe "Kay" Dogbe | Lab 4 | 17.5 |

_4 records. Generated on 2026-12-28_

--- Saving ---
output/lab4_scores.csv
output/lab4_scores.md

--- Must fail ---
1. Cannot instantiate abstract class ReportExporter
2. Cannot export an empty list of rows
3. Rows must all have the same columns
4. Use only letters, digits, - and _ in the file name
```

### In your README

**Why `export()` is final but `formatHeader()` and `formatRow()` are abstract.** All exports must do the same three things in the same order: write a header, write each row, write the footer. Declaring `export()` as `final` protects that order, so no exporter can break it. What differs between formats is how a header and a row look, so those methods are `abstract`: the parent class requires them and each exporter gives its own version.

**Interface, abstract class and trait.**

- The **interface** `Exportable` lists what every exporter must be able to do (`export()` and `getFileExtension()`), with no code, so `saveReport()` can accept any exporter.
- The **abstract class** `ReportExporter` is the shared but unfinished base class: it holds the title and date, the footer and the fixed `export()` steps, and leaves the formatting to subclasses. It cannot be instantiated, as the output shows.
- The **trait** `Timestampable` is a reusable block of code. It gives `stamp()` to any class that uses it, without making that class a child of anything. A trait is not a type and cannot be instantiated.

## Use of AI tools

NO AI tool was used