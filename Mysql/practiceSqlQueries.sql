**Must-practice SQL queries**

1. Find the second-highest salary.

SELECT DISTINCT salary FROM employees ORDER BY salary DESC LIMIT 1 OFFSET 1;

2. Find duplicate email records.

SELECT email, COUNT(*) AS total 
FROM users
GROUP BY email 
HAVING COUNT(*) > 1;

3. Calculate month-wise salary.

SELECT
    YEAR(payment_date) AS year,
    MONTH(payment_date) AS month,
    MONTHNAME(payment_date) AS month_name,
    SUM(salary) AS total_salary
FROM employees
GROUP BY YEAR(payment_date), MONTH(payment_date)
ORDER BY year, month;

4. Find the top 5 customers by revenue.

SELECT
    customer_id,
    customer_name,
    SUM(total_amount) AS total_revenue
FROM orders
GROUP BY customer_id, customer_name
ORDER BY total_revenue DESC
LIMIT 5;

5. Calculate merchant-wise transaction totals.

SELECT
    merchant_id,
    COUNT(*) AS total_transactions,
    SUM(amount) AS total_amount
FROM transactions
WHERE status = 'SUCCESS'
GROUP BY merchant_id
ORDER BY total_amount DESC;


6. Find successful and failed transactions.

SELECT
    SUM(CASE WHEN status = 'SUCCESS' THEN 1 ELSE 0 END) AS successful_count,
    SUM(CASE WHEN status = 'FAILED' THEN 1 ELSE 0 END) AS failed_count,
    SUM(CASE WHEN status = 'SUCCESS' THEN amount ELSE 0 END) AS successful_amount,
    SUM(CASE WHEN status = 'FAILED' THEN amount ELSE 0 END) AS failed_amount
FROM transactions;

7. Find customers with no orders.

SELECT
    c.customer_id,
    c.customer_name
FROM customers c
LEFT JOIN orders o
    ON c.customer_id = o.customer_id
WHERE o.customer_id IS NULL;

8. Calculate total sales by month.

SELECT
    YEAR(sale_date) AS year,
    MONTHNAME(sale_date) AS month,
    SUM(amount) AS total_sales
FROM sales
GROUP BY
    YEAR(sale_date),
    MONTH(sale_date)
ORDER BY
    year ASC,
    MONTH(sale_date) ASC;

9. Find the latest transaction per customer.

SELECT *
FROM (
    SELECT
        transaction_id,
        customer_id,
        amount,
        created_at,
        ROW_NUMBER() OVER (
            PARTITION BY customer_id
            ORDER BY created_at DESC, transaction_id DESC
        ) AS rn
    FROM transactions
) t
WHERE rn = 1;

10. Optimize a slow SQL query.

11 year of experinces wise categies employee exceprince (junioer , mid level and senior ))

select emp_id,emp_name,exp
case 
    when exp<2 then "junior"
    when exp between 2 and 5 then "mide-level"
    else 'senior'
end as employee_categoes
from employee