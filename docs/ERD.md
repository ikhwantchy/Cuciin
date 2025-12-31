# ERD (ENTITY RELATIONSHIP DIAGRAM) - SISTEM CUCIIN

## 📊 DATABASE SCHEMA

### **Total Tables: 18**

---

## 🗂️ ENTITIES & RELATIONSHIPS

### **1. USERS**
```
┌─────────────────────────────────────┐
│             USERS                   │
├─────────────────────────────────────┤
│ PK  id                              │
│     name                            │
│     email (unique)                  │
│     password                        │
│     phone                           │
│     role (admin/customer/employee)  │
│     status (active/inactive)        │
│     email_verified_at               │
│     remember_token                  │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- 1 User → Many Orders (as customer)
- 1 User → Many Addresses
- 1 User → Many ChatSessions
- 1 User → Many Vouchers (customer_vouchers)

---

### **2. CUSTOMERS**
```
┌─────────────────────────────────────┐
│           CUSTOMERS                 │
├─────────────────────────────────────┤
│ PK  id                              │
│ FK  user_id → users.id              │
│     customer_code (unique)          │
│     address                         │
│     loyalty_points                  │
│     total_orders                    │
│     total_spent                     │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- 1 Customer → 1 User
- 1 Customer → Many Orders
- 1 Customer → Many Addresses

---

### **3. EMPLOYEES**
```
┌─────────────────────────────────────┐
│           EMPLOYEES                 │
├─────────────────────────────────────┤
│ PK  id                              │
│ FK  user_id → users.id              │
│     employee_code (unique)          │
│     position                        │
│     salary                          │
│     hire_date                       │
│     status (active/inactive)        │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- 1 Employee → 1 User
- 1 Employee → Many Orders (assigned)

---

### **4. ADDRESSES**
```
┌─────────────────────────────────────┐
│           ADDRESSES                 │
├─────────────────────────────────────┤
│ PK  id                              │
│ FK  user_id → users.id              │
│     label (Rumah/Kantor/Kost)       │
│     address                         │
│     latitude                        │
│     longitude                       │
│     notes                           │
│     is_default (boolean)            │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- Many Addresses → 1 User
- 1 Address → Many Orders (pickup_address)

---

### **5. SERVICES**
```
┌─────────────────────────────────────┐
│            SERVICES                 │
├─────────────────────────────────────┤
│ PK  id                              │
│     name                            │
│     type (kg/piece)                 │
│     price_per_kg                    │
│     price_per_piece                 │
│     description                     │
│     image                           │
│     status (active/inactive)        │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- 1 Service → Many OrderItems

---

### **6. ORDERS**
```
┌─────────────────────────────────────┐
│             ORDERS                  │
├─────────────────────────────────────┤
│ PK  id                              │
│     order_number (unique)           │
│ FK  customer_id → customers.id      │
│ FK  employee_id → employees.id      │
│ FK  address_id → addresses.id       │
│     pickup_date                     │
│     estimated_finish                │
│     actual_finish                   │
│     subtotal                        │
│     admin_fee                       │
│     delivery_fee                    │
│     discount                        │
│     final_amount                    │
│     payment_method                  │
│     payment_status                  │
│     order_status                    │
│     notes                           │
│     midtrans_order_id               │
│     midtrans_transaction_id         │
│     midtrans_payment_type           │
│     midtrans_transaction_status     │
│     midtrans_settlement_time        │
│     paid_at                         │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- Many Orders → 1 Customer
- Many Orders → 1 Employee (optional)
- Many Orders → 1 Address
- 1 Order → Many OrderItems
- 1 Order → Many OrderStatusHistories
- 1 Order → 1 Payment

---

### **7. ORDER_ITEMS**
```
┌─────────────────────────────────────┐
│          ORDER_ITEMS                │
├─────────────────────────────────────┤
│ PK  id                              │
│ FK  order_id → orders.id            │
│ FK  service_id → services.id        │
│     quantity                        │
│     weight (for kg type)            │
│     price                           │
│     total_price                     │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- Many OrderItems → 1 Order
- Many OrderItems → 1 Service

---

### **8. ORDER_STATUS_HISTORIES**
```
┌─────────────────────────────────────┐
│     ORDER_STATUS_HISTORIES          │
├─────────────────────────────────────┤
│ PK  id                              │
│ FK  order_id → orders.id            │
│ FK  user_id → users.id              │
│     status                          │
│     notes                           │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- Many Histories → 1 Order
- Many Histories → 1 User (who updated)

---

### **9. PAYMENTS**
```
┌─────────────────────────────────────┐
│            PAYMENTS                 │
├─────────────────────────────────────┤
│ PK  id                              │
│ FK  order_id → orders.id            │
│     payment_method                  │
│     amount                          │
│     paid_amount                     │
│     change_amount                   │
│     payment_proof (image)           │
│     status                          │
│     verified_by                     │
│     verified_at                     │
│     notes                           │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- 1 Payment → 1 Order

---

### **10. VOUCHERS**
```
┌─────────────────────────────────────┐
│            VOUCHERS                 │
├─────────────────────────────────────┤
│ PK  id                              │
│     code (unique)                   │
│     name                            │
│     type (percentage/fixed)         │
│     value                           │
│     min_transaction                 │
│     max_discount                    │
│     max_usage                       │
│     current_usage                   │
│     valid_from                      │
│     valid_until                     │
│     status (active/inactive)        │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- 1 Voucher → Many CustomerVouchers
- 1 Voucher → Many Orders (via voucher_code)

---

### **11. CUSTOMER_VOUCHERS**
```
┌─────────────────────────────────────┐
│        CUSTOMER_VOUCHERS            │
├─────────────────────────────────────┤
│ PK  id                              │
│ FK  customer_id → customers.id      │
│ FK  voucher_id → vouchers.id        │
│     usage_count                     │
│     last_used_at                    │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- Many CustomerVouchers → 1 Customer
- Many CustomerVouchers → 1 Voucher

---

### **12. BANNERS**
```
┌─────────────────────────────────────┐
│            BANNERS                  │
├─────────────────────────────────────┤
│ PK  id                              │
│     title                           │
│     description                     │
│     image                           │
│     link                            │
│     sort_order                      │
│     status (active/inactive)        │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

---

### **13. AUTH_SLIDERS**
```
┌─────────────────────────────────────┐
│          AUTH_SLIDERS               │
├─────────────────────────────────────┤
│ PK  id                              │
│     title                           │
│     description                     │
│     icon                            │
│     sort_order                      │
│     status (active/inactive)        │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

---

### **14. CHAT_SESSIONS**
```
┌─────────────────────────────────────┐
│          CHAT_SESSIONS              │
├─────────────────────────────────────┤
│ PK  id                              │
│ FK  customer_id → users.id          │
│     session_id (unique)             │
│     status (active/closed)          │
│     last_message_at                 │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- Many ChatSessions → 1 User (customer)
- 1 ChatSession → Many ChatMessages

---

### **15. CHAT_MESSAGES**
```
┌─────────────────────────────────────┐
│          CHAT_MESSAGES              │
├─────────────────────────────────────┤
│ PK  id                              │
│ FK  session_id → chat_sessions.id   │
│ FK  user_id → users.id              │
│     message                         │
│     attachment                      │
│     is_read (boolean)               │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- Many ChatMessages → 1 ChatSession
- Many ChatMessages → 1 User (sender)

---

### **16. NOTIFICATIONS**
```
┌─────────────────────────────────────┐
│         NOTIFICATIONS               │
├─────────────────────────────────────┤
│ PK  id                              │
│ FK  user_id → users.id              │
│     type                            │
│     title                           │
│     message                         │
│     data (JSON)                     │
│     is_read (boolean)               │
│     read_at                         │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- Many Notifications → 1 User

---

### **17. REPORTS**
```
┌─────────────────────────────────────┐
│            REPORTS                  │
├─────────────────────────────────────┤
│ PK  id                              │
│     type (daily/monthly/closing)    │
│     date                            │
│     total_orders                    │
│     total_revenue                   │
│     cash_amount                     │
│     qris_amount                     │
│     transfer_amount                 │
│     data (JSON)                     │
│ FK  created_by → users.id           │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

**Relationships:**
- Many Reports → 1 User (creator)

---

### **18. SETTINGS**
```
┌─────────────────────────────────────┐
│            SETTINGS                 │
├─────────────────────────────────────┤
│ PK  id                              │
│     key (unique)                    │
│     value                           │
│     type (string/number/boolean)    │
│     description                     │
│     created_at                      │
│     updated_at                      │
└─────────────────────────────────────┘
```

---

## 🔗 RELATIONSHIP SUMMARY

### **One-to-One (1:1)**
- Users ↔ Customers
- Users ↔ Employees
- Orders ↔ Payments

### **One-to-Many (1:N)**
- Users → Addresses
- Users → Orders (as customer)
- Users → ChatSessions
- Users → Notifications
- Customers → Orders
- Employees → Orders (assigned)
- Addresses → Orders (pickup)
- Services → OrderItems
- Orders → OrderItems
- Orders → OrderStatusHistories
- Vouchers → CustomerVouchers
- ChatSessions → ChatMessages

### **Many-to-Many (M:N)**
- Customers ↔ Vouchers (via customer_vouchers)

---

## 📐 ERD DIAGRAM (ASCII)

```
┌──────────┐         ┌────────────┐         ┌──────────┐
│  USERS   │1      1 │ CUSTOMERS  │1      N │ ORDERS   │
│          ├─────────┤            ├─────────┤          │
│ • id     │         │ • user_id  │         │ • cust_id│
│ • name   │         │ • code     │         │ • number │
│ • email  │         │ • points   │         │ • total  │
│ • role   │         └────────────┘         │ • status │
└────┬─────┘                                └────┬─────┘
     │1                                          │1
     │                                           │
     │N                                          │N
┌────┴─────┐                              ┌─────┴──────┐
│ADDRESSES │                              │ORDER_ITEMS │
│          │                              │            │
│ • user_id│                              │ • order_id │
│ • address│                              │ • service  │
│ • lat/lng│                              │ • quantity │
└──────────┘                              │ • price    │
                                          └─────┬──────┘
                                                │N
                                                │
                                                │1
                                          ┌─────┴──────┐
                                          │  SERVICES  │
                                          │            │
                                          │ • name     │
                                          │ • type     │
                                          │ • price    │
                                          └────────────┘

┌──────────┐         ┌────────────┐
│ VOUCHERS │N      N │  CUSTOMER  │
│          ├─────────┤  VOUCHERS  │
│ • code   │         │            │
│ • value  │         │ • cust_id  │
│ • expire │         │ • vouch_id │
└──────────┘         └────────────┘

┌──────────┐1      N ┌────────────┐1      N ┌──────────┐
│   CHAT   ├─────────┤    CHAT    ├─────────┤  USERS   │
│ SESSIONS │         │  MESSAGES  │         │          │
│          │         │            │         │ (sender) │
│ • id     │         │ • sess_id  │         └──────────┘
│ • cust_id│         │ • user_id  │
└──────────┘         │ • message  │
                     └────────────┘
```

---

## 📊 CARDINALITY NOTATION

```
1 : 1   = One-to-One
1 : N   = One-to-Many
N : N   = Many-to-Many
```

---

## 🔑 KEY CONSTRAINTS

### **Primary Keys (PK)**
- All tables have `id` as auto-increment primary key

### **Foreign Keys (FK)**
- Enforced with `ON DELETE CASCADE` or `ON DELETE SET NULL`
- Indexed for performance

### **Unique Constraints**
- `users.email`
- `customers.customer_code`
- `employees.employee_code`
- `orders.order_number`
- `vouchers.code`
- `chat_sessions.session_id`

### **Indexes**
- Foreign keys (auto-indexed)
- `orders.order_number`
- `orders.customer_id`
- `orders.payment_status`
- `orders.order_status`
- `users.email`
- `users.role`

---

## 📝 DATA TYPES

### **Common Fields**
- `id`: BIGINT UNSIGNED AUTO_INCREMENT
- `created_at`: TIMESTAMP
- `updated_at`: TIMESTAMP
- `deleted_at`: TIMESTAMP (for soft deletes)

### **String Fields**
- VARCHAR(255) for names, emails
- TEXT for descriptions, notes
- ENUM for status, role, type

### **Numeric Fields**
- DECIMAL(10,2) for money (price, amount)
- INT for quantities, counts
- DOUBLE for coordinates (lat/lng)

### **Boolean Fields**
- TINYINT(1) or BOOLEAN

---

*ERD - Sistem Cuciin Laundry Management*
*Last Updated: 10 Desember 2025*
