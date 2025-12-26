PHP Search Form Assignment
--------------------------------------

Files included:
- index.php : Contains the form and secure search using prepared statements.

Database requirements:
- Database name: testdb
- Table name: users
- Columns: id (INT), name (VARCHAR)

Testing:
1. Try searching for a valid name.
2. Try SQL injection like: ' OR '1'='1  
   -> It won't work because prepared statements secure the query.
