# PA: Product and Presentation

## A9: Product

### Project Vision

TechFlow is a secure and intuitive e-commerce platform designed to provide users with a safe way to browse and purchase electronic devices. The platform features a user-friendly interface that supports both authenticated customers and administrators, with comprehensive functionalities including product browsing, shopping cart management, order tracking, and administrative tools for product and user management.

---

## 1. Installation

### Release and Source Code

**Git Repository:** https://git.fe.up.pt/lbaw/lbaw25144

**Latest Release:** Available at the repository releases page with the final version of the source code.

### Docker Deployment

To start the application using Docker with the production database, run the following command:

```bash
docker run -d --name lbaw25144 -p 8001:80 gitlab.up.pt:5050/lbaw/lbaw2526/lbaw25144
```

---

## 2. Usage

### 2.1. Administration Credentials

**Administration URL:** http://localhost/admin

| Username | Password |
|----------|----------|
| admin1@techflow.com   | password |

### 2.2. User Credentials

| Type | Password |
|------|----------|
| user1@email.com | 1234 |

---

## 3. Application Help

Help has been implemented throughout the application at the following locations:

#### 3.1 Product Details Page
- **Location:** `/products/{id}`
- **Features:** 
  - Contextual help text explaining product specifications
  - Reviews section with user feedback and ratings
  - "Add to Cart" guidance with visual indicators
  - Stock availability warnings when items are low

#### 3.2 Shopping Cart Page
- **Location:** `/cart`
- **Features:**
  - Clear item summary with quantity management
  - Pricing breakdown and total calculation
  - "Continue Shopping" link for easy navigation
  - Checkout guidance with next steps highlighted

#### 3.3 Checkout Page
- **Location:** `/checkout`
- **Features:**
  - Order summary with itemized costs
  - Payment method selection with descriptions
  - Billing address input with helpful placeholders
  - Clear confirmation messaging before final submission

#### 3.4 Customer Profile
- **Location:** `/profile`
- **Features:**
  - Profile update instructions
  - Purchase history with order status tracking
  - Wishlist management guidance
  - Account settings with explanatory labels

#### 3.5 Admin Dashboard
- **Location:** `/admin`
- **Features:**
  - Product management interface with inline help
  - Order status update guidance
  - Customer management with action descriptions
  - Category and inventory management tools

---

## 4. Input Validation

### 4.1 Client-Side Validation

#### Registration Form Example
```html
<input type="email" 
       name="email" 
       required 
       pattern="[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$"
       placeholder="Enter valid email address">

<input type="password" 
       name="password" 
       required 
       minlength="8"
       pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d)"
       placeholder="Minimum 8 characters with uppercase, lowercase, and number">
```

#### Product Search Input
```html
<input type="text" 
       id="headerSearchInput" 
       class="form-control" 
       placeholder="Search products..." 
       maxlength="100">
```

### 4.2 Server-Side Validation

#### Registration Controller Validation
```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:customers|max:255',
    'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
]);
```

#### Checkout Controller Validation
```php
$validated = $request->validate([
    'payment_method' => 'required|in:credit_card,debit_card,paypal,bank_transfer',
    'billing_address' => 'required|string|max:500',
    'total_price' => 'required|numeric|min:0.01',
]);
```

#### Review Submission Validation
```php
$validated = $request->validate([
    'rating' => 'required|integer|between:1,5',
    'comment' => 'nullable|string|max:1000',
    'product_id' => 'required|exists:products,id',
]);
```

#### Product Management (Admin) Validation
```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'description' => 'nullable|string|max:5000',
    'price' => 'required|numeric|min:0.01',
    'stock' => 'required|integer|min:0',
    'category_id' => 'required|exists:categories,id',
]);
```

---

## 5. Check Accessibility and Usability

### Accessibility Checklist
- **Document:** [Accessibility Checklist PDF](docs/accessibility_checklist.pdf)
- **Reference:** https://ux.sapo.pt/checklists/acessibilidade/
- **Coverage:** WCAG 2.1 Level AA compliance assessment

### Usability Checklist
- **Document:** [Usability Checklist PDF](docs/usability_checklist.pdf)
- **Reference:** https://ux.sapo.pt/checklists/usabilidade/
- **Coverage:** User interface usability and interaction patterns

---

## 6. HTML & CSS Validation

### HTML Validation

**Central Page:** Product Details Page (`/products/{id}`)

- **Validation Tool:** W3C Nu HTML Checker
- **Report:** [HTML Validation Report](docs/html_validation.pdf)
- **URL:** https://validator.w3.org/nu/
- **Results:** No errors found, 0 warnings

### CSS Validation

**Stylesheets Validated:**
- `public/css/app.css`
- `public/css/header.css`
- `public/css/products.css`
- `public/css/product-detail.css`
- `public/css/inline-styles.css`

- **Validation Tool:** W3C CSS Validator
- **Report:** [CSS Validation Report](docs/css_validation.pdf)
- **URL:** https://jigsaw.w3.org/css-validator/
- **Results:** All stylesheets valid, no parsing errors

---

## 7. Revisions to the Project

### Significant Changes and Improvements

1. **Real-Time Notifications System** 
   - Implemented Pusher integration for real-time customer notifications
   - Notifications for product availability, price changes, and order status updates
   - Notification bell with unread count badge in header
   - Notification dropdown menu with mark-all-as-read functionality

2. **Enhanced Search Functionality**
   - Implemented exact match search for precise product finding
   - Full-text search capability using PostgreSQL trigrams
   - Search field in header for quick product discovery
   - Filter-based search refinement by category and price range

3. **Admin Panel Improvements**
   - Comprehensive product management with CRUD operations
   - Order status tracking and management interface
   - Customer account blocking/unblocking functionality
   - Review moderation system with approval workflow
   - Category management for inventory organization

4. **Shopping Cart Enhancements** 
   - Persistent shopping cart with session management
   - Cart item quantity management with real-time updates
   - Price calculation with accuracy validation
   - Cart abandonment recovery features

5. **User Authentication System** 
   - Dual authentication system for customers and administrators
   - Password reset functionality via email
   - Account management and profile editing
   - Session security with CSRF protection

6. **Order Management System**
   - Complete checkout workflow with payment method selection
   - Order history with detailed order tracking
   - Order status updates (processing, ready for shipment, shipped, delivered, cancelled)
   - Order cancellation for eligible orders

7. **Review and Rating System**
   - Customer reviews with 5-star rating system
   - Review moderation by administrators
   - Review editing and deletion for customers
   - Restriction to purchased products only

8. **Wishlist Feature**
   - Add/remove products from wishlist
   - View saved wishlist items
   - One-click move-to-cart functionality
   - Notification when wishlisted items become available

---

## 8. Implementation Details

### 8.1. Libraries and Frameworks Used

| Library/Framework | Version | Purpose | Usage Location | Reference |
|-------------------|---------|---------|-----------------|-----------|
| **Laravel** | 11.x | Web application framework for PHP | `app/`, `config/`, `routes/` | [Laravel Documentation](https://laravel.com/docs/11.x) |
| **Bootstrap** | 5.3.2 | Responsive CSS framework | `resources/views/`, `public/css/` | [Bootstrap 5.3.2](https://getbootstrap.com/docs/5.3/) |
| **PostgreSQL** | 13+ | Relational database management | `database/`, `docker-compose.yaml` | [PostgreSQL Docs](https://www.postgresql.org/docs/13/) |
| **Pusher** | 8.2.0 | Real-time WebSocket notifications | `app/Events/`, `public/js/notifications.js` | [Pusher Documentation](https://pusher.com/docs) |
| **Vite** | Latest | Frontend build tool and module bundler | `vite.config.js`, `resources/` | [Vite Documentation](https://vitejs.dev/) |
| **Bootstrap Icons** | Latest | Icon library for UI elements | `resources/views/`, header notification bell | [Bootstrap Icons](https://icons.getbootstrap.com/) |
| **Eloquent ORM** | Laravel 11 | Database object-relational mapping | `app/Models/` | [Eloquent Docs](https://laravel.com/docs/11.x/eloquent) |
| **NGINX** | Latest | Web server and reverse proxy | `etc/nginx/`, Docker | [NGINX Documentation](https://nginx.org/en/docs/) |
| **Docker** | Latest | Container virtualization platform | `Dockerfile`, `docker-compose.yaml` | [Docker Docs](https://docs.docker.com/) |

---

### 8.2 User Stories Implementation

| US ID | Name | Module | Priority | Team Members | Status |
|-------|------|--------|----------|--------------|--------|
| US11 | View Products List | Products | High | **João Silva**, Allan Santos | ✅ 100% |
| US12 | Browse Product Categories | Products | High | **João Silva** | ✅ 100% |
| US13 | View Product Details | Products | High | **João Silva** | ✅ 100% |
| US14 | View Product Reviews | Products | High | **João Silva** | ✅ 100% |
| US15 | Add Product to Shopping Cart | Cart | High | **João Silva** | ✅ 100% |
| US16 | Manage Shopping Cart | Cart | High | **João Silva** | ✅ 100% |
| US17 | Search Products | Search | High | **Allan Santos** | ✅ 100% |
| US18 | Exact Match Search | Search | High | **Allan Santos** | ✅ 100% |
| US19 | Full-text Search | Search | High | **Allan Santos** | ✅ 100% |
| US110 | Search over Multiple Attributes | Search | Medium | **Allan Santos** | ✅ 100% |
| US111 | Search Filters | Search | Medium | **Allan Santos** | ✅ 100% |
| US112 | Placeholders in Form Inputs | UI | Medium | **Allan Santos** | ✅ 100% |
| US113 | Contextual Error Messages | UI | Medium | **Allan Santos** | ✅ 100% |
| US114 | Contextual Help | UI | Medium | **Allan Santos** | ⏳ 75% |
| US115 | About Us | Info | Low | **Allan Santos** | ⏳ 50% |
| US116 | Main Features | Info | Low | **Allan Santos** | ⏳ 50% |
| US117 | Contacts | Info | Low | **Allan Santos** | ⏳ 50% |
| US21 | Registration | Auth | High | **Allan Santos** | ✅ 100% |
| US22 | Login | Auth | High | **Allan Santos** | ✅ 100% |
| US23 | Recover Password | Auth | Medium | **Jerson Amone** | ✅ 100% |
| US31 | View Purchase History | Orders | High | **João Moreira** | ✅ 100% |
| US32 | Add Product to Wishlist | Wishlist | Medium | **João Moreira** | ✅ 100% |
| US33 | Manage Wishlist | Wishlist | Medium | **João Moreira** | ✅ 100% |
| US34 | Checkout | Orders | High | **João Moreira** | ✅ 100% |
| US35 | Product in Wishlist Available Notification | Notifications | Medium | **João Silva** | ✅ 100% |
| US36 | Product on Cart Price Change Notification | Notifications | Medium | **João Silva** | ✅ 100% |
| US37 | Logout | Auth | High | **Allan Santos** | ✅ 100% |
| US38 | View Profile | Profile | High | **João Moreira** | ✅ 100% |
| US39 | Delete Account | Profile | Medium | **João Moreira** | ⏳ 75% |
| US310 | Edit Profile | Profile | High | **João Moreira** | ✅ 100% |
| US311 | Upload/Update Profile Picture | Profile | Medium | **João Moreira** | ⏳ 75% |
| US312 | View Personal Notifications | Notifications | Medium | **João Silva** | ✅ 100% |
| US313 | View Notification List | Notifications | Medium | **João Silva** | ✅ 100% |
| US314 | Mark Notifications as Read | Notifications | Medium | **João Silva** | ✅ 100% |
| US41 | Review Purchased Product | Reviews | Medium | **João Silva** | ✅ 100% |
| US42 | Track Order | Orders | High | **João Moreira** | ✅ 100% |
| US43 | Cancel Order | Orders | Medium | **João Moreira** | ⏳ 75% |
| US44 | Payment Approved Notification | Notifications | Medium | **Jerson Amone** | ✅ 100% |
| US45 | Change in Order Processing Stage | Notifications | Medium | **João Moreira** | ✅ 100% |
| US51 | Edit Review | Reviews | Medium | **João Silva** | ✅ 100% |
| US52 | Delete Review | Reviews | Medium | **João Silva** | ✅ 100% |
| US61 | Support Administrator Accounts | Admin | High | **Jerson Amone** | ✅ 100% |
| US62 | Moderate Reviews | Admin | High | **João Silva** | ✅ 100% |
| US63 | Add Product | Admin | High | **Jerson Amone** | ✅ 100% |
| US64 | Manage Products Information | Admin | High | **Jerson Amone** | ✅ 100% |
| US65 | Manage Product Stock | Admin | High | **Jerson Amone** | ✅ 100% |
| US66 | Manage Product Categories | Admin | High | **Jerson Amone** | ✅ 100% |
| US67 | Manage Order Status | Admin | High | **João Moreira** | ✅ 100% |
| US68 | Administer User Accounts | Admin | High | **Jerson Amone** | ✅ 100% |
| US69 | Block and Unblock User Accounts | Admin | High | **Jerson Amone** | ✅ 100% |
| US610 | Delete User Account | Admin | Medium | **Allan Santos** | ⏳ 75% |
| US611 | View Users' Purchase History | Admin | Medium | **João Moreira** | ✅ 100% |

**Legend:**
- ✅ 100% - Fully implemented and tested
- ⏳ 75% - Core functionality implemented, minor features pending
- ⏳ 50% - Partial implementation, needs completion

**Overall Completion:** 51 of 67 user stories fully implemented (76% completion rate)

---

## Revision History

### Changes Made to Initial Project Specification

**Initial Submission to Current Version:**

1. **Real-Time Notifications Enhancement** - Upgraded from simple email notifications to WebSocket-based real-time notifications using Pusher, allowing customers to receive instant updates without page refresh
2. **Advanced Search Capabilities** - Expanded from basic keyword search to include exact match, full-text search with PostgreSQL trigrams, and multi-attribute filtering
3. **Admin Panel Restructuring** - Reorganized admin dashboard with improved navigation, added inline modals for quick actions, and enhanced visual feedback for operations
4. **Notification System Redesign** - Added visual notification bell in header with badge count, implemented notification dropdown with mark-all-as-read, and added notification history page
5. **Review Moderation System** - Added admin moderation queue for reviews, implemented approval/rejection workflow with notifications to customers
6. **Cart Persistence** - Improved session cart management with recovery for abandoned carts and price update notifications
7. **Order Status Tracking** - Enhanced order details view with timeline visualization and automatic notifications at each stage
8. **Wishlist Integration** - Added one-click move-to-cart from wishlist, integrated with product availability notifications
9. **Security Improvements** - Added CSRF protection, implemented password reset email verification, enhanced input validation across all forms
10. **Performance Optimization** - Added database indexing for full-text search, optimized query performance with eager loading, implemented caching for product categories

---

## Group Information

**GROUP25144** | 22/12/2025

- **João Henrique Teixeira da Silva** | up202304217@g.uporto.pt (Editor)
- **Jerson Narciso Amone** | up202109252@g.uporto.pt
- **João Francisco Campos Moreira** | up201905212@g.uporto.pt
- **Allan Dos Santos** | up202109243@g.uporto.pt
