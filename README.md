# DCIT 201 Assignment 2: PHP Object-Oriented Programming
Daniel Hans-Jorie-22474989 
https://github.com/hansjorie/dcit201-assignment2-php-22474989 
Each question is a standalone PHP example. Run a question from the repository
root with a PHP 8.1+ runtime:

```sh
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

Question 4 creates its CSV and Markdown exports in `q4-abstraction/output/`.

## Question 1: Encapsulation

`StudentRecord` promotes `studentId` as a public readonly string so callers
can read the identifier, but PHP prevents it from being reassigned after
construction. Its private `scores` array cannot be directly read or changed
outside the class. Keeping scores private means every addition goes through
`addScore()`, where the course-code format, score range, and duplicate course
are checked. `name` is private but can be changed via `setName()`, which trims
and validates it.

`private` controls visibility: only the declaring class can access a private
property. `readonly` controls reassignment: a readonly property is initialized
once and then cannot be changed. They solve different problems and can be used
together.

The demonstration prints successful and rejected additions, the average and
grades, then catches the errors from empty names, external access to `scores`,
and reassignment of `studentId`.

## Question 2: Inheritance

`FoodItem` and `ElectronicItem` inherit the shared product name, price, SKU,
summary and discount behavior. `SmartPhone` extends `ElectronicItem`, so it
inherits those features plus the warranty and appends its storage size.
`$this->name` is accessible to subclasses because it is `protected`. `$this->sku`
is not accessible to them because it is `private`; a subclass must use the
public `getSku()` method instead.

`Product::getSku()` is final. I tested redeclaring it in `FoodItem`; PHP 8.4
produced this fatal error:

```text
Fatal error: Cannot override final method Product::getSku() in Command line code on line 1
```

There is a conflict in the prompt: it asks for `Product::getSummary()` to be
final, but also requires the child classes to override it and add their own
details. PHP does not allow both. This solution makes `getSku()` and
`getPrice()` final, while leaving `getSummary()` overridable so the required
food, electronics, and smartphone summaries work.

## Question 3: Polymorphism

All four payment classes implement `PaymentMethod`. `checkout()` accepts that
interface and calls `getName()` and `getFee()` without checking an object's
concrete class. The method dispatches to each object's implementation, so the
same checkout code calculates mobile-money, card, cash, and bank-transfer fees.

To add a gift voucher, implement `PaymentMethod` with the voucher's name and fee
rules, then add it to the payment list. The existing `checkout()` function does
not need to change.

## Question 4: Abstraction

`Exportable` defines the public operations every exporter promises to provide.
`ReportExporter` is an abstract shared template: it gathers the column names,
loops through the records, and produces a footer. Its `export()` method is
final so a concrete exporter cannot accidentally change those shared steps.
The abstract `formatHeader()` and `formatRow()` methods require each concrete
exporter to supply its own CSV or Markdown formatting. `Timestampable` is a
trait that supplies the reusable `stamp()` method.

`saveReport()` works with the `Exportable` interface, creates the output
directory when necessary, and writes the export using the implementation's
extension. The demo catches the error produced when attempting to instantiate
the abstract `ReportExporter` directly.

This assignment was prepared with assistance from an AI tool. The AI tool helped to explain the PHP classes, methods, test scripts and README documentation. 