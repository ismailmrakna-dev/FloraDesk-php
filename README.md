# 🌿 FloraDesk Admin

**Plant Nursery Management System – PHP & MySQL**

FloraDesk Admin is a web-based management application designed to simplify plant nursery operations. It allows administrators to manage plant inventory, monitor stock levels, manage customer orders, and access useful business information.

This project is the Back-End development phase of FloraDesk, introducing PHP and PDO to connect the existing web application to a MySQL relational database.

---

## 🚀 Technologies

| Technology | Purpose |
|---|---|
| PHP 8 | Back-End development |
| PDO | Database connectivity |
| MySQL 8.4 | Relational database |
| Docker | Development environment |
| HTML5 | Page structure |
| CSS3 | Interface styling |
| JavaScript | Front-End interactions |
| Git & GitHub | Version control |

---

## 📁 Project Structure

```text
FloraDesk-php/
│
├── config.php
│
├── src/
│   ├── plantes.php
│   ├── categories.php
│   ├── commandes.php
│   └── dashboard.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── database/
│   ├── schema.sql
│   └── data.sql
│
├── css/
├── assets/
│
├── index.php
├── ajouter-plante.php
├── modifier-plante.php
├── supprimer-plante.php
├── commandes.php
├── detail-commande.php
├── dashboard.php
│
├── docker-compose.yml
├── veille.md
├── .env.example
├── .gitignore
└── README.md
```

---

## ⚙️ Installation & Configuration

### 1. Clone the repository

```bash
git clone https://github.com/ismailmrakna-dev/FloraDesk-php.git

cd FloraDesk-php
```

### 2. Start Docker containers

Make sure Docker Desktop is running.

```bash
docker compose up -d
```

Check the containers:

```bash
docker compose ps
```

### 3. Configure the database

Create your environment configuration using `.env.example` as a reference.

Configure the database connection according to your Docker settings:

- Host: `127.0.0.1`
- Port: Your configured MySQL port
- Database: `floradesk`
- Username: Your configured MySQL user
- Password: Your configured MySQL password

Import the database schema and sample data using the provided SQL files.

### 4. Start the PHP development server

Make sure PHP 8 and the `pdo_mysql` extension are installed.

```bash
php -v
php -m
```

Start the server:

```bash
php -S localhost:8000
```

Open the application:

http://localhost:8000

---

## ✨ Main Features

### 🌱 Plant Management

- Display all plants.
- Add new plants.
- Update existing plant information.
- Delete plants.
- Search plants by name.
- Filter plants by category.
- Monitor critical stock levels.

### 📦 Order Management

- Display customer orders.
- View order details.
- Display ordered plants and quantities.
- Calculate order subtotals and totals.
- Track order statuses.

### 📊 Dashboard

- Display inventory statistics.
- Monitor available stock.
- Identify plants below their alert thresholds.
- Display useful business information.

---

## 🔐 Security

The application follows important Back-End security practices:

- **PDO Prepared Statements:** protect SQL queries against SQL injection.
- **htmlspecialchars():** protect HTML output against XSS.
- **Server-side validation:** validate submitted form data.
- **Session management:** manage temporary messages and application state.
- **Database constraints:** preserve data integrity.
- **Transactions:** maintain consistency when multiple database operations must succeed together.

---

## 🗄️ Database

FloraDesk uses a relational MySQL database.

Main entities:

- `plante`
- `categorie`
- `fournisseur`
- `client`
- `commande`
- `plante_fournisseur`
- `ligne_commande`

The database includes primary keys, foreign keys, constraints and relational associations.

---

## 📚 Learning Objectives

This project provides practical experience with:

- PHP fundamentals and server-side development.
- PDO database connectivity.
- CRUD operations.
- SQL queries and relational database management.
- PHP forms and input validation.
- Sessions and error handling.
- SQL injection and XSS prevention.
- Docker-based development.
- Separation of application logic and presentation.

---

## 🎯 Bonus Features

- [ ] Implement order creation with automatic stock updates.
- [ ] Use SQL transactions for order processing.
- [ ] Implement order cancellation and stock restoration.
- [ ] Prevent duplicate stock restoration.

---

## 📸 Screenshots

Add screenshots of the completed application here.

| Plant Management | Dashboard |
|---|---|
| Add plant management screenshot | Add dashboard screenshot |

| Order Management | Plant Details |
|---|---|
| Add orders screenshot | Add details screenshot |

---

## 👨‍💻 Author

**Ismail Mrakna**

- GitHub: [@ismailmrakna-dev](https://github.com/ismailmrakna-dev)

---

## 📄 Project Information

**Project:** FloraDesk Admin  
**Development:** PHP & MySQL Back-End  
**Database:** MySQL 8.4  
**Environment:** Docker  
**Training:** YouCode – Brief 2

---

*FloraDesk Admin – Simplifying plant nursery management through web development.* 🌿
