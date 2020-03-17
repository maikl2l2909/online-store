# Enterprise Multi-Dashboard E-Commerce Suite

A large-scale production e-commerce application built on the **Yii2 PHP Framework**. It is designed with a multi-tenant/multi-role infrastructure, accommodating diverse user workflows through custom dashboard interfaces for Wholesale Buyers, Couriers, Shippers, and Platform Administrators.

---

## 🚀 Key Features

- **Multi-Dashboard Workflow:**
  - **Frontend Storefront:** standard customer catalog browsing, shopping cart, favorite lists, and checkout.
  - **Wholesale (OPT) Dashboard:** Dedicated pricing, bulk orders, and buyer-specific catalog configurations.
  - **Courier Dashboard:** Mobile-responsive interface for local delivery agents to manage routes, confirm deliveries, and update courier balances.
  - **Shipper Dashboard:** Interface for package preparation, parcel label printing, and shipment logging.
  - **Backend Admin Panel:** Complete inventory management, order tracking, RBAC access control, tax configuration, and site settings.
- **Integrations & Feeds:**
  - **Google Merchant Center:** Automated generation of product XML feeds conforming to Google's specification.
  - **Yandex Market:** Custom XML syndication feeds for catalog marketing.
  - **Postage & Logistics:** Integration with Belpost tracking APIs for parcel status updates and delivery logs.
- **Accounting & Reporting:**
  - Detailed vendor reporting with revenue share splits.
  - Statistical reports for un-received orders and delivery delay alerts.
  - Sales receipts printing and daily order balance logs.

---

## 🛠️ Technology Stack

- **Language:** PHP
- **Framework:** Yii2 (Advanced Application Template)
- **Database:** MySQL
- **Cache & Storage:** File-based key-storage registry

---

## 📁 Repository Structure

```
├── backend/            # Admin operations & statistics panel
├── frontend/           # Public retail storefront & API endpoints
├── opt/                # Wholesale client dashboard & API
├── courier/            # Delivery agent portal
├── shipper/            # Warehouse shipping & preparation dashboard
├── console/            # CLI commands (Google Merchant, XML syndication, Queue handlers)
├── common/             # Share models, business logic helper classes, & configurations
```

---

## 🔌 API Documentation

The system exposes RESTful API endpoints under `/frontend/modules/api/v1` for authenticating users, synchronizing products, logging transaction statuses, and feeding external courier helper applications.

---

## ⚙️ Quick Installation

### Requirements

- PHP 8 (with `gd`, `intl`, `mbstring`, `pdo_mysql` extensions)
- Composer
- MySQL or PostgreSQL

### Setup Steps

1. Clone the repository:
  ```bash
   git clone https://github.com/maikl2l2909/online-store.git
   cd online-store
  ```
2. Install PHP dependencies:
  ```bash
   composer install
  ```
3. Initialize the application environment:
  ```bash
   php init
  ```
   *(Select `Development` or `Production` environment setup, which configures local config base files).*
4. Configure database connection in `common/config/main-local.php`.
5. Run migrations to initialize schema and seed basic RBAC roles:
  ```bash
   php yii migrate
  ```
6. Start dev server:
  ```bash
   php yii serve
  ```

