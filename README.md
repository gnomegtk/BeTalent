# Multi-Gateway Payment API (BeTalent Tech)

This project is a multi-gateway payment manager built with Laravel 10. It features modular gateway integration, role-based access control (RBAC), and is designed for secure, high-precision transaction handling.

> **Note:** Due to local environment constraints during the final development phase, not all endpoints have been fully verified through the Swagger UI. However, core logic and service integrations have been implemented following the project requirements.

---

## 🚀 Features
- **RESTful API**: Built with Laravel 10.
- **Database**: MySQL persistence.
- **RBAC Authentication**: Roles include ADMIN, MANAGER, FINANCE, and USER.
- **Modular Gateways**: Support for Gateway One, Gateway Two, and easily extensible for others.
- **Transaction Logic**: Handling with fallback mechanisms and refund support.
- **Precision Architecture**: Monetary values are stored as **cents (integers)** to prevent rounding errors.
- **Service Layer**: Business logic isolated in Service classes for maintainability.
- **TDD Ready**: Suite of tests included via PHPUnit.
- **Documentation**: Fully integrated **OpenAPI/Swagger** (via `l5-swagger`).

---

## 🗄 Database Schema
- **users**: Authentication and role management.
- **gateways**: Gateway configuration (URL, status, priority).
- **clients**: Customer data.
- **products**: Product catalog (prices stored in cents).
- **transactions**: Payment history (status, amount, gateway references).
- **transaction_products**: Pivot for products included in each payment.

---

## 🔧 Installation & Setup

Follow these steps to get the project running locally:

### 1. Clone and Install Dependencies
```bash
git clone [https://github.com/gnomegtk/BeTalent.git](https://github.com/gnomegtk/BeTalent.git)
cd BeTalent
composer install