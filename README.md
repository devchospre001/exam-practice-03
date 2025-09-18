# SQL JOINs Documentation

## 1. What a JOIN is

A JOIN combines rows from two or more tables based on a related column between them.

**Example:** You have employees and customers, and each customer has a `salesRepEmployeeNumber` that links to `employeeNumber`. You can combine them to see which employee is responsible for which customer.

## 2. Types of JOINs

### A. INNER JOIN (default JOIN)

```sql
SELECT * FROM employees e 
JOIN customers c ON e.employeeNumber = c.salesRepEmployeeNumber;
```

- Returns only rows that have matches in both tables
- If an employee has no customers, that employee will not appear
- Use this when you only care about matched data

**In your code:**
```sql
JOIN orderdetails od ON o.orderNumber = od.orderNumber
```
You want only orders that have order details, so INNER JOIN is correct.

### B. LEFT JOIN (or LEFT OUTER JOIN)

```sql
SELECT * FROM employees e 
LEFT JOIN customers c ON e.employeeNumber = c.salesRepEmployeeNumber;
```

- Returns all rows from the left table (employees), even if there's no match in the right table (customers)
- If no match exists, the right table columns are NULL
- Use this when you want all rows from the main table, even if no related rows exist

**In your code:**
```sql
LEFT JOIN payments p ON c.customerNumber = p.customerNumber
```
You want every employee, even if they have no payments yet. `COALESCE(SUM(p.amount), 0)` ensures that employees with no payments still show 0 instead of NULL.

## 3. When to choose JOIN type

| Use Case | JOIN Type | Example |
|----------|-----------|---------|
| Only care about rows that match in both tables | INNER JOIN | Orders with order details |
| Want all rows from main table, even if related table has no match | LEFT JOIN | Employees with payments (even if some have 0) |
| Want all rows from right table, even if left table has no match | RIGHT JOIN | Less common, like payments that exist even without an employee (rare) |
| Want all rows from both tables, matched or not | FULL OUTER JOIN | Rare in MySQL; returns everything |

## 4. Quick visual

Suppose employees and customers:

**Employees Table**
| employeeNumber | name |
|----------------|------|
| 1              | Alice|
| 2              | Bob  |

**Customers Table**
| customerNumber | salesRepEmployeeNumber |
|----------------|------------------------|
| 100            | 1                      |

- **INNER JOIN:** only Alice shows (Bob has no customer)
- **LEFT JOIN:** Alice and Bob show (Bob's customer fields are NULL)

## ✅ Key takeaway for your DAO methods:

- **Employee performance report:** Use LEFT JOIN because some employees may not have customers or payments yet, but you still want them in the report
- **Order details:** Use JOIN because an order must have order details, otherwise it doesn't make sense in the report
