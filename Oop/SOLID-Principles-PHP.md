# SOLID Principles in PHP

SOLID is an acronym for five design principles that make object-oriented code easier to maintain, extend, and test. Each principle is explained below with a "bad" example that violates it and a "good" example that follows it.

---

## S — Single Responsibility Principle (SRP)

**A class should have only one reason to change.** Each class should do exactly one job.

### ❌ Violates SRP

```php
class Invoice
{
    public function calculateTotal(array $items): float
    {
        return array_sum(array_column($items, 'price'));
    }

    public function saveToDatabase(array $invoiceData): void
    {
        // Directly touches the database — a second responsibility
        $pdo = new PDO('mysql:host=localhost;dbname=shop', 'user', 'pass');
        $stmt = $pdo->prepare('INSERT INTO invoices (total) VALUES (:total)');
        $stmt->execute(['total' => $invoiceData['total']]);
    }

    public function printInvoice(array $invoiceData): void
    {
        // Formatting/output — a third responsibility
        echo "Invoice Total: $" . number_format($invoiceData['total'], 2);
    }
}
```

This class calculates totals, persists data, and handles presentation. A change to the database schema, the print format, or the pricing logic all force this same class to change.

### ✅ Follows SRP

```php
class Invoice
{
    public function __construct(private array $items) {}

    public function calculateTotal(): float
    {
        return array_sum(array_column($this->items, 'price'));
    }
}

class InvoiceRepository
{
    public function __construct(private PDO $pdo) {}

    public function save(Invoice $invoice): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO invoices (total) VALUES (:total)');
        $stmt->execute(['total' => $invoice->calculateTotal()]);
    }
}

class InvoicePrinter
{
    public function print(Invoice $invoice): void
    {
        echo "Invoice Total: $" . number_format($invoice->calculateTotal(), 2);
    }
}
```

Now each class has one job and one reason to change: `Invoice` handles domain logic, `InvoiceRepository` handles persistence, and `InvoicePrinter` handles output.

---

## O — Open/Closed Principle (OCP)

**Classes should be open for extension but closed for modification.** You should be able to add new behavior without editing existing, tested code.

### ❌ Violates OCP

```php
class DiscountCalculator
{
    public function calculate(string $customerType, float $amount): float
    {
        if ($customerType === 'regular') {
            return $amount * 0.95;
        } elseif ($customerType === 'vip') {
            return $amount * 0.85;
        } elseif ($customerType === 'employee') {
            return $amount * 0.50;
        }
        // Every new customer type means editing this method again
        return $amount;
    }
}
```

### ✅ Follows OCP

```php
interface DiscountStrategy
{
    public function apply(float $amount): float;
}

class RegularDiscount implements DiscountStrategy
{
    public function apply(float $amount): float
    {
        return $amount * 0.95;
    }
}

class VipDiscount implements DiscountStrategy
{
    public function apply(float $amount): float
    {
        return $amount * 0.85;
    }
}

class EmployeeDiscount implements DiscountStrategy
{
    public function apply(float $amount): float
    {
        return $amount * 0.50;
    }
}

class DiscountCalculator
{
    public function calculate(DiscountStrategy $strategy, float $amount): float
    {
        return $strategy->apply($amount);
    }
}
```

Adding a new discount type (e.g. `SeasonalDiscount`) means creating a new class, not touching `DiscountCalculator`.

---

## L — Liskov Substitution Principle (LSP)

**Subtypes must be substitutable for their base types** without breaking the correctness of the program. If code works with a parent class, it should work equally well with any child class.

### ❌ Violates LSP

```php
class Bird
{
    public function fly(): string
    {
        return "Flying high!";
    }
}

class Penguin extends Bird
{
    public function fly(): string
    {
        // Penguins can't fly — this breaks the contract of Bird
        throw new \Exception("Penguins can't fly!");
    }
}

function makeBirdFly(Bird $bird): void
{
    echo $bird->fly();
}

makeBirdFly(new Penguin()); // Crashes at runtime — LSP violated
```

Any code that expects a `Bird` and calls `fly()` will unexpectedly break when given a `Penguin`, even though `Penguin` is technically a valid subclass.

### ✅ Follows LSP

```php
interface Bird
{
    public function eat(): string;
}

interface FlyingBird extends Bird
{
    public function fly(): string;
}

class Eagle implements FlyingBird
{
    public function eat(): string { return "Eagle eating fish"; }
    public function fly(): string { return "Eagle soaring"; }
}

class Penguin implements Bird
{
    public function eat(): string { return "Penguin eating fish"; }
    // No fly() method — Penguin never promises to fly
}

function makeBirdFly(FlyingBird $bird): void
{
    echo $bird->fly();
}

makeBirdFly(new Eagle()); // Safe — only FlyingBird types are accepted
```

By separating the "can fly" behavior into its own interface, we avoid forcing non-flying birds into a contract they can't honor.

---

## I — Interface Segregation Principle (ISP)

**Clients should not be forced to depend on methods they don't use.** Prefer several small, specific interfaces over one large, general-purpose one.

### ❌ Violates ISP

```php
interface Worker
{
    public function work(): void;
    public function eat(): void;
    public function sleep(): void;
}

class HumanWorker implements Worker
{
    public function work(): void { echo "Human working"; }
    public function eat(): void { echo "Human eating"; }
    public function sleep(): void { echo "Human sleeping"; }
}

class RobotWorker implements Worker
{
    public function work(): void { echo "Robot working"; }

    public function eat(): void
    {
        // Robots don't eat — forced to implement a meaningless method
        throw new \Exception("Robots don't eat!");
    }

    public function sleep(): void
    {
        // Robots don't sleep either
        throw new \Exception("Robots don't sleep!");
    }
}
```

### ✅ Follows ISP

```php
interface Workable
{
    public function work(): void;
}

interface Eatable
{
    public function eat(): void;
}

interface Sleepable
{
    public function sleep(): void;
}

class HumanWorker implements Workable, Eatable, Sleepable
{
    public function work(): void { echo "Human working"; }
    public function eat(): void { echo "Human eating"; }
    public function sleep(): void { echo "Human sleeping"; }
}

class RobotWorker implements Workable
{
    public function work(): void { echo "Robot working"; }
    // Only implements what actually applies to it
}
```

Each class implements only the interfaces relevant to its real capabilities.

---

## D — Dependency Inversion Principle (DIP)

**High-level modules should not depend on low-level modules; both should depend on abstractions.** Depend on interfaces, not concrete implementations.

### ❌ Violates DIP

```php
class MySQLDatabase
{
    public function connect(): void
    {
        echo "Connected to MySQL";
    }
}

class UserRepository
{
    private MySQLDatabase $database;

    public function __construct()
    {
        // Hard-coded dependency — tightly coupled to MySQL
        $this->database = new MySQLDatabase();
    }

    public function getUsers(): array
    {
        $this->database->connect();
        return [];
    }
}
```

Switching to PostgreSQL or mocking the database for a test means rewriting `UserRepository`.

### ✅ Follows DIP

```php
interface DatabaseInterface
{
    public function connect(): void;
}

class MySQLDatabase implements DatabaseInterface
{
    public function connect(): void
    {
        echo "Connected to MySQL";
    }
}

class PostgreSQLDatabase implements DatabaseInterface
{
    public function connect(): void
    {
        echo "Connected to PostgreSQL";
    }
}

class UserRepository
{
    public function __construct(private DatabaseInterface $database) {}

    public function getUsers(): array
    {
        $this->database->connect();
        return [];
    }
}

// Usage — the dependency is injected, not hard-coded
$repository = new UserRepository(new PostgreSQLDatabase());
```

`UserRepository` now depends on the `DatabaseInterface` abstraction, not a specific database engine. This makes it trivial to swap implementations or inject a mock in unit tests.

---

## Quick Reference Table

| Principle | One-line rule | PHP mechanism typically used |
|---|---|---|
| **S**ingle Responsibility | One class, one reason to change | Split classes by concern |
| **O**pen/Closed | Extend behavior, don't modify existing code | Interfaces + polymorphism, Strategy pattern |
| **L**iskov Substitution | Subclasses must honor the parent's contract | Careful interface design, avoid throwing on inherited methods |
| **I**nterface Segregation | Don't force unused methods on implementers | Small, focused interfaces |
| **D**ependency Inversion | Depend on abstractions, not concretions | Constructor injection, interfaces/type-hinting |

## Why This Matters

Together, these principles reduce **coupling** and increase **cohesion**. Code that follows SOLID is:

- Easier to test (dependencies can be mocked via interfaces)
- Easier to extend (new features via new classes, not edited ones)
- Easier to understand (each class has a clear, narrow purpose)
- Safer to change (a change in one area is less likely to break another)

SOLID isn't a strict rulebook to apply everywhere at all costs — over-engineering small scripts with five interfaces per feature can add unnecessary complexity. It's most valuable in growing codebases where multiple developers touch shared logic over time.
