# TODO: Implement Customer Authentication System

## Steps to Complete:

1. [x] Update database structure to add password field to customers table
2. [x] Create login.php - Customer login page
3. [x] Create register.php - Customer registration page
4. [x] Create logout.php - Customer logout functionality
5. [x] Modify checkout.php - Add login requirement
6. [x] Update cart.php - Add login requirement for checkout
7. [ ] Test the authentication system

## Database Changes:
- [x] Add `password` column to `customers` table
- [x] Add `is_active` column for account status (optional)
- [x] Add `last_login` timestamp (optional)
- [x] Add unique constraint on email

## Files to Create:
- [x] login.php
- [x] register.php
- [x] logout.php

## Files to Modify:
- [x] checkout.php
- [x] cart.php
- [x] config.php (add authentication helper functions)
