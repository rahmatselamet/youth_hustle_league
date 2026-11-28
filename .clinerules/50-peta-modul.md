# 50 - Peta Modul

Untuk menemukan modul cepat. Detail menu, link, dan izin: `MenuSeeder.php`.
Prefix & endpoint lengkap: `routes/api.php`.

## Grup menu utama (`parent_id` = 0)

1. Dashboard (`/dashboard`)
2. Setting - Organization & Branch (`/branch`, `/stall`, `/role`), Vehicle Master Data (`/brand`, `/type`,
   `/model`), Financial Settings (`/payment-method`, `/discount`), Division, Asset Management
3. Information - Customer (`/customer`), Supplier, Vendor, Service, Sparepart (`/sparepart`, `/unique-part`,
   `/consumable`, `/stock-card`), Employee (`/user`, `/employee-grade`, `/employee-level`)
4. Purchase (`/purchase-order`, `/purchase-order-receive`, `/purchase-order-facture`)
5. Vehicle Service (`/estimation`, `/work-order`, `/work-order-facture`)
6. Sales (`/sales-order`, `/sales-order-facture`, `/delivery-schedule`)
7. Outcome (`/outcome`, `/outcome-facture`)
8. Wallet (`/wallet-transaction`, `/cashflow`)
9. Facture Recap (work order, sales order, purchase order, outcome, coupon service)
10. Report - Workshop Operations, Sparepart Management, Financial Reports, Periodic, Follow Up
11. Human Resources - Attendance, Shift Schedule, Duty Permission, Cleanliness, Payslip, Employee

## Prefix route API (group `v1`)

auth, nett-profit, role, user, color, stall, satuan, customer-type, branch, customer, supplier, vendor,
brand, type, model, division, type-of-part, unique-part, asset-type, estimation, purchase-order,
purchase-order-receive, purchase-order-facture, purchase-order-facture-payment, work-order,
work-order-request, work-order-facture, work-order-facture-payment, work-order-facture-recap,
coupon-service-recap, purchase-order-facture-recap, sales-order-facture-recap, outcome-facture-recap,
report, sales-order, sales-order-part-notes, sales-order-facture, delivery-schedule, maps,
outcome-facture, outcome-facture-payment, wallet-transaction, customer-deposit, notification,
salary-component, attendance, cleanliness, sop-score, employee-grade, employee-level, payslip,
event, personal-task, shift, shift-schedule, duty-permission, part-warranty-claim, cut-bills,
discount-service

## Penting

- Nama menu, link frontend, dan prefix API tidak selalu sama: "Position" -> `/role` -> `role`;
  "Manufacturer" -> `/brand` -> `brand`. Jangan menebak prefix dari nama menu.
- Prefix tidak ada di daftar? cari di `routes/api.php` sebelum menyimpulkan.
- Izin per menu ada di array `actions` (create/read/update/delete + approval, payment, void, send, import, export).
