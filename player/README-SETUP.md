# TurfGo - Player Part (JISAN AL BANNA)

Amar part player section, MVC diye sajano. Registration ar
booking form er data PHP diye MySQL database e save hoy.
2 ta table ache - players ar bookings. Dui ta table ei
insert, view, update, delete kora jay.

## MVC mane ki

- model = database er kaj. Connection ar query gula ekhane.
- view = ja dekha jay. Form, dashboard, table page gula.
- controller = majhkhane thake. Form er data niye validation
  kore, tarpor model ke bole save/update/delete korte,
  seshe result dekhay.

Flow ta emon: view form -> controller validation -> model
database -> result page.

## Run korar niyom

1. XAMPP Control Panel theke Apache ar MySQL start korte hobe.
2. Project folder ta htdocs er vitore rakhte hobe.
3. Browser e localhost/phpmyadmin khule Import theke
   player/model/database.sql file ta import korle turfgo_db
   database ar players, bookings table toiri hobe.
4. Tarpor localhost theke player/dashboard.html khullei hobe,
   oita view/dashboard.html te niye jabe. Registration korle
   data players table e, booking korle bookings table e jabe.
   phpMyAdmin e giye check kora jay.

Database connection player/model/db.php te ache. Host
localhost, user root, password nai (XAMPP er default),
database turfgo_db.

## Kon file e ki ache

model/
- db.php - mysqli_connect diye database connection
- playerModel.php - players table er insert, select, update,
  delete function gula
- bookingModel.php - same kaj bookings table er jonno
- database.sql - database ar 2 ta table bananor SQL

view/
- dashboard.html - player dashboard
- registration.html / booking-form.html - data entry form,
  submit dile controller e jay
- book-turf.html - slot dekhe booking form e pathay
- view-players.php / view-bookings.php - model theke data
  ene table akare dekhay, Edit ar Delete link ache
- edit-player.php / edit-booking.php - old data form e load
  hoy, submit dile controller e jay
- delete-player.php / delete-booking.php - confirm page,
  Yes Delete chaple controller delete kore
- my-bookings.html, find-opponent.html, review-feedback.html,
  profile.html - baki player page gula

controller/
- registrationController.php - registration validation kore
  model diye players table e insert kore
- bookingController.php - same kaj booking er jonno
- editPlayerController.php / editBookingController.php -
  validation kore model diye UPDATE kore
- deletePlayerController.php / deleteBookingController.php -
  model diye DELETE kore

## Validation

JavaScript eo validation ache, PHP teo same validation ache.
JS validation user ke taratari error dekhay, kintu keu JS off
kore dile ba HTML change korle vul data dhuke jete pare.
Tai server side e controller e PHP diyeo check kori, eitai main.

Registration: name e sudhu letter, valid email (unique),
phone 11 digit 01 diye suru, password kompokkhe 8 character
1 ta boro hater letter ar 1 ta number shoho, confirm password
match korte hobe, sport select korte hobe.

Booking: turf select, past date hobe na, end time start time
er kompokkhe 1 hour pore, player 10 theke 22 jon, team name
lagbei, payment bKash/Nagad/Cash.

## Defense e jiggesh korle

- MVC: model database er kaj kore, view dekhay, controller
  majhkhane validation ar decision ney.
- Prepared statement: model e query te ? diye jayga rakhi,
  bind_param diye data bosai. Data SQL code hishebe run hoy
  na, tai SQL injection hobe na.
- Password plain save kori nai, password_hash() diye hash
  kore save kori.
- Email UNIQUE, tai ek email diye duibar registration hobe na.
- CRUD mane Create, Read, Update, Delete. Amar part e
  INSERT, SELECT, UPDATE, DELETE 4 tai ache.
- Edit e WHERE id = ? na dile sob row update hoye jeto.
- Delete e confirm page ache jeno vul click e data na jay.
- Edit page e password nai, karon password hash kora thake,
  original ta dekha jay na.
