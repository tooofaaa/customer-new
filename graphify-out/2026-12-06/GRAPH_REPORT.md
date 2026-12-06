# Graph Report - customer-portal  (2026-12-06)

## Corpus Check
- cluster-only mode — file stats not available

## Summary
- 1267 nodes · 2122 edges · 155 communities (50 shown, 105 thin omitted)
- Extraction: 100% EXTRACTED · 0% INFERRED · 0% AMBIGUOUS · INFERRED: 4 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `a341639d`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- @inertiajs/vue3
- .calculatePipeline
- Controller
- package.json
- LoginRequest
- Illuminate\Http\Request
- OrderCreated
- Illuminate\Database\Schema\Blueprint
- MembershipServiceTest.php
- AppLayout.vue
- Checkout/Index.vue
- Illuminate\Database\Eloquent\Model
- User
- Inertia\Inertia
- Illuminate\Database\Seeder
- Order
- customer.php
- OrderServiceTest.php
- vue
- CartController.php
- Cart/Index.vue
- bootstrap/app.php
- TestCase
- VerificationServiceTest.php
- Illuminate\Console\Command
- Wizard.vue
- WalletServiceTest.php
- Illuminate\Support\Facades\Schema
- Illuminate\Foundation\Testing\RefreshDatabase
- ThemeToggle.vue
- Wallet/Index.vue
- Illuminate\Database\Migrations\Migration
- Membership/Index.vue
- Products/Index.vue
- Warehouse/Index.vue
- require-dev
- lucide-vue-next
- Orders/Index.vue
- MembershipController.php
- VerificationGate.php
- PasswordResetTest.php
- Orders/Show.vue
- CapacityServiceTest.php
- ProductController.php
- composer.json
- scripts
- CartTest
- OrderTest
- OrderController.php
- Illuminate\View\Component
- EmailVerificationTest.php
- Modal.vue
- Dashboard.vue
- Products/Show.vue
- Support/Index.vue
- Support/Show.vue
- CheckoutTest
- SupportController.php
- Customer
- config
- require
- Notifications/Index.vue
- ProfileTest
- VerificationGateTest
- Kernel.php
- Customer/CheckoutController.php
- WarehouseController.php
- compilerOptions
- AuthenticationTest
- WalletTest.php
- OrderItem
- AffiliateService
- psr-4
- 0001_01_01_000001_create_cache_table.php
- psr-4
- 001_create_auth_users_table.php
- 002_create_admins_table.php
- 004_create_suppliers_table.php
- 005_create_categories_table.php
- 006_create_products_table.php
- 008_create_product_media_table.php
- 009_create_product_categories_pivot_table.php
- 011_create_orders_table.php
- 012_create_order_items_table.php
- 013_create_order_status_history_table.php
- 014_create_order_shipments_table.php
- 015_create_return_orders_table.php
- 016_create_return_order_items_table.php
- 017_create_warehouse_zones_table.php
- 018_create_warehouse_bookings_table.php
- 019_create_customer_wallets_table.php
- 020_create_supplier_wallets_table.php
- 021_create_wallet_transactions_table.php
- 022_create_withdrawal_requests_table.php
- 023_create_membership_levels_table.php
- 024_create_customer_memberships_table.php
- 026_create_order_discount_usages_table.php
- 027_create_customer_documents_table.php
- 028_create_supplier_documents_table.php
- 029_create_supplier_bank_accounts_table.php
- 030_create_supplier_staff_table.php
- 031_create_affiliates_table.php
- 032_create_affiliate_wallets_table.php
- 033_create_affiliate_links_table.php
- 034_create_affiliate_conversions_table.php
- 037_create_support_tickets_table.php
- 038_create_performance_scorecards_table.php
- 038_create_support_ticket_messages_table.php
- 039_create_audit_logs_table.php
- 040_create_system_settings_table.php
- 041_create_backorder_records_table.php
- ExampleTest
- edit.blade.php
- WarehouseZone
- extra
- layouts.navigation

## God Nodes (most connected - your core abstractions)
1. `Controller` - 45 edges
2. `@inertiajs/vue3` - 37 edges
3. `TestCase` - 36 edges
4. `vue` - 33 edges
5. `Customer` - 26 edges
6. `User` - 22 edges
7. `lucide-vue-next` - 20 edges
8. `CartController` - 13 edges
9. `Customer` - 13 edges
10. `Order` - 13 edges

## Surprising Connections (you probably didn't know these)
- `CartController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Customer/CartController.php → app/Http/Controllers/Controller.php
- `CheckoutController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Customer/CheckoutController.php → app/Http/Controllers/Controller.php
- `CheckoutController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/CheckoutController.php → app/Http/Controllers/Controller.php
- `DashboardController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Customer/DashboardController.php → app/Http/Controllers/Controller.php
- `ProductController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Customer/ProductController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (155 total, 105 thin omitted)

### Community 0 - "@inertiajs/vue3"
Cohesion: 0.05
Nodes (31): @inertiajs/vue3@^2.0.0, @inertiajs/vue3, classes, props, classes, props, input, model (+23 more)

### Community 1 - ".calculatePipeline"
Cohesion: 0.09
Nodes (19): CartController, CheckoutController, DiscountService, TaxService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+11 more)

### Community 2 - "Controller"
Cohesion: 0.10
Nodes (10): AuthenticatedSessionController, ConfirmablePasswordController, EmailVerificationNotificationController, EmailVerificationPromptController, NewPasswordController, PasswordController, PasswordResetLinkController, RegisteredUserController (+2 more)

### Community 3 - "package.json"
Cohesion: 0.07
Nodes (35): devDependencies, alpinejs@^3.4.2, autoprefixer@^10.4.12, concurrently@^10.0.3, laravel-echo@^2.6.3, laravel-vite-plugin@^3.1, postcss@^8.4.31, pusher-js@^8.6.0 (+27 more)

### Community 4 - "LoginRequest"
Cohesion: 0.09
Nodes (3): LoginRequest, ProfileUpdateRequest, UserFactory

### Community 5 - "Illuminate\Http\Request"
Cohesion: 0.10
Nodes (9): NotificationController, OnboardingController, HandleInertiaRequests, AppServiceProvider, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+1 more)

### Community 6 - "OrderCreated"
Cohesion: 0.15
Nodes (4): OrderCreated, OrderStatusChanged, VerificationApproved, WalletTransactionCreated

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.12
Nodes (18): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}() (+10 more)

### Community 8 - "MembershipServiceTest.php"
Cohesion: 0.15
Nodes (13): MembershipController, MembershipService, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}() (+5 more)

### Community 9 - "AppLayout.vue"
Cohesion: 0.11
Nodes (12): isOpen, notifications, page, unreadCount, echo, activeItems, activeSection, page (+4 more)

### Community 10 - "Checkout/Index.vue"
Cohesion: 0.10
Nodes (16): cart, couponDiscount, deliveryMethods, form, grandTotal, itemsSubtotal, membershipDiscount, page (+8 more)

### Community 11 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.13
Nodes (6): AffiliateConversion, Notification, OrderStatusHistory, SupportTicket, SupportTicketMessage, WalletTransaction

### Community 14 - "Illuminate\Database\Seeder"
Cohesion: 0.14
Nodes (6): DatabaseSeeder, MembershipLevelSeeder, RoleSeeder, SystemSettingsSeeder, UserSeeder, WarehouseZoneSeeder

### Community 15 - "Order"
Cohesion: 0.12
Nodes (3): CustomerWallet, Order, WarehouseBooking

### Community 16 - "customer.php"
Cohesion: 0.12
Nodes (4): DashboardController, ProductController, SupplierController, WalletController

### Community 17 - "OrderServiceTest.php"
Cohesion: 0.18
Nodes (8): OrderService, {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), makeOrder()

### Community 18 - "vue"
Cohesion: 0.12
Nodes (12): vue, emit, props, proxyChecked, alignmentClasses, open, props, widthClass (+4 more)

### Community 20 - "Cart/Index.vue"
Cohesion: 0.12
Nodes (10): cart, couponDiscount, couponForm, grandTotal, itemsSubtotal, membershipDiscount, page, subtotalAfterDiscounts (+2 more)

### Community 21 - "bootstrap/app.php"
Cohesion: 0.15
Nodes (4): ProfileController, {closure#1}(), {closure#2}(), {closure#3}()

### Community 22 - "TestCase"
Cohesion: 0.17
Nodes (4): PasswordConfirmationTest, PasswordUpdateTest, ExampleTest, TestCase

### Community 23 - "VerificationServiceTest.php"
Cohesion: 0.23
Nodes (11): {closure#1}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+3 more)

### Community 24 - "Illuminate\Console\Command"
Cohesion: 0.21
Nodes (4): DocumentExpiryAlertJob, MonthlyPerformanceScorecardJob, StockReorderRecommendationJob, StorageFeeChargeJob

### Community 25 - "Wizard.vue"
Cohesion: 0.14
Nodes (9): current, currentStep, form, isFirstStep, isLastStep, props, stepProgress, steps (+1 more)

### Community 26 - "WalletServiceTest.php"
Cohesion: 0.23
Nodes (9): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}(), {closure#9}() (+1 more)

### Community 27 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.15
Nodes (3): {closure#1}(), {closure#1}(), {closure#1}()

### Community 29 - "ThemeToggle.vue"
Cohesion: 0.29
Nodes (10): isDark, toggleTheme(), applyTheme(), currentTheme(), followSystemTheme(), readSaved(), resolveTheme(), saveTheme() (+2 more)

### Community 30 - "Wallet/Index.vue"
Cohesion: 0.15
Nodes (7): availableBalance, page, pendingBalance, topUpForm, transactions, wallet, withdrawForm

### Community 32 - "Membership/Index.vue"
Cohesion: 0.17
Nodes (10): benefits, currentSpend, currentTier, membership, nextThreshold, nextTier, page, progressPercent (+2 more)

### Community 33 - "Products/Index.vue"
Cohesion: 0.17
Nodes (9): categories, filteredProducts, filters, page, products, productsPagination, searchQuery, showFilters (+1 more)

### Community 34 - "Warehouse/Index.vue"
Cohesion: 0.17
Nodes (5): bookingForm, bookings, page, selectedZone, zones

### Community 35 - "require-dev"
Cohesion: 0.18
Nodes (11): require-dev, fakerphp/faker, laravel/breeze, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision (+3 more)

### Community 36 - "lucide-vue-next"
Cohesion: 0.18
Nodes (9): dependencies, @lucide/vue@^1.88.0, lucide-vue-next@^1.0.0, vue-i18n@^11.4.25, @lucide/vue, lucide-vue-next, vue-i18n, form (+1 more)

### Community 37 - "Orders/Index.vue"
Cohesion: 0.18
Nodes (6): filteredOrders, orders, page, searchQuery, statuses, statusFilter

### Community 42 - "Orders/Show.vue"
Cohesion: 0.20
Nodes (6): currentStatus, order, page, statusColor, statusLabel, statusSteps

### Community 43 - "CapacityServiceTest.php"
Cohesion: 0.31
Nodes (6): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#7}(), makeZone()

### Community 45 - "composer.json"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 46 - "scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 53 - "Modal.vue"
Cohesion: 0.32
Nodes (7): close(), closeOnEscape(), dialog, emit, maxWidthClass, props, showSlot

### Community 54 - "Dashboard.vue"
Cohesion: 0.29
Nodes (6): formatCurrency(), page, props, showBanner, statsList, user

### Community 55 - "Products/Show.vue"
Cohesion: 0.25
Nodes (5): form, images, mainImage, props, stockStatus

### Community 56 - "Support/Index.vue"
Cohesion: 0.25
Nodes (3): departments, newTicketForm, props

### Community 57 - "Support/Show.vue"
Cohesion: 0.25
Nodes (4): messages, page, replyForm, ticket

### Community 61 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 62 - "require"
Cohesion: 0.29
Nodes (7): require, inertiajs/inertia-laravel, laravel/framework, laravel/sanctum, laravel/tinker, php, tightenco/ziggy

### Community 63 - "Notifications/Index.vue"
Cohesion: 0.29
Nodes (3): notifications, page, unreadCount

### Community 69 - "compilerOptions"
Cohesion: 0.33
Nodes (5): compilerOptions, baseUrl, paths, exclude, ziggy-js

### Community 75 - "psr-4"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 79 - "psr-4"
Cohesion: 0.50
Nodes (4): autoload-dev, psr-4, SpWms\\Core\\, Tests\\

### Community 117 - "edit.blade.php"
Cohesion: 0.50
Nodes (3): profile.partials.delete-user-form, profile.partials.update-password-form, profile.partials.update-profile-information-form

### Community 120 - "extra"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

## Knowledge Gaps
- **4 isolated node(s):** `profile.partials.delete-user-form`, `profile.partials.update-password-form`, `profile.partials.update-profile-information-form`, `layouts.navigation`
  These have ≤1 connection - possible missing edges. (Counts symbols only; 616 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **105 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `User` to `ProfileTest`, `VerificationGateTest`, `LoginRequest`, `AuthenticationTest`, `WalletTest.php`, `PasswordResetTest.php`, `Inertia\Inertia`, `Order`, `CartController.php`, `EmailVerificationTest.php`, `TestCase`, `Illuminate\Foundation\Testing\RefreshDatabase`?**
  _High betweenness centrality (0.041) - this node is a cross-community bridge._
- **What connects `profile.partials.delete-user-form`, `profile.partials.update-password-form`, `profile.partials.update-profile-information-form` to the rest of the system?**
  _4 weakly-connected nodes found - possible missing edges._
- **Should `@inertiajs/vue3` be split into smaller, more focused modules?**
  _Cohesion score 0.0523532522474881 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProfileTest`, `VerificationGateTest`, `.calculatePipeline`, `WalletServiceTest.php`, `AuthenticationTest`, `WalletTest.php`, `PasswordResetTest.php`, `MembershipServiceTest.php`, `CapacityServiceTest.php`, `CartTest`, `Order`, `OrderTest`, `OrderServiceTest.php`, `CartController.php`, `EmailVerificationTest.php`, `CheckoutTest`, `Illuminate\Foundation\Testing\RefreshDatabase`?**
  _High betweenness centrality (0.024) - this node is a cross-community bridge._
- **Should `.calculatePipeline` be split into smaller, more focused modules?**
  _Cohesion score 0.09191919191919191 - nodes in this community are weakly interconnected._
- **Why does `Controller` connect `Controller` to `.calculatePipeline`, `Customer/CheckoutController.php`, `WarehouseController.php`, `Illuminate\Http\Request`, `MembershipController.php`, `MembershipServiceTest.php`, `ProductController.php`, `Inertia\Inertia`, `Order`, `customer.php`, `OrderController.php`, `CartController.php`, `bootstrap/app.php`, `SupportController.php`?**
  _High betweenness centrality (0.024) - this node is a cross-community bridge._
- **Should `Controller` be split into smaller, more focused modules?**
  _Cohesion score 0.09851551956815115 - nodes in this community are weakly interconnected._