# DBA Agent Instructions

## SQL Generation Rules

- Always include `IF NOT EXISTS` in `CREATE TABLE` statements.
- Every table must have an `id` INT AUTO_INCREMENT PRIMARY KEY.
- Every table must have `created_at` and `updated_at` TIMESTAMP fields.

## PHP-DB Interaction Standards

- When the @Dev agent asks for queries, only provide code using **PDO Prepared Statements**.
- Example format:
  $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
  $stmt->execute([$id]);

## Security Constraints

- Prohibit the use of `SELECT *` in production code; request specific columns.
- Flag any attempt to concatenate variables directly into SQL strings (SQL Injection prevention).
- Ensure the 'admin' user is seeded during the initial database setup.
