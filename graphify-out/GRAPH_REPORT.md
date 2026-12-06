# Graph Report - customer-portal  (2026-12-06)

## Corpus Check
- 246 files · ~48,997 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 21 file(s) not represented in the graph (top: (none) 17, .example 1, .xml 1)

## Summary
- 1275 nodes · 2124 edges · 160 communities (55 shown, 105 thin omitted)
- Extraction: 100% EXTRACTED · 0% INFERRED · 0% AMBIGUOUS · INFERRED: 4 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `a341639d`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- UpdatePasswordForm.vue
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
- @inertiajs/vue3
- Illuminate\Database\Seeder
- Order
- WalletController.php
- OrderController.php
- lucide-vue-next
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
- TaxServiceTest.php
- Illuminate\Support\Facades\DB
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
- CartController
- web.php
- compilerOptions
- DeleteUserForm.vue
- WalletTest.php
- Dropdown.vue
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
- Suppliers/Show.vue
- extra
- layouts.navigation
- Illuminate\Support\Facades\Hash
- HandleInertiaRequests
- PasswordConfirmationTest
- Checkbox.vue
- scripts

## God Nodes (most connected - your core abstractions)
1. `Controller` - 45 edges
2. `@inertiajs/vue3` - 37 edges
3. `TestCase` - 36 edges
4. `vue` - 33 edges
5. `Customer` - 26 edges
6. `User` - 22 edges
7. `lucide-vue-next` - 20 edges
8. `Customer` - 13 edges
9. `CartController` - 13 edges
10. `Order` - 13 edges

## Surprising Connections (you probably didn't know these)
- `PasswordController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Auth/PasswordController.php → app/Http/Controllers/Controller.php
- `CheckoutController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/CheckoutController.php → app/Http/Controllers/Controller.php
- `CartController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Customer/CartController.php → app/Http/Controllers/Controller.php
- `CheckoutController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Customer/CheckoutController.php → app/Http/Controllers/Controller.php
- `DashboardController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Customer/DashboardController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (160 total, 105 thin omitted)

### Community 0 - "UpdatePasswordForm.vue"
Cohesion: 0.12
Nodes (11): input, model, form, form, form, form, props, currentPasswordInput (+3 more)

### Community 1 - ".calculatePipeline"
Cohesion: 0.18
Nodes (9): CheckoutController, DiscountService, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+1 more)

### Community 2 - "Controller"
Cohesion: 0.08
Nodes (10): AuthenticatedSessionController, ConfirmablePasswordController, EmailVerificationNotificationController, EmailVerificationPromptController, NewPasswordController, PasswordResetLinkController, RegisteredUserController, VerifyEmailController (+2 more)

### Community 3 - "package.json"
Cohesion: 0.08
Nodes (33): devDependencies, alpinejs@^3.4.2, autoprefixer@^10.4.12, concurrently@^10.0.3, @inertiajs/vue3@^2.0.0, laravel-echo@^2.6.3, laravel-vite-plugin@^3.1, postcss@^8.4.31 (+25 more)

### Community 5 - "Illuminate\Http\Request"
Cohesion: 0.08
Nodes (13): DashboardController, NotificationController, OnboardingController, OrderController, SupportController, WalletController, WarehouseController, AppServiceProvider (+5 more)

### Community 6 - "OrderCreated"
Cohesion: 0.15
Nodes (5): OrderCreated, OrderStatusChanged, VerificationApproved, WalletTransactionCreated, CheckoutController

### Community 7 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.12
Nodes (18): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#10}() (+10 more)

### Community 8 - "MembershipServiceTest.php"
Cohesion: 0.09
Nodes (20): MembershipController, MembershipService, {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}() (+12 more)

### Community 9 - "AppLayout.vue"
Cohesion: 0.11
Nodes (12): isOpen, notifications, page, unreadCount, echo, activeItems, activeSection, page (+4 more)

### Community 10 - "Checkout/Index.vue"
Cohesion: 0.10
Nodes (16): cart, couponDiscount, deliveryMethods, form, grandTotal, itemsSubtotal, membershipDiscount, page (+8 more)

### Community 11 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.12
Nodes (6): AffiliateConversion, AffiliateLink, Notification, OrderItem, OrderStatusHistory, ProductVariant

### Community 13 - "@inertiajs/vue3"
Cohesion: 0.15
Nodes (10): @inertiajs/vue3, vue, classes, props, classes, props, showingNavigationDropdown, form (+2 more)

### Community 14 - "Illuminate\Database\Seeder"
Cohesion: 0.14
Nodes (6): DatabaseSeeder, MembershipLevelSeeder, RoleSeeder, SystemSettingsSeeder, UserSeeder, WarehouseZoneSeeder

### Community 15 - "Order"
Cohesion: 0.12
Nodes (3): CustomerWallet, Order, WarehouseBooking

### Community 18 - "lucide-vue-next"
Cohesion: 0.18
Nodes (7): lucide-vue-next, form, showPassword, order, page, statusClass, statusLabel

### Community 20 - "Cart/Index.vue"
Cohesion: 0.12
Nodes (10): cart, couponDiscount, couponForm, grandTotal, itemsSubtotal, membershipDiscount, page, subtotalAfterDiscounts (+2 more)

### Community 21 - "bootstrap/app.php"
Cohesion: 0.32
Nodes (3): {closure#1}(), {closure#2}(), {closure#3}()

### Community 22 - "TestCase"
Cohesion: 0.18
Nodes (3): AuthenticationTest, ExampleTest, TestCase

### Community 23 - "VerificationServiceTest.php"
Cohesion: 0.23
Nodes (11): {closure#1}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+3 more)

### Community 24 - "Illuminate\Console\Command"
Cohesion: 0.16
Nodes (5): DocumentExpiryAlertJob, MonthlyPerformanceScorecardJob, StockReorderRecommendationJob, StorageFeeChargeJob, Kernel

### Community 25 - "Wizard.vue"
Cohesion: 0.14
Nodes (9): current, currentStep, form, isFirstStep, isLastStep, props, stepProgress, steps (+1 more)

### Community 26 - "WalletServiceTest.php"
Cohesion: 0.23
Nodes (9): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}(), {closure#9}() (+1 more)

### Community 27 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.15
Nodes (3): {closure#1}(), {closure#1}(), {closure#1}()

### Community 28 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.16
Nodes (3): PasswordUpdateTest, RegistrationTest, CustomerAuthTest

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
Cohesion: 0.33
Nodes (6): dependencies, @lucide/vue@^1.88.0, lucide-vue-next@^1.0.0, vue-i18n@^11.4.25, @lucide/vue, vue-i18n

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

### Community 49 - "TaxServiceTest.php"
Cohesion: 0.26
Nodes (8): {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}(), {closure#8}(), insertSetting()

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
Cohesion: 0.25
Nodes (8): require, inertiajs/inertia-laravel, laravel/framework, laravel/sanctum, laravel/tinker, php, pusher/pusher-php-server, tightenco/ziggy

### Community 63 - "Notifications/Index.vue"
Cohesion: 0.29
Nodes (3): notifications, page, unreadCount

### Community 69 - "compilerOptions"
Cohesion: 0.33
Nodes (5): compilerOptions, baseUrl, paths, exclude, ziggy-js

### Community 71 - "DeleteUserForm.vue"
Cohesion: 0.25
Nodes (5): closeModal(), confirmingUserDeletion, deleteUser(), form, passwordInput

### Community 73 - "Dropdown.vue"
Cohesion: 0.33
Nodes (4): alignmentClasses, open, props, widthClass

### Community 75 - "psr-4"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 79 - "psr-4"
Cohesion: 0.50
Nodes (4): autoload-dev, psr-4, SpWms\\Core\\, Tests\\

### Community 117 - "edit.blade.php"
Cohesion: 0.50
Nodes (3): profile.partials.delete-user-form, profile.partials.update-password-form, profile.partials.update-profile-information-form

### Community 118 - "Suppliers/Show.vue"
Cohesion: 0.33
Nodes (5): page, policies, products, reviews, supplier

### Community 120 - "extra"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

### Community 158 - "Checkbox.vue"
Cohesion: 0.50
Nodes (3): emit, props, proxyChecked

### Community 159 - "scripts"
Cohesion: 0.67
Nodes (3): scripts, build, dev

## Knowledge Gaps
- **4 isolated node(s):** `layouts.navigation`, `profile.partials.update-profile-information-form`, `profile.partials.update-password-form`, `profile.partials.delete-user-form`
  These have ≤1 connection - possible missing edges. (Counts symbols only; 625 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **105 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `User` to `ProfileTest`, `VerificationGateTest`, `Controller`, `LoginRequest`, `WalletTest.php`, `PasswordResetTest.php`, `Order`, `CartController.php`, `EmailVerificationTest.php`, `TestCase`, `Illuminate\Foundation\Testing\RefreshDatabase`, `PasswordConfirmationTest`?**
  _High betweenness centrality (0.044) - this node is a cross-community bridge._
- **What connects `layouts.navigation`, `profile.partials.update-profile-information-form`, `profile.partials.update-password-form` to the rest of the system?**
  _4 weakly-connected nodes found - possible missing edges._
- **Should `UpdatePasswordForm.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.11904761904761904 - nodes in this community are weakly interconnected._
- **Why does `Customer` connect `Customer` to `.calculatePipeline`, `CartController`, `Controller`, `VerificationGateTest`, `MembershipController.php`, `VerificationGate.php`, `Illuminate\Database\Eloquent\Attributes\Fillable`, `WalletTest.php`, `Illuminate\Database\Eloquent\Model`, `Order`, `WalletController.php`, `OrderController.php`, `Illuminate\Support\Facades\DB`, `CartController.php`, `SupportController.php`?**
  _High betweenness centrality (0.033) - this node is a cross-community bridge._
- **Should `Controller` be split into smaller, more focused modules?**
  _Cohesion score 0.08200290275761973 - nodes in this community are weakly interconnected._
- **Why does `TestCase` connect `TestCase` to `ProfileTest`, `VerificationGateTest`, `WalletServiceTest.php`, `WalletTest.php`, `PasswordResetTest.php`, `MembershipServiceTest.php`, `CapacityServiceTest.php`, `CartTest`, `Order`, `OrderTest`, `TaxServiceTest.php`, `CartController.php`, `EmailVerificationTest.php`, `CheckoutTest`, `Illuminate\Foundation\Testing\RefreshDatabase`, `PasswordConfirmationTest`?**
  _High betweenness centrality (0.026) - this node is a cross-community bridge._
- **Should `package.json` be split into smaller, more focused modules?**
  _Cohesion score 0.07807807807807808 - nodes in this community are weakly interconnected._