# TASK 5
A simple PHP app with user registration, login, and CRUD operations.

Structure
├── 📁 Native/
│   ├── 📄 connection.php
│   ├── 📄 bootstrapCss.php
│   ├── 📄 bootstrapJs.php
│   ├── 📄 navbar.php
│   ├── 📄 index.php
│   ├── 📄 login.php
│   ├── 📄 register.php
│   ├── 📄 allUsers.php
│   ├── 📄 update.php
│   ├── 📄 profile.php
│   └── 📄 server.php
│
└── 📁 OOP/
    ├── 📄 Database.php
    ├── 📄 User.php
    ├── 📄 bootstrapCss.php
    ├── 📄 bootstrapJs.php
    ├── 📄 navbar.php
    ├── 📄 index.php
    ├── 📄 login.php
    ├── 📄 register.php
    ├── 📄 allUsers.php
    ├── 📄 update.php
    ├── 📄 profile.php
    └── 📄 server.php

📁 Native
connection.php  → connects to database (PDO)
bootstrapCss.php → bootstrap CSS links
bootstrapJs.php  → bootstrap JS links
navbar.php       → top navigation bar

login.php        → login form
register.php     → register form
allUsers.php     → show all students table
update.php       → edit student form
profile.php      → show my profile
server.php       → handles all actions
                   (login/register/update/delete/logout)


📁 OOP
Database.php     → Singleton DB connection class
User.php         → User class with all methods
                   (register/login/update/delete/getAll/getById)
bootstrapCss.php → bootstrap CSS links
bootstrapJs.php  → bootstrap JS links
navbar.php       → top navigation bar
login.php        → login form
register.php     → register form
allUsers.php     → show all students table
update.php       → edit student form
profile.php      → show my profile
server.php       → handles all actions using User class

