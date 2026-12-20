# TurfGo Player Part - PHP + MySQL Setup

My part is the player section. Registration and slot booking forms now
save data in MySQL database using PHP. Full CRUD is done for both
tables: insert, view, update and delete.

## How to run (XAMPP)

1. Open XAMPP Control Panel, start **Apache** and **MySQL**.
2. Copy the full project folder into `C:\xampp\htdocs\` (example: `htdocs\TurfGo`).
3. Open browser: `http://localhost/phpmyadmin`
4. Click **Import**, choose `player/database.sql` file, click **Go**.
   This creates database `turfgo_db` with 2 tables: `players` and `bookings`.
5. Open: `http://localhost/TurfGo/player/registration.html`
6. Fill the form and submit. Check phpMyAdmin > turfgo_db > players table,
   new row should be there. Same way booking form data goes to `bookings` table.

Note: database connection info is in `player/db.php`
(host localhost, user root, password empty, database turfgo_db).
This is default XAMPP setting.

## Files I added / changed

- `database.sql` - creates database and 2 tables.
- `db.php` - connects PHP with MySQL using mysqli_connect().
- `registration-process.php` - receives registration form data,
  validates in PHP, then inserts into `players` table.
- `booking-process.php` - receives booking form data,
  validates in PHP, then inserts into `bookings` table.
- `registration.html` / `booking-form.html` - form action and method="POST" added.
  JavaScript validation is still there. If JS validation passes, form
  submits to PHP file. If not, it stops and shows error.
- `view-players.php` - SELECT query diye sob player table akare dekha jay.
  Password column dekha jay na. Prottek row te Edit ar Delete link ache.
- `edit-player.php` - id diye ekjon player er data form e load hoy,
  change kore submit korle UPDATE query diye save hoy.
  Password ekhan theke change hoy na.
- `delete-player.php` - age confirm page ashe, Yes Delete chaple
  DELETE query diye row delete hoy. Vul click e delete hobe na.
- `view-bookings.php` / `edit-booking.php` / `delete-booking.php` -
  same kaj bookings table er jonno.
- Dashboard sidebar e View Players ar View Bookings link add kora ache.

## Validation rules (JS + PHP both)

Registration:
- Name: only letters and spaces
- Email: valid email format, and unique in database
- Phone: 11 digits, starts with 01, third digit 3-9 (example 01712345678)
- Password: minimum 8 characters, 1 uppercase letter, 1 number
- Confirm password: must match with password
- Sport: must select Football / Cricket / Badminton

Booking:
- Turf: must select Green Field / Victory Turf / Play Arena
- Date: required, cannot be past date
- Start time and end time: required, end time minimum 1 hour after start time
- Number of players: between 10 and 22
- Team name: required
- Payment: bKash / Nagad / Cash

Why validation in both places? JavaScript validation is for user,
quick error show kore. But user can turn off JavaScript or change HTML,
so PHP validation is main protection. Tai server side eo same check kori.

## Defense e jodi jiggesh kore

- **Prepared statement ki?** SQL query te `?` diye jayga rakhi, pore
  bind_param diye data bosai. Data kokhono SQL code hishebe run hoy na,
  tai SQL injection hobe na. Example: keu name field e `' OR 1=1 --`
  likhleo oita just text hishebe save hobe, query vangbe na.
- **Password plain save kori nai.** password_hash() diye hash kore save kori,
  tai database dekhleo asol password bujha jabe na.
- **Email UNIQUE keno?** Ek email diye duibar registration jeno na hoy.
  Duplicate email dile error message dekhabe.
- **2 ta table keno?** players table e player er account info,
  bookings table e booking info. Dui ta alada kaj, tai alada table.
- **$_POST ki?** Form method="POST" diye pathano data PHP te $_POST diye pai.
- **CRUD ki?** Create, Read, Update, Delete. Amar part e 4 tai ache:
  form theke INSERT (create), view page e SELECT (read),
  edit page e UPDATE, delete page e DELETE.
- **Edit flow kivabe kaj kore?** View page er Edit link e id jay
  (edit-player.php?id=1). PHP oi id diye SELECT kore data form e bosay.
  Submit korle same validation check kore UPDATE query chole.
  WHERE id = ? na dile sob row update hoye jeto, tai WHERE important.
- **Delete e confirm page keno?** Direct delete link thakle vul click ei
  data chole jeto. Tai age confirm page, pore POST diye delete kori.
- **Edit e password nai keno?** Password hash kora thake, original ta
  dekha jay na. Tai edit page e shudhu name, email, phone, sport ache.
