# Sports Centre Management System - Project Report Notes

## Complete Folder Structure

```text
sports-centre-management/
├── database.sql
├── REPORT.md
├── index.php
├── login.php
├── register.php
├── logout.php
├── reservations.php
├── ajax_member_search.php
├── includes/
│   ├── db.php
│   ├── auth.php
│   ├── header.php
│   └── footer.php
└── assets/
    ├── css/
    │   └── style.css
    └── js/
        ├── validation.js
        └── ajax-search.js
```

## Table Instance Charts (Markdown)

### `roles`
| role_id | role_name |
|---|---|
| 1 | admin |
| 2 | member |
| 3 | staff |

### `users` (supertype)
| user_id | role_id | full_name | email | phone |
|---|---:|---|---|---|
| 1 | 1 | Ayse Yilmaz | admin@sports.local | 555-1001 |
| 2 | 2 | Emre Demir | emre@sports.local | 555-1002 |
| 3 | 2 | Zeynep Kaya | zeynep@sports.local | 555-1003 |
| 4 | 2 | Can Arslan | can@sports.local | 555-1004 |
| 5 | 3 | Mert Acar | mert@sports.local | 555-1005 |

### `membership_plans`
| plan_id | plan_name | duration_months | price |
|---|---|---:|---:|
| 1 | Monthly Basic | 1 | 40.00 |
| 2 | Quarterly Plus | 3 | 105.00 |
| 3 | Annual Pro | 12 | 360.00 |

### `members` (subtype)
| member_id | user_id | plan_id | membership_start | membership_end | status |
|---|---:|---:|---|---|---|
| 1 | 2 | 1 | 2026-05-01 | 2026-06-01 | active |
| 2 | 3 | 2 | 2026-04-01 | 2026-07-01 | active |
| 3 | 4 | 3 | 2026-01-15 | 2027-01-15 | active |

### `sports`
| sport_id | sport_name | is_indoor |
|---|---|---:|
| 1 | Tennis | 0 |
| 2 | Basketball | 1 |
| 3 | Swimming | 1 |
| 4 | Badminton | 1 |

### `courts`
| court_id | sport_id | court_name | capacity | hourly_fee |
|---|---:|---|---:|---:|
| 1 | 1 | Court A | 4 | 25.00 |
| 2 | 1 | Court B | 4 | 25.00 |
| 3 | 2 | Basket Hall 1 | 12 | 50.00 |
| 4 | 4 | Badminton Arena | 4 | 20.00 |

### `staff` (subtype)
| staff_id | user_id | position_title | salary |
|---|---:|---|---:|
| 1 | 5 | Tennis Coach | 1800.00 |

### `reservations`
| reservation_id | member_id | court_id | reservation_date | start_time | end_time | reservation_status |
|---|---:|---:|---|---|---|---|
| 1 | 1 | 1 | 2026-05-10 | 10:00:00 | 11:00:00 | booked |
| 2 | 2 | 3 | 2026-05-11 | 18:00:00 | 19:30:00 | completed |
| 3 | 3 | 4 | 2026-05-12 | 09:00:00 | 10:00:00 | booked |

### `payments`
| payment_id | reservation_id | amount | payment_method | payment_date |
|---|---:|---:|---|---|
| 1 | 1 | 25.00 | card | 2026-05-10 |
| 2 | 2 | 75.00 | transfer | 2026-05-11 |
| 3 | 3 | 20.00 | cash | 2026-05-12 |

## Required Query Explanations

1. **Subquery query**: finds members whose total paid amount is greater than the average single payment.
2. **JOIN query**: combines reservations with member, court, and sport details to show full reservation info.
3. **GROUP BY query**: counts reservation totals for each sport branch.
4. **Date function query**: filters reservations for May 2026 by using `MONTH()` and `YEAR()`.
5. **String function query**: shows member names in uppercase and first three letters of each email.
