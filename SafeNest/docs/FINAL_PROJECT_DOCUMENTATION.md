# SafeNest Final Year Project Documentation

## Software Requirements Specification (SRS)

### Project Overview
SafeNest is an AI-powered ecommerce platform for smart home security products. It combines product discovery, role-based administration, AI recommendations, AI risk analysis, and secure checkout to support both customers and operational teams.

### Problem Statement
Traditional security product stores provide static catalogs but limited intelligence for selecting devices based on risk context, user home profile, and purchasing behavior. SafeNest addresses this by integrating AI-assisted personalization and security-aware workflows.

### Objectives
- Deliver a modern ecommerce experience for smart security devices.
- Provide AI recommendations and risk analysis for decision support.
- Implement role-based modules for admin, support, and consultants.
- Enforce secure authentication, request hardening, and fraud visibility.
- Ensure deployment readiness and maintainable architecture.

## Functional Requirements

- **User account management**: register, login, logout, password reset, email verification, profile update.
- **Catalog and discovery**: browse categories, filter/search products, view details and reviews.
- **Cart and checkout**: add/update/remove cart items, coupon support, secure order placement.
- **Order lifecycle**: place orders, view order history, inspect order details, download invoices.
- **AI recommendations**: generate personalized product and bundle suggestions.
- **AI risk analyzer**: calculate safety score, risk level, and recommended categories/products.
- **AI chatbot**: ask contextual security questions and receive guided responses.
- **Admin module**: manage products/categories/orders/users/support assignments, analytics, exports.
- **Security controls**: CAPTCHA, suspicious input detection, request throttling, security headers, role/permission middleware.

## Non-Functional Requirements

- **Performance**: paginated product/order lists, eager loading, optimized bundle hydration, query caching for dashboards and key pages.
- **Scalability**: modular service-oriented design for AI and commerce domains.
- **Security**: OWASP baseline headers, fraud logging, HTTPS enforcement, RBAC + permissions.
- **Reliability**: transaction-safe checkout, custom error pages, centralized exception handling.
- **Usability**: responsive Bootstrap UI, dark/light experience, clean information hierarchy.
- **Maintainability**: organized folder structure and dedicated service classes.

## Use Case Descriptions

### UC-01 Customer Registers and Logs In
- Actor: Customer
- Precondition: User is unauthenticated.
- Main flow: open register/login form -> solve CAPTCHA -> submit credentials -> system validates and authenticates.
- Postcondition: User gains access to protected customer/dashboard routes.

### UC-02 Customer Purchases Security Product
- Actor: Customer
- Main flow: browse products -> add to cart -> checkout with shipping + payment method -> order is created.
- Postcondition: Cart is cleared, payment record is created, order/invoice becomes available.

### UC-03 Customer Uses AI Recommendation
- Actor: Customer
- Main flow: submit preferences -> system computes recommendations and bundles.
- Postcondition: Recommendation records are stored and displayed.

### UC-04 Admin Manages Platform
- Actor: Admin
- Main flow: login -> access dashboard (permission-checked) -> manage products/orders/users.
- Postcondition: Platform data and operational state are updated.

## ER Diagram Explanation

The ER model is centered around `users`, `roles`, and `permissions` for RBAC. Commerce entities include `categories`, `products`, `carts`, `orders`, `order_items`, `payments`, and `coupons`. AI/security entities include `recommendations`, `ai_product_bundles`, `risk_analyses`, `ai_chat_messages`, and `fraud_logs`.

- `users` belongs to `roles`.
- `roles` belongsToMany `permissions`.
- `products` belongs to `categories`.
- `orders` belongs to `users`; `order_items` belongs to `orders` and `products`.
- `payments` belongs to `orders`.
- `recommendations` and `ai_product_bundles` belong to `users` and reference products directly/indirectly.
- `fraud_logs` links security events to users/orders.

## DFD Explanation

### Context Level
External entities: Customer, Admin, Support, Consultant, AI Engine.
Main process: SafeNest Platform.
Data stores: User DB, Product DB, Order DB, AI/Security Logs.

### Level-1 Highlights
- Authentication process consumes credentials/CAPTCHA and updates session state.
- Shopping process handles product search, cart updates, checkout, and order persistence.
- AI process consumes user profile/history/preferences and returns recommendations/risk/chat output.
- Admin process handles management actions and analytics/report generation.
- Security process inspects requests, logs suspicious events, and enforces route policy.

## Activity Diagram Explanation

- **Customer shopping activity**: Login -> Browse -> Filter/Search -> Add to Cart -> Checkout -> Payment -> Order Confirmation.
- **AI recommendation activity**: Open AI page -> Enter preferences -> Validate request -> AI service execution -> Persist output -> Display cards/bundles.
- **Admin activity**: Login -> Authorization check -> Dashboard -> Data management workflow -> Save changes -> Updated analytics.

Decision nodes include stock availability, role/permission checks, validation success, and payment method branching.

## Methodology Explanation

SafeNest follows an iterative Agile-inspired implementation approach:
- Requirement gathering and module decomposition.
- Incremental implementation of auth, ecommerce, AI, and admin modules.
- Security-first enhancements (CAPTCHA, middleware, fraud logging, headers).
- Performance tuning (pagination, eager loading, query caching).
- Continuous verification through feature tests and manual validation.

## Testing Documentation

### Testing Scope
- Authentication: login/register/logout with CAPTCHA flow.
- Cart/order: add to cart, checkout, and order/payment persistence.
- Admin: permission-gated dashboard access.
- AI: recommendation/risk/chat API response contracts.
- Security: suspicious input blocking and security header presence.

### Test Types
- Feature tests for route-level and business workflow behavior.
- Middleware/security behavior tests.
- Service-backed endpoint tests with mocked AI services for deterministic outcomes.

### Expected Outcome
Critical user journeys and high-risk boundaries are validated for release confidence and final-year evaluation demonstration.

## Final Project Structure Rationale

- `app/Http/Controllers/*`: separated by domains (`Admin`, `Shop`, `Ai`, etc.).
- `app/Http/Requests/*`: dedicated validation classes.
- `app/Services/Ai/*`: business logic abstraction for AI integrations.
- `resources/views/*`: modular Blade views by role/module.
- `tests/Feature/*`: domain-based test organization.
- `docs/*`: project reports, security/AI logic, deployment and final documentation.

This structure supports clean architecture principles: separation of concerns, reusable components, and maintainable growth.
