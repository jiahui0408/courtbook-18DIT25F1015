# CourtBook - Practical Work 1 (DFP40443)

- **Student Reg. Number:** 18DIT25F1015
- **Course:** DFP40443 - Full Stack Web Development
- **Assessment:** Practical Work 1
- **Academic Session:** Session II : 2026/2027

## Project Description
CourtBook is a PHP-based court booking web system for the Sports Unit. It stores court and user data in PHP arrays (no database required for Phase 1), validates booking inputs on the server, calculates peak/off-peak fees with discounts, secures logins with password hashing and lockout protection, and manages bookings using sessions and cookies.

## Booking Rules
- Full hours only, duration between **1 and 4 hours**.
- Operating hours: **08:00 to 22:00** (every booking must end by 22:00).
- Peak hours (**17:00 to 22:00**) are charged at the peak rate; all other hours at the normal rate.
- Bookings of **3 hours or more** receive a **10% discount**.

## Test Accounts
| Name | Email | Password | Role |
|---|---|---|---|
| Ali Bin Abu | `ali@courtbook.local` | `password` | Student |
| Siti Aminah | `siti@courtbook.local` | `password` | Student |
| Court Admin | `admin@courtbook.local` | `password` | Admin |

## Required Screenshots (`screenshots/`)
- `q1a-fee.png` - Booking fee with peak hours and 10% discount
- `q1c-validation.png` - Server-side validation error messages
- `q1d-cart.png` - Session cart with at least 2 bookings
- `q1e-lockout.png` - Login blocked after 3 failed attempts
- `q1f-timeout.png` - Session timeout message