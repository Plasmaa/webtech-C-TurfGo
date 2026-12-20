# TurfGo - Player Part (JISAN AL BANNA)

Amar part player section. Registration ar booking form er data
PHP diye MySQL database e save hoy. 2 ta table ache - players
ar bookings. Dui ta table ei insert, view, update, delete kora jay.

## Run korar niyom

1. XAMPP Control Panel theke Apache ar MySQL start korte hobe.
2. Project folder ta htdocs er vitore rakhte hobe.
3. Browser e localhost/phpmyadmin khule Import theke
   player/database.sql file ta import korle turfgo_db database
   ar players, bookings table toiri hobe.
4. Tarpor localhost theke player/dashboard.html khullei hobe.
   Registration korle data players table e, booking korle
   bookings table e jabe. phpMyAdmin e giye check kora jay.

Database connection player/db.php te ache. Host localhost,
user root, password nai (XAMPP er default), database turfgo_db.

## Kon file e ki ache

- database.sql - database ar 2 ta table bananor SQL
- db.php - mysqli_connect diye database connection
- registration-process.php - registration form er data niye
  validation kore players table e insert kore
- booking-process.php - same kaj booking er jonno
- view-players.php / view-bookings.php - SELECT kore table akare
  data dekhay, prottek row te Edit ar Delete link ache
- edit-player.php / edit-booking.php - id diye old data form e
  load hoy, change kore submit korle UPDATE hoy
- delete-player.php / delete-booking.php - age confirm page
  ashe, Yes Delete chaple DELETE hoy

## Validation

JavaScript eo validation ache, PHP teo same validation ache.
JS validation user ke taratari error dekhay, kintu keu JS off
kore dile ba HTML change korle vul data dhuke jete pare.
Tai server side e PHP diyeo check kori, eitai main.

Registration: name e sudhu letter, valid email (unique),
phone 11 digit 01 diye suru, password kompokkhe 8 character
1 ta boro hater letter ar 1 ta number shoho, confirm password
match korte hobe, sport select korte hobe.

Booking: turf select, past date hobe na, end time start time
er kompokkhe 1 hour pore, player 10 theke 22 jon, team name
lagbei, payment bKash/Nagad/Cash.

## Defense e jiggesh korle

- Prepared statement: query te ? diye jayga rakhi, bind_param
  diye data bosai. Data SQL code hishebe run hoy na, tai
  SQL injection hobe na.
- Password plain save kori nai, password_hash() diye hash
  kore save kori.
- Email UNIQUE, tai ek email diye duibar registration hobe na.
- CRUD mane Create, Read, Update, Delete. Amar part e
  INSERT, SELECT, UPDATE, DELETE 4 tai ache.
- Edit e WHERE id = ? na dile sob row update hoye jeto.
- Delete e confirm page ache jeno vul click e data na jay.
- Edit page e password nai, karon password hash kora thake,
  original ta dekha jay na.
