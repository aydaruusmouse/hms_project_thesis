# MediCore HMS — Hospital Management System (Laravel)

Integrated hospital management with four connected modules:

- **Patient Registration** — register and manage patients
- **Doctors** — doctor profiles and specialties
- **Appointments** — book visits linking patients and doctors
- **Laboratory** — lab orders linked to patient, doctor, and optional appointment

## Requirements

- PHP 8.2+
- Composer
- SQLite (default) or MySQL

## Setup

```bash
cd hospital_management_system
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

**Database:** **MAMP MySQL** on port `8889` (see `.env`).

1. Open **MAMP** → click **Start Servers**
2. In phpMyAdmin or terminal, create database `hms` (or run migrate below)
3. Default MAMP credentials: user `root`, password `root`

```bash
php artisan config:clear
php artisan migrate --seed
```

Re-run seed safely (updates demo data): `php artisan db:seed`

Reset database completely: `php artisan migrate:fresh --seed`

If connection fails:
- Open **MAMP** → **Start Servers**
- Confirm MySQL port is **8889** (MAMP → Settings → Ports)
- Stop Homebrew MySQL if installed: `brew services stop mysql` (conflicts with MAMP)

`DB_SOCKET` points to MAMP’s socket (most reliable). `DB_PORT=8889` is your MAMP MySQL port. To use TCP only, comment out `DB_SOCKET` after MAMP servers are running.

Open **http://127.0.0.1:8000** — you will be redirected to **login**.

### Login accounts (password: `password`)

| Role | Email |
|------|-------|
| **Admin** | admin@hms.local |
| Reception | reception@hms.local |
| Laboratory | lab@hms.local |
| Doctor | doctor@hms.local |

**Admin:** full access — patients, doctors (add/edit), appointments, laboratory (including results).  
**Reception:** register patients, book appointments, view doctors.  
**Laboratory:** manage lab orders and enter results.  
**Doctor:** view profile, appointments, patient lab results, order tests.

## Module connections

| Module        | Connects to                                      |
|---------------|--------------------------------------------------|
| Appointments  | `patient_id`, `doctor_id`                        |
| Laboratory    | `patient_id`, `doctor_id`, `appointment_id`      |
| Patient detail| Shows all appointments and lab orders            |
| Doctor detail | Shows all appointments and lab orders            |

## Clinical workflow

1. **Reception** registers patient and books **appointment** (patient assigned to a doctor)
2. **Doctor** opens **My Assigned Patients** → **Consult** → records consultation notes
3. **Doctor** clicks **Request Lab Test** on the consultation page
4. **Laboratory** staff open **Lab Test Requests** → **Process / Enter Result**
5. **Doctor** returns to the consultation page (or **Lab Results**) to review completed results for the patient

### Doctor lab results

Doctors see lab results for patients they treat (via appointments or lab orders):

- **Doctors → Lab Results** — all patients grouped with results
- **Doctor profile → Patient Lab Results** — summary on profile
- **View Results** on each appointment row — full history for that patient

Demo data is loaded via `HmsSeeder` when you run `php artisan migrate --seed`.
